<?php

namespace App\Http\Controllers;

use App\Models\aadharr;
use App\Services\AadhaarVerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class aadharcontroller extends Controller
{
    public function __construct(private readonly AadhaarVerificationService $verifier)
    {
    }

    public function index(): View
    {
        return view('Document.index');
    }

    /**
     * Extract Aadhaar address from uploaded PDF/image (and decoded QR/OCR text) to auto-fill readonly address field.
     */
    public function extract(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'aadhaar' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:10240'],
            'qr_payload' => ['nullable', 'string', 'max:20000'],
            'extracted_text' => ['nullable', 'string', 'max:50000'],
        ]);

        $extracted = $this->verifier->extractDetails(
            $request->file('aadhaar'),
            $validated['qr_payload'] ?? null,
            $validated['extracted_text'] ?? null
        );

        return response()->json([
            'found' => $extracted['found'],
            'source' => $extracted['source'],
            'fields' => [
                'aadhar_number' => $extracted['aadhar_number'],
                'name' => $extracted['name'],
                'dob' => $extracted['dob'],
                'phone' => $extracted['phone'],
                'relation_type' => $extracted['relation_type'],
                'guardian_name' => $extracted['guardian_name'],
                'address' => $extracted['address'],
                'taluk' => $extracted['taluk'],
                'district' => $extracted['district'],
                'state' => $extracted['state'],
                'pincode' => $extracted['pincode'],
            ],
            'address' => $extracted['address'],
            'message' => $extracted['found']
                ? 'Aadhaar details extracted and auto-filled.'
                : 'Could not extract details automatically. Please upload a clearer Aadhaar card or e-Aadhaar PDF.',
        ]);
    }

    /**
     * Check uploaded Aadhaar document against entered details without saving to database.
     */
    public function check(Request $request): JsonResponse
    {
        $validated = $this->validateSubmission($request);
        if ($validated instanceof JsonResponse) {
            return $validated;
        }

        $aadharHash = $this->verifier->hashAadhaarNumber($validated['aadhar_number']);
        $alreadyRegistered = aadharr::where('aadhar_hash', $aadharHash)->exists();

        $result = $this->verifier->verify(
            $validated,
            $request->file('aadhaar'),
            $validated['qr_payload'] ?? null,
            $validated['extracted_text'] ?? null
        );

        return response()->json([
            'verified' => $result['verified'] && ! $alreadyRegistered,
            'already_registered' => $alreadyRegistered,
            'masked_aadhar' => $this->verifier->maskAadhaarNumber($validated['aadhar_number']),
            'score' => $result['score'],
            'source' => $result['source'],
            'message' => $alreadyRegistered
                ? 'This Aadhaar number is already registered.'
                : $result['message'],
            'checks' => $result['checks'],
        ], ($result['verified'] && ! $alreadyRegistered) ? 200 : 422);
    }

    /**
     * Auto-verify uploaded Aadhaar document and store verified record in database.
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $this->validateSubmission($request);
        if ($validated instanceof JsonResponse) {
            return $validated;
        }

        $aadharHash = $this->verifier->hashAadhaarNumber($validated['aadhar_number']);
        if (aadharr::where('aadhar_hash', $aadharHash)->exists()) {
            return $this->errorResponse(
                $request,
                'This Aadhaar number is already registered.',
                ['aadhar_number' => ['This Aadhaar number is already registered.']]
            );
        }

        $result = $this->verifier->verify(
            $validated,
            $request->file('aadhaar'),
            $validated['qr_payload'] ?? null,
            $validated['extracted_text'] ?? null
        );

        if (! $result['verified']) {
            return $this->errorResponse(
                $request,
                $result['message'],
                ['verification' => [$result['message']]],
                $result
            );
        }

        // Store document on private 'local' disk (not public) for privacy.
        $documentPath = $request->file('aadhaar')->store('aadhaar_documents', 'local');

        $record = aadharr::create([
            'aadhar_number' => $this->verifier->maskAadhaarNumber($validated['aadhar_number']),
            'aadhar_hash' => $aadharHash,
            'name' => trim($validated['name']),
            'dob' => $validated['dob'],
            'phone' => $validated['phone'] ?? null,
            'relation_type' => $validated['relation_type'] ?? null,
            'guardian_name' => $validated['guardian_name'] ?? null,
            'address' => trim($validated['address']),
            'taluk' => $validated['taluk'] ?? null,
            'district' => $validated['district'] ?? null,
            'state' => $validated['state'] ?? null,
            'pincode' => $validated['pincode'] ?? null,
            'document_path' => $documentPath,
            'verification_status' => 'verified',
            'match_score' => $result['score'],
            'verification_details' => $result['checks'],
            'verified_at' => now(),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'verified' => true,
                'message' => "Aadhaar verified and saved successfully ({$result['score']}% match).",
                'record_id' => $record->id,
                'masked_aadhar' => $record->aadhar_number,
                'score' => $result['score'],
                'checks' => $result['checks'],
            ], 201);
        }

        return redirect()
            ->back()
            ->with('success', "Aadhaar verified and saved successfully ({$result['score']}% match).")
            ->with('verification_result', $result);
    }

    /**
     * Validate form fields, uploaded file, and Aadhaar Verhoeff checksum.
     *
     * @return array<string, mixed>|JsonResponse
     */
    private function validateSubmission(Request $request): array|JsonResponse
    {
        $normalized = $request->all();
        $normalized['aadhar_number'] = preg_replace('/\D+/', '', (string) ($normalized['aadhar_number'] ?? ''));

        $validator = Validator::make($normalized, [
            'aadhar_number' => [
                'required',
                'digits:12',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! $this->verifier->isValidAadhaarNumber((string) $value)) {
                        $fail('Please enter a valid 12-digit Aadhaar number.');
                    }
                },
            ],
            'name' => ['required', 'string', 'max:255'],
            'dob' => ['required', 'date', 'before:today'],
            'phone' => ['nullable', 'string', 'max:25'],
            'relation_type' => ['nullable', 'string', 'max:10'],
            'guardian_name' => ['nullable', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:500'],
            'taluk' => ['nullable', 'string', 'max:255'],
            'district' => ['nullable', 'string', 'max:255'],
            'state' => ['nullable', 'string', 'max:255'],
            'pincode' => ['nullable', 'digits:6'],
            'aadhaar' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:10240'],
            'qr_payload' => ['nullable', 'string', 'max:20000'],
            'extracted_text' => ['nullable', 'string', 'max:50000'],
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'verified' => false,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ], 422);
            }

            $validator->validate();
        }

        return $validator->validated();
    }

    /**
     * @param  array<string, array<int, string>>  $errors
     * @param  array<string, mixed>|null  $result
     */
    private function errorResponse(
        Request $request,
        string $message,
        array $errors,
        ?array $result = null
    ): JsonResponse|RedirectResponse {
        if ($request->expectsJson()) {
            return response()->json([
                'verified' => false,
                'message' => $message,
                'errors' => $errors,
                'score' => $result['score'] ?? 0,
                'checks' => $result['checks'] ?? null,
            ], 422);
        }

        $redirect = redirect()->back()->withInput()->withErrors($errors);
        if ($result !== null) {
            $redirect->with('verification_result', $result);
        }

        return $redirect;
    }
}
