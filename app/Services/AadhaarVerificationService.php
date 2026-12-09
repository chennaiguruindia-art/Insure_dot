<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Http\UploadedFile;

class AadhaarVerificationService
{
    /**
     * Verhoeff multiplication table.
     */
    private const VERHOEFF_D = [
        [0, 1, 2, 3, 4, 5, 6, 7, 8, 9],
        [1, 2, 3, 4, 0, 6, 7, 8, 9, 5],
        [2, 3, 4, 0, 1, 7, 8, 9, 5, 6],
        [3, 4, 0, 1, 2, 8, 9, 5, 6, 7],
        [4, 0, 1, 2, 3, 9, 5, 6, 7, 8],
        [5, 9, 8, 7, 6, 0, 4, 3, 2, 1],
        [6, 5, 9, 8, 7, 1, 0, 4, 3, 2],
        [7, 6, 5, 9, 8, 2, 1, 0, 4, 3],
        [8, 7, 6, 5, 9, 3, 2, 1, 0, 4],
        [9, 8, 7, 6, 5, 4, 3, 2, 1, 0],
    ];

    /**
     * Verhoeff permutation table.
     */
    private const VERHOEFF_P = [
        [0, 1, 2, 3, 4, 5, 6, 7, 8, 9],
        [1, 5, 7, 6, 2, 8, 3, 0, 9, 4],
        [5, 8, 0, 3, 7, 9, 6, 1, 4, 2],
        [8, 9, 1, 6, 0, 4, 3, 5, 2, 7],
        [9, 4, 5, 3, 1, 2, 6, 8, 7, 0],
        [4, 2, 8, 6, 5, 7, 3, 9, 0, 1],
        [2, 7, 9, 3, 8, 0, 6, 4, 1, 5],
        [7, 0, 4, 6, 9, 1, 3, 2, 5, 8],
    ];

    /**
     * Validate a 12-digit Aadhaar number using the Verhoeff checksum algorithm.
     */
    public function isValidAadhaarNumber(string $number): bool
    {
        $digits = preg_replace('/\D+/', '', $number);
        if (! preg_match('/^[2-9][0-9]{11}$/', $digits)) {
            return false;
        }

        $c = 0;
        $reversed = array_reverse(str_split($digits));
        foreach ($reversed as $i => $digit) {
            $c = self::VERHOEFF_D[$c][self::VERHOEFF_P[$i % 8][(int) $digit]];
        }

        return $c === 0;
    }

    /**
     * Mask Aadhaar number to XXXX-XXXX-1234 for safe storage.
     */
    public function maskAadhaarNumber(string $number): string
    {
        $digits = preg_replace('/\D+/', '', $number);

        return 'XXXX-XXXX-'.substr($digits, -4);
    }

    /**
     * Hash Aadhaar number using app key for duplicate detection without storing plaintext.
     */
    public function hashAadhaarNumber(string $number): string
    {
        $digits = preg_replace('/\D+/', '', $number);

        return hash_hmac('sha256', $digits, (string) config('app.key'));
    }

    /**
     * Validate standard 10-character Indian PAN format (e.g. ABCDE1234F).
     */
    public function isValidPanNumber(string $pan): bool
    {
        return (bool) preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]$/', strtoupper(trim($pan)));
    }

    /**
     * Extract PAN number from uploaded PAN card PDF/image + OCR text.
     */
    public function extractPanNumber(UploadedFile $file, ?string $clientExtractedText = null): string
    {
        $serverPdfText = '';
        $extension = strtolower($file->getClientOriginalExtension());
        if ($extension === 'pdf' || $file->getMimeType() === 'application/pdf') {
            $serverPdfText = $this->extractTextFromPdf($file->getRealPath());
        }

        $combined = strtoupper(trim($serverPdfText."\n".($clientExtractedText ?? '')));
        if ($combined === '') {
            return '';
        }

        // Normalize common OCR lookalikes inside PAN segments if needed, first try strict match
        if (preg_match('/\b([A-Z]{5}[0-9]{4}[A-Z])\b/', $combined, $m)) {
            return $m[1];
        }

        // Handle spaced OCR like "ABCDE 1234 F"
        if (preg_match('/\b([A-Z]{5})\s*([0-9]{4})\s*([A-Z])\b/', $combined, $m)) {
            return $m[1].$m[2].$m[3];
        }

        return '';
    }

    /**
     * Extract all available Aadhaar details (name, dob, phone, parent/husband, address, taluk, district, state, pincode)
     * from uploaded Aadhaar PDF/image + decoded QR/OCR text.
     *
     * @return array<string, mixed>
     */
    public function extractDetails(
        UploadedFile $file,
        ?string $qrPayload = null,
        ?string $clientExtractedText = null
    ): array {
        $qrData = $this->parseQrPayload($qrPayload);

        $serverPdfText = '';
        $extension = strtolower($file->getClientOriginalExtension());
        if ($extension === 'pdf' || $file->getMimeType() === 'application/pdf') {
            $serverPdfText = $this->extractTextFromPdf($file->getRealPath());
        }

        $combinedText = trim($serverPdfText."\n".($clientExtractedText ?? ''));
        $textData = $this->extractFieldsFromText($combinedText);

        $aadharNumber = $qrData['uid'] ?? '';
        if ($aadharNumber === '' || ! $this->isValidAadhaarNumber($aadharNumber)) {
            $aadharNumber = $textData['aadhar_number'];
        }

        $name = trim((string) ($qrData['name'] ?? '')) ?: $textData['name'];
        $dob = $this->normalizeDobForInput((string) ($qrData['dob'] ?? '')) ?: $textData['dob'];
        $phone = $textData['phone'];
        $relationType = trim((string) ($qrData['relation_type'] ?? '')) ?: $textData['relation_type'];
        $guardianName = trim((string) ($qrData['guardian_name'] ?? '')) ?: $textData['guardian_name'];
        $address = trim((string) ($qrData['address'] ?? '')) ?: $textData['address'];
        $taluk = trim((string) ($qrData['taluk'] ?? '')) ?: $textData['taluk'];
        $district = trim((string) ($qrData['district'] ?? '')) ?: $textData['district'];
        $state = trim((string) ($qrData['state'] ?? '')) ?: $textData['state'];
        $pincode = trim((string) ($qrData['pincode'] ?? '')) ?: $textData['pincode'];

        $found = ($address !== '' || $name !== '' || $dob !== '' || $pincode !== '' || $guardianName !== '' || $aadharNumber !== '');

        return [
            'found' => $found,
            'source' => $qrData !== null ? (string) ($qrData['source'] ?? 'qr') : ($serverPdfText !== '' ? 'pdf_text' : 'ocr_text'),
            'aadhar_number' => $aadharNumber,
            'name' => $name,
            'dob' => $dob,
            'phone' => $phone,
            'relation_type' => $relationType,
            'guardian_name' => $guardianName,
            'address' => $address,
            'taluk' => $taluk,
            'district' => $district,
            'state' => $state,
            'pincode' => $pincode,
        ];
    }

    /**
     * Extract structured Aadhaar fields from raw PDF / OCR text.
     *
     * @return array<string, string>
     */
    public function extractFieldsFromText(string $text): array
    {
        $normalizedLines = array_values(array_filter(array_map(function (string $l): string {
            $ascii = preg_replace('/[^\x20-\x7E]/', ' ', $l) ?? '';

            return trim(preg_replace('/\s+/', ' ', $ascii) ?? '');
        }, explode("\n", str_replace(["\r\n", "\r"], "\n", $text))), fn (string $l): bool => $l !== ''));
        $singleLine = implode(' ', $normalizedLines);

        // 1. Aadhaar Number (Verhoeff-valid 12 digits, avoiding 16-digit VID)
        $aadharNumber = '';
        if (preg_match_all('/(?<!\d)([2-9][0-9]{3}[\s\-]?[0-9]{4}[\s\-]?[0-9]{4})(?!\d)/', $singleLine, $numMatches)) {
            foreach ($numMatches[1] as $candidate) {
                $digits = preg_replace('/\D+/', '', $candidate);
                if ($this->isValidAadhaarNumber($digits)) {
                    $aadharNumber = $digits;
                    break;
                }
            }
        }

        // 2. DOB -> YYYY-MM-DD (handles spaces around slashes like "16 / 09 / 2001")
        $dob = '';
        if (preg_match('/(?:DOB|Date\s*of\s*Birth)\s*[:\-]?\s*(\d{2}\s*[\/\-\.]\s*\d{2}\s*[\/\-\.]\s*\d{4})/i', $singleLine, $m)) {
            $dob = $this->normalizeDobForInput(preg_replace('/\s+/', '', $m[1]) ?? '');
        } elseif (preg_match('/\b(\d{2}\s*[\/\-]\s*\d{2}\s*[\/\-]\s*(?:19|20)\d{2})\b/', $singleLine, $m)) {
            $dob = $this->normalizeDobForInput(preg_replace('/\s+/', '', $m[1]) ?? '');
        }

        // 3. Phone (10-digit Indian mobile if printed on e-Aadhaar letter)
        $phone = '';
        $withoutAadhaarOrVid = preg_replace('/\b\d{4}[\s\-]\d{4}[\s\-]\d{4}(?:[\s\-]\d{4})?\b/', ' ', $singleLine) ?? $singleLine;
        if (preg_match('/(?:Mobile|Mob|Phone|Ph)\s*[:\-]?\s*(?:\+91[\s\-]?)?([6-9][0-9]{9})\b/i', $withoutAadhaarOrVid, $m)) {
            $phone = $m[1];
        } elseif (preg_match('/(?<!\d)(?:\+91[\s\-]?)?([6-9][0-9]{9})(?!\d)/', $withoutAadhaarOrVid, $m)) {
            $phone = $m[1];
        }

        // 4. Relation (S/O, W/O, D/O, C/O — handles "S / O , Palaniselvam", "S/O: Name", "S/0")
        $relationType = '';
        $guardianName = '';
        if (preg_match('/\b([SDWC])\s*[\/|]\s*[O0]\s*[,:\-]?\s*([A-Za-z][A-Za-z.\s]{1,60}?)(?=\s*(?:,|\d|\bHouse\b|\bNo\b|\bFlat\b|\bPlot\b|\bStreet\b|\bRoad\b|\bDist\b|\bTaluk\b|\bTk\b|\bPO\b|$))/i', $singleLine, $m)) {
            $relationType = strtoupper($m[1]).'/O';
            $guardianName = trim($m[2], " \t\n\r\0\x0B,.;:-");
        }

        // 5. Name (line before DOB, line after "To", or inline before DOB / S/O)
        $name = '';
        $skipPattern = '/^(?:government\s*of\s*india|unique\s*identification|aadhaar|enrolment|download|to|address|dob|date\s*of\s*birth|year\s*of\s*birth|male|female|transgender|help|vid|your\s*aadhaar|no\.?)/i';
        foreach ($normalizedLines as $i => $line) {
            if (preg_match('/\b(?:DOB|Date\s*of\s*Birth|Year\s*of\s*Birth|YOB)\b/i', $line) && $i > 0) {
                for ($j = $i - 1; $j >= max(0, $i - 4); $j--) {
                    $prev = trim($normalizedLines[$j], " \t\n\r\0\x0B:|-");
                    if ($prev !== '' && ! preg_match($skipPattern, $prev) && preg_match('/^[A-Za-z][A-Za-z.\s]{2,60}$/', $prev)) {
                        $name = $prev;
                        break 2;
                    }
                }
            }
        }
        if ($name === '') {
            foreach ($normalizedLines as $i => $line) {
                if (preg_match('/^To\b/i', $line)) {
                    for ($j = $i + 1; $j <= min(count($normalizedLines) - 1, $i + 3); $j++) {
                        $next = trim($normalizedLines[$j], " \t\n\r\0\x0B:|-");
                        if ($next !== '' && ! preg_match($skipPattern, $next) && ! preg_match('/^[SDWC]\s*[\/|]\s*[O0]\b/i', $next) && preg_match('/^[A-Za-z][A-Za-z.\s]{2,60}$/', $next)) {
                            $name = $next;
                            break 2;
                        }
                    }
                }
            }
        }
        if ($name === '') {
            foreach ($normalizedLines as $i => $line) {
                if (preg_match('/\b[SDWC]\s*[\/|]\s*[O0]\b/i', $line) && $i > 0) {
                    for ($j = $i - 1; $j >= max(0, $i - 3); $j--) {
                        $prev = trim($normalizedLines[$j], " \t\n\r\0\x0B:|-");
                        if ($prev !== '' && ! preg_match($skipPattern, $prev) && preg_match('/^[A-Za-z][A-Za-z.\s]{2,60}$/', $prev)) {
                            $name = $prev;
                            break 2;
                        }
                    }
                }
            }
        }
        if ($name === '' && preg_match('/\bTo\s+([A-Za-z][A-Za-z.\s]{2,50}?)\s+(?=[SDWC]\s*[\/|]\s*[O0]\b|Address\b|DOB\b|\d)/i', $singleLine, $m)) {
            $candidateName = trim($m[1], " \t\n\r\0\x0B,:|-");
            if (! preg_match($skipPattern, $candidateName)) {
                $name = $candidateName;
            }
        }
        if ($name === '' && preg_match('/\b([A-Za-z][A-Za-z.\s]{2,50}?)\s+(?:DOB|Date\s*of\s*Birth)\s*[:\-]?\s*\d{2}/i', $singleLine, $m)) {
            $candidateName = trim((string) preg_replace('/^(?:Government\s*of\s*India|India|Aadhaar|Male|Female)\s+/i', '', $m[1]), " \t\n\r\0\x0B,:|-");
            if ($candidateName !== '' && ! preg_match($skipPattern, $candidateName)) {
                $name = $candidateName;
            }
        }

        // 6. Clean Address (strips redundant leading "S/O, Guardian," since it has its own fields)
        $address = $this->extractAddressFromText($text, true);

        // 7. Pincode, Taluk, District, State from address & text
        $pincode = '';
        if (preg_match('/\b([1-9][0-9]{5})\b/', $address !== '' ? $address : $singleLine, $m)) {
            $pincode = $m[1];
        }

        $taluk = '';
        if (preg_match('/\b(?:Taluk|Taluka|Tehsil|Sub[\s\-]*Dist(?:rict)?)\s*[:\-]\s*([A-Za-z][A-Za-z\s]{1,40}?)(?=\s*(?:,|\bDist|\bState|\bPO\b|\d|$))/i', $singleLine, $m)) {
            $taluk = trim($m[1], " ,.-");
        } elseif (preg_match('/\b([A-Za-z][A-Za-z\s]{1,40}?)\s+(?:Tk|Tq|Taluk|Taluka|Tehsil)\b/i', $address !== '' ? $address : $singleLine, $m)) {
            $taluk = trim($m[1], " ,.-");
        }

        $district = '';
        if (preg_match('/\bDIST(?:RICT)?\s*[:\-]\s*([A-Za-z][A-Za-z\s]{1,40}?)(?=\s*(?:,|\bState\b|\d|$))/i', $singleLine, $m)) {
            $district = trim($m[1], " ,.-");
        }

        $state = '';
        if (preg_match('/\bState\s*[:\-]\s*([A-Za-z][A-Za-z\s]{1,40}?)(?=\s*(?:,|\d|$))/i', $singleLine, $m)) {
            $state = trim($m[1], " ,.-");
        }

        // Fallback: infer State, District, Taluk from trailing comma-separated segments (ignoring PO:/DIST: prefixes)
        if ($address !== '') {
            $withoutPin = trim((string) preg_replace('/[\s,\-]*\b[1-9][0-9]{5}\b.*$/', '', $address));
            $rawParts = array_values(array_filter(array_map('trim', explode(',', $withoutPin)), fn ($p) => $p !== ''));

            $count = count($rawParts);
            if ($state === '' && $count >= 1) {
                $state = $this->cleanLocationSegment($rawParts[$count - 1]);
            }
            if ($district === '' && $count >= 2) {
                $district = $this->cleanLocationSegment($rawParts[$count - 2]);
            }
            if ($taluk === '' && $count >= 3) {
                for ($k = $count - 3; $k >= 0; $k--) {
                    if (! preg_match('/^(?:PO|P\.O|Post|DIST|District|State)\s*[:\-]/i', $rawParts[$k])) {
                        $taluk = $this->cleanLocationSegment($rawParts[$k]);
                        break;
                    }
                }
            }
        }

        return [
            'aadhar_number' => $aadharNumber,
            'name' => $name,
            'dob' => $dob,
            'phone' => $phone,
            'relation_type' => $relationType,
            'guardian_name' => $guardianName,
            'address' => $address,
            'taluk' => $taluk,
            'district' => $district,
            'state' => $state,
            'pincode' => $pincode,
        ];
    }

    /**
     * Extract Indian residential address from Aadhaar OCR / PDF text.
     */
    public function extractAddressFromText(string $text, bool $stripGuardianPrefix = false): string
    {
        $normalized = preg_replace('/[ \t]+/', ' ', str_replace(["\r\n", "\r"], "\n", $text)) ?? '';
        $singleLine = trim(preg_replace('/\s+/', ' ', $normalized) ?? '');
        if ($singleLine === '') {
            return '';
        }

        $patterns = [
            '/\bAddress\s*[:\-]?\s*(.+?\b[1-9][0-9]{5}\b)/i',
            '/\b[SDWC]\s*[\/|]\s*[O0]\s*[,:\-]?\s*(.+?\b[1-9][0-9]{5}\b)/i',
        ];

        foreach ($patterns as $index => $pattern) {
            if (preg_match($pattern, $singleLine, $match)) {
                $candidate = $index === 1 ? $match[0] : $match[1];
                $candidate = preg_replace('/\b(?:VID|Aadhaar|Unique Identification|Help|1947|www\.uidai\.gov\.in)\b.*$/i', '', $candidate) ?? $candidate;

                if ($stripGuardianPrefix) {
                    $candidate = preg_replace(
                        '/^\s*[SDWC]\s*[\/|]\s*[O0]\s*[,:\-]?\s*[A-Za-z][A-Za-z.\s]{1,60}?(?=\s*(?:,|\d|\bHouse\b|\bNo\b|\bFlat\b|\bPlot\b))\s*,?\s*/i',
                        '',
                        $candidate
                    ) ?? $candidate;
                }

                // Normalize spacing around commas and colons (" , " -> ", ", " : " -> ": ")
                $candidate = preg_replace('/\s*,\s*/', ', ', $candidate) ?? $candidate;
                $candidate = preg_replace('/\s*:\s*/', ': ', $candidate) ?? $candidate;
                $candidate = preg_replace('/\s*\/\s*/', '/', $candidate) ?? $candidate;
                $candidate = preg_replace('/\s+/', ' ', $candidate) ?? $candidate;
                $candidate = trim($candidate, " \t\n\r\0\x0B,.;:-");

                if (strlen($candidate) >= 12) {
                    return mb_substr($candidate, 0, 500);
                }
            }
        }

        return '';
    }

    /**
     * Auto-verify submitted form fields against uploaded Aadhaar PDF/image and decoded QR/OCR text.
     *
     * @param  array{aadhar_number: string, name: string, dob: string, address: string}  $input
     * @return array<string, mixed>
     */
    public function verify(
        array $input,
        UploadedFile $file,
        ?string $qrPayload = null,
        ?string $clientExtractedText = null
    ): array {
        $qrData = $this->parseQrPayload($qrPayload);
        $serverPdfText = '';

        $extension = strtolower($file->getClientOriginalExtension());
        if ($extension === 'pdf' || $file->getMimeType() === 'application/pdf') {
            $serverPdfText = $this->extractTextFromPdf($file->getRealPath());
        }

        // Prefer server-extracted PDF text when non-empty; combine with client OCR/PDF text if needed.
        $documentText = trim($serverPdfText."\n".($clientExtractedText ?? ''));

        if ($qrData === null && $documentText === '') {
            return [
                'verified' => false,
                'source' => 'none',
                'score' => 0,
                'message' => 'Could not read text or QR code from the uploaded file. Please upload a clear Aadhaar image or e-Aadhaar PDF.',
                'checks' => [
                    'aadhar_number' => ['matched' => false, 'reason' => 'Document unreadable'],
                    'name' => ['matched' => false, 'score' => 0, 'reason' => 'Document unreadable'],
                    'dob' => ['matched' => false, 'reason' => 'Document unreadable'],
                    'address' => ['matched' => false, 'score' => 0, 'reason' => 'Document unreadable'],
                ],
                'extracted' => [],
            ];
        }

        $aadharCheck = $this->checkAadhaarNumber($input['aadhar_number'], $qrData, $documentText);
        $nameCheck = $this->checkName($input['name'], $qrData, $documentText);
        $dobCheck = $this->checkDob($input['dob'], $qrData, $documentText);
        $addressCheck = $this->checkAddress($input['address'], $qrData, $documentText);

        // Weighted score: Name (30), DOB (25), Aadhaar Number (25), Address (20)
        $score = 0;
        $score += $aadharCheck['matched'] ? 25 : 0;
        $score += $dobCheck['matched'] ? 25 : 0;
        $score += (int) round(($nameCheck['score'] / 100) * 30);
        $score += (int) round(($addressCheck['score'] / 100) * 20);

        $allCriticalMatched = $aadharCheck['matched'] && $dobCheck['matched'] && $nameCheck['matched'];
        $verified = $allCriticalMatched && $score >= 75;

        $failures = [];
        if (! $aadharCheck['matched']) {
            $failures[] = 'Aadhaar number';
        }
        if (! $nameCheck['matched']) {
            $failures[] = 'Name';
        }
        if (! $dobCheck['matched']) {
            $failures[] = 'Date of Birth';
        }
        if (! $addressCheck['matched']) {
            $failures[] = 'Address';
        }

        $message = $verified
            ? "Auto-verification passed ({$score}% match)."
            : 'Auto-verification failed. Mismatch in: '.implode(', ', $failures ?: ['document details']).". (Match score: {$score}%)";

        return [
            'verified' => $verified,
            'source' => $qrData !== null ? ($qrData['source'] ?? 'qr') : ($serverPdfText !== '' ? 'pdf_text' : 'ocr_text'),
            'score' => $score,
            'message' => $message,
            'checks' => [
                'aadhar_number' => $aadharCheck,
                'name' => $nameCheck,
                'dob' => $dobCheck,
                'address' => $addressCheck,
            ],
            'extracted' => $qrData ?? [
                'text_preview' => mb_substr($documentText, 0, 500),
            ],
        ];
    }

    /**
     * Parse either legacy XML QR or UIDAI Secure QR (numeric base-10 big integer -> zlib compressed bytes).
     *
     * @return array<string, mixed>|null
     */
    public function parseQrPayload(?string $payload): ?array
    {
        $payload = trim((string) $payload);
        if ($payload === '') {
            return null;
        }

        // 1. Legacy UIDAI XML QR format
        if (str_contains($payload, '<PrintLetterBarcodeData')) {
            libxml_use_internal_errors(true);
            $xml = simplexml_load_string($payload);
            libxml_clear_errors();

            if ($xml !== false) {
                $attrs = $xml->attributes();
                $co = trim((string) ($attrs['co'] ?? ''));
                $relation = $this->splitRelationAndGuardian($co);
                $taluk = trim((string) ($attrs['subdist'] ?? ''));
                $district = trim((string) ($attrs['dist'] ?? ''));
                $state = trim((string) ($attrs['state'] ?? ''));
                $pincode = trim((string) ($attrs['pc'] ?? ''));

                $addressParts = array_filter([
                    (string) ($attrs['house'] ?? ''),
                    (string) ($attrs['street'] ?? ''),
                    (string) ($attrs['loc'] ?? ''),
                    (string) ($attrs['vtc'] ?? ''),
                    $taluk,
                    $district,
                    $state,
                    $pincode,
                ]);

                return [
                    'source' => 'xml_qr',
                    'uid' => (string) ($attrs['uid'] ?? ''),
                    'last4' => substr(preg_replace('/\D+/', '', (string) ($attrs['uid'] ?? '')), -4),
                    'name' => (string) ($attrs['name'] ?? ''),
                    'dob' => (string) ($attrs['dob'] ?? ($attrs['yob'] ?? '')),
                    'gender' => (string) ($attrs['gender'] ?? ''),
                    'care_of' => $co,
                    'relation_type' => $relation['relation_type'],
                    'guardian_name' => $relation['guardian_name'],
                    'taluk' => $taluk,
                    'district' => $district,
                    'state' => $state,
                    'address' => implode(', ', $addressParts),
                    'pincode' => $pincode,
                ];
            }
        }

        // 2. UIDAI Secure QR v1/v2 (large decimal integer encoding zlib-compressed ISO-8859-1 byte stream)
        if (preg_match('/^\d{50,}$/', $payload)) {
            $binary = $this->decimalStringToBytes($payload);
            $decompressed = @zlib_decode($binary);
            if ($decompressed === false) {
                $decompressed = @gzuncompress($binary);
            }

            if (is_string($decompressed) && strlen($decompressed) > 10) {
                $fields = explode("\xFF", $decompressed);
                // Check if V2 (version marker "V2" at index 0) or V1
                $offset = (isset($fields[0]) && str_starts_with($fields[0], 'V')) ? 1 : 0;

                $clean = fn (string $v): string => trim(preg_replace('/[\x00-\x1F\x7F]+/', ' ', $v) ?? '');

                $referenceId = $clean($fields[$offset + 1] ?? '');
                $name = $clean($fields[$offset + 2] ?? '');
                $dob = $clean($fields[$offset + 3] ?? '');
                $gender = $clean($fields[$offset + 4] ?? '');
                $careOf = $clean($fields[$offset + 5] ?? '');
                $district = $clean($fields[$offset + 6] ?? '');
                $landmark = $clean($fields[$offset + 7] ?? '');
                $house = $clean($fields[$offset + 8] ?? '');
                $location = $clean($fields[$offset + 9] ?? '');
                $pincode = $clean($fields[$offset + 10] ?? '');
                $postOffice = $clean($fields[$offset + 11] ?? '');
                $state = $clean($fields[$offset + 12] ?? '');
                $street = $clean($fields[$offset + 13] ?? '');
                $subDistrict = $clean($fields[$offset + 14] ?? '');
                $vtc = $clean($fields[$offset + 15] ?? '');

                $addressParts = array_filter([
                    $house,
                    $street,
                    $landmark,
                    $location,
                    $vtc,
                    $postOffice,
                    $subDistrict,
                    $district,
                    $state,
                    $pincode,
                ]);

                $relation = $this->splitRelationAndGuardian($careOf);

                return [
                    'source' => 'secure_qr',
                    'reference_id' => $referenceId,
                    'last4' => substr(preg_replace('/\D+/', '', $referenceId), 0, 4),
                    'name' => trim($name),
                    'dob' => trim($dob),
                    'gender' => trim($gender),
                    'care_of' => $careOf,
                    'relation_type' => $relation['relation_type'],
                    'guardian_name' => $relation['guardian_name'],
                    'taluk' => trim($subDistrict),
                    'district' => trim($district),
                    'state' => trim($state),
                    'address' => implode(', ', $addressParts),
                    'pincode' => trim($pincode),
                ];
            }
        }

        return null;
    }

    /**
     * Pure-PHP best-effort text extractor for uncompressed or FlateDecode PDFs.
     */
    public function extractTextFromPdf(string $filePath): string
    {
        $content = @file_get_contents($filePath);
        if ($content === false || $content === '') {
            return '';
        }

        $chunks = [];

        // Extract text streams (compressed with FlateDecode or plain)
        if (preg_match_all('/stream\r?\n(.*?)\r?\nendstream/s', $content, $matches)) {
            foreach ($matches[1] as $rawStream) {
                $decoded = @gzuncompress($rawStream);
                if ($decoded === false) {
                    $decoded = @gzinflate($rawStream);
                }
                $stream = $decoded !== false ? $decoded : $rawStream;

                if (preg_match_all('/\(([^()]*)\)\s*Tj/s', $stream, $tjMatches)) {
                    foreach ($tjMatches[1] as $text) {
                        $chunks[] = $this->cleanPdfString($text);
                    }
                }

                if (preg_match_all('/\[(.*?)\]\s*TJ/s', $stream, $tjArrayMatches)) {
                    foreach ($tjArrayMatches[1] as $arrayBlock) {
                        if (preg_match_all('/\(([^()]*)\)/s', $arrayBlock, $inner)) {
                            $chunks[] = implode('', array_map([$this, 'cleanPdfString'], $inner[1]));
                        }
                    }
                }
            }
        }

        return trim(preg_replace('/[ \t]+/', ' ', implode("\n", $chunks)) ?? '');
    }

    private function cleanPdfString(string $str): string
    {
        $str = str_replace(['\\(', '\\)', '\\\\', '\\n', '\\r', '\\t'], ['(', ')', '\\', "\n", "\r", ' '], $str);

        return preg_replace('/[^\x20-\x7E\n]/', ' ', $str) ?? '';
    }

    private function checkAadhaarNumber(string $inputNumber, ?array $qrData, string $documentText): array
    {
        $digits = preg_replace('/\D+/', '', $inputNumber);
        $last4 = substr($digits, -4);

        if ($qrData !== null && ! empty($qrData['last4'])) {
            $qrLast4 = $qrData['last4'];
            $matched = $qrLast4 === $last4;

            return [
                'matched' => $matched,
                'reason' => $matched ? 'Last 4 digits matched QR code' : 'Last 4 digits do not match QR code',
            ];
        }

        // Check full 12 digits (with optional spaces/hyphens) or masked pattern like XXXX XXXX 1234
        $spacedPattern = implode('[\s\-]*', str_split($digits, 4));
        if (preg_match('/'.$spacedPattern.'/', $documentText)) {
            return ['matched' => true, 'reason' => 'Full 12-digit Aadhaar found in document'];
        }

        if (preg_match('/(?:X{4}|[*]{4})[\s\-]*(?:X{4}|[*]{4})[\s\-]*'.preg_quote($last4, '/').'/i', $documentText)) {
            return ['matched' => true, 'reason' => 'Masked Aadhaar last 4 digits matched document'];
        }

        if (preg_match('/\b'.preg_quote($last4, '/').'\b/', $documentText)) {
            return ['matched' => true, 'reason' => 'Aadhaar last 4 digits found in document'];
        }

        return ['matched' => false, 'reason' => 'Aadhaar number not found in uploaded document'];
    }

    private function checkName(string $inputName, ?array $qrData, string $documentText): array
    {
        $normalizedInput = $this->normalizeText($inputName);

        if ($qrData !== null && ! empty($qrData['name'])) {
            $score = $this->tokenSimilarity($normalizedInput, $this->normalizeText($qrData['name']));

            return [
                'matched' => $score >= 80,
                'score' => $score,
                'reason' => $score >= 80 ? 'Name matched QR data' : 'Name does not match QR data',
            ];
        }

        $docNormalized = $this->normalizeText($documentText);
        $inputTokens = array_values(array_filter(explode(' ', $normalizedInput), fn ($t) => strlen($t) >= 2));

        if ($inputTokens === []) {
            return ['matched' => false, 'score' => 0, 'reason' => 'Invalid input name'];
        }

        $matchedTokens = 0;
        foreach ($inputTokens as $token) {
            if (str_contains($docNormalized, $token)) {
                $matchedTokens++;
            } else {
                // Allow minor 1-character OCR typo for longer name words
                foreach (explode(' ', $docNormalized) as $docWord) {
                    if (strlen($token) >= 4 && levenshtein($token, $docWord) <= 1) {
                        $matchedTokens++;
                        break;
                    }
                }
            }
        }

        $score = (int) round(($matchedTokens / count($inputTokens)) * 100);

        return [
            'matched' => $score >= 75,
            'score' => $score,
            'reason' => $score >= 75 ? 'Name matched document text' : 'Name does not match document text',
        ];
    }

    private function checkDob(string $inputDob, ?array $qrData, string $documentText): array
    {
        try {
            $target = Carbon::parse($inputDob);
        } catch (\Throwable) {
            return ['matched' => false, 'reason' => 'Invalid input DOB'];
        }

        $candidates = [
            $target->format('d/m/Y'),
            $target->format('d-m-Y'),
            $target->format('Y-m-d'),
            $target->format('d.m.Y'),
        ];
        $year = $target->format('Y');

        if ($qrData !== null && ! empty($qrData['dob'])) {
            $qrDob = trim((string) $qrData['dob']);
            if (in_array($qrDob, $candidates, true) || $qrDob === $year) {
                return ['matched' => true, 'reason' => 'DOB matched QR code'];
            }

            try {
                if (Carbon::parse(str_replace('/', '-', $qrDob))->isSameDay($target)) {
                    return ['matched' => true, 'reason' => 'DOB matched QR code'];
                }
            } catch (\Throwable) {
            }

            return ['matched' => false, 'reason' => 'DOB does not match QR code'];
        }

        foreach ($candidates as $candidate) {
            if (str_contains($documentText, $candidate)) {
                return ['matched' => true, 'reason' => 'DOB matched document text'];
            }
        }

        // Old Aadhaar cards sometimes list only Year of Birth (YOB)
        if (preg_match('/(?:Year\s*of\s*Birth|YOB)\s*[:\-]?\s*'.preg_quote($year, '/').'/i', $documentText)) {
            return ['matched' => true, 'reason' => 'Year of Birth matched document text'];
        }

        return ['matched' => false, 'reason' => 'DOB does not match uploaded document'];
    }

    private function checkAddress(string $inputAddress, ?array $qrData, string $documentText): array
    {
        $normalizedInput = $this->normalizeText($inputAddress);
        $sourceText = ($qrData !== null && ! empty($qrData['address']))
            ? $this->normalizeText($qrData['address'])
            : $this->normalizeText($documentText);

        preg_match('/\b[1-9][0-9]{5}\b/', $inputAddress, $inputPin);
        preg_match('/\b[1-9][0-9]{5}\b/', $qrData['address'] ?? $documentText, $docPin);

        if (! empty($inputPin[0]) && ! empty($docPin[0]) && $inputPin[0] !== $docPin[0]) {
            return [
                'matched' => false,
                'score' => 20,
                'reason' => "Pincode mismatch ({$inputPin[0]} vs {$docPin[0]})",
            ];
        }

        $tokens = array_values(array_unique(array_filter(
            explode(' ', $normalizedInput),
            fn ($t) => strlen($t) >= 3
        )));

        if ($tokens === []) {
            return ['matched' => false, 'score' => 0, 'reason' => 'Address too short'];
        }

        $hits = 0;
        foreach ($tokens as $token) {
            if (str_contains($sourceText, $token)) {
                $hits++;
            }
        }

        $score = (int) round(($hits / count($tokens)) * 100);
        if (! empty($inputPin[0]) && ! empty($docPin[0]) && $inputPin[0] === $docPin[0]) {
            $score = max($score, 65);
        }

        return [
            'matched' => $score >= 55,
            'score' => $score,
            'reason' => $score >= 55 ? 'Address matched document' : 'Address does not match document',
        ];
    }

    private function normalizeText(string $value): string
    {
        $value = mb_strtolower($value);
        $value = preg_replace('/[^a-z0-9\s]/', ' ', $value) ?? '';

        return trim(preg_replace('/\s+/', ' ', $value) ?? '');
    }

    private function tokenSimilarity(string $a, string $b): int
    {
        if ($a === '' || $b === '') {
            return 0;
        }

        $tokensA = explode(' ', $a);
        $tokensB = explode(' ', $b);
        sort($tokensA);
        sort($tokensB);

        similar_text(implode(' ', $tokensA), implode(' ', $tokensB), $percent);

        return (int) round($percent);
    }

    /**
     * Convert a huge base-10 decimal string (UIDAI Secure QR) into raw bytes using BCMath or manual division.
     */
    private function decimalStringToBytes(string $decimal): string
    {
        $bytes = '';

        if (function_exists('bcdiv')) {
            while (bccomp($decimal, '0') > 0) {
                $remainder = bcmod($decimal, '256');
                $bytes = chr((int) $remainder).$bytes;
                $decimal = bcdiv($decimal, '256', 0);
            }

            return $bytes;
        }

        // Pure PHP fallback without BCMath
        $digits = array_map('intval', str_split($decimal));
        while ($digits !== [] && ! (count($digits) === 1 && $digits[0] === 0)) {
            $next = [];
            $rem = 0;
            foreach ($digits as $d) {
                $val = $rem * 10 + $d;
                $q = intdiv($val, 256);
                $rem = $val % 256;
                if ($next !== [] || $q > 0) {
                    $next[] = $q;
                }
            }
            $bytes = chr($rem).$bytes;
            $digits = $next;
        }

        return $bytes;
    }

    /**
     * Split "S/O Ramesh Kumar" into relation_type ("S/O") and guardian_name ("Ramesh Kumar").
     *
     * @return array{relation_type: string, guardian_name: string}
     */
    private function splitRelationAndGuardian(string $careOf): array
    {
        $careOf = trim($careOf);
        if ($careOf === '') {
            return ['relation_type' => '', 'guardian_name' => ''];
        }

        if (preg_match('/^([SDWC])\s*[\/|]\s*[O0]\s*[,:\-]?\s*(.+)$/i', $careOf, $m)) {
            return [
                'relation_type' => strtoupper($m[1]).'/O',
                'guardian_name' => trim($m[2], " \t\n\r\0\x0B,.:-"),
            ];
        }

        return ['relation_type' => '', 'guardian_name' => $careOf];
    }

    /**
     * Convert DD/MM/YYYY or DD-MM-YYYY to HTML date input format (YYYY-MM-DD).
     */
    private function normalizeDobForInput(string $dob): string
    {
        $dob = trim($dob);
        if ($dob === '' || preg_match('/^\d{4}$/', $dob)) {
            return '';
        }

        $normalized = str_replace(['/', '.'], '-', $dob);
        foreach (['d-m-Y', 'Y-m-d', 'd-m-y'] as $format) {
            $parsed = \DateTimeImmutable::createFromFormat($format, $normalized);
            if ($parsed !== false) {
                return $parsed->format('Y-m-d');
            }
        }

        try {
            return Carbon::parse($normalized)->format('Y-m-d');
        } catch (\Throwable) {
            return '';
        }
    }

    private function cleanLocationSegment(string $segment): string
    {
        $segment = preg_replace('/^(?:Taluk|Taluka|Tehsil|Sub[\s\-]*Dist(?:rict)?|Dist(?:rict)?|State)\s*[:\-]?\s*/i', '', trim($segment)) ?? '';

        return trim($segment, " \t\n\r\0\x0B,.-");
    }
}
