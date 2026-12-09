<?php

namespace App\Http\Controllers;

use App\Models\aadharr;
use App\Models\UserInformation;
use App\Services\AadhaarVerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class OnboardingController extends Controller
{
    public function __construct(private readonly AadhaarVerificationService $verifier)
    {
    }

    /**
     * Step 1 & 2 Onboarding Wizard: Upload PAN & Aadhaar -> Fetch details -> Create Profile.
     */
    public function show(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        if ($user && $user->hasCompletedKyc()) {
            return redirect()->route('insurance.home');
        }

        return view('onboarding.kyc', [
            'user' => $user,
        ]);
    }

    /**
     * Step 1 "Next" action: Extract Aadhaar & PAN details from uploaded documents and stage files in session.
     */
    public function extract(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pan_card' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:10240'],
            'aadhaar' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:10240'],
            'aadhaar_qr_payload' => ['nullable', 'string', 'max:20000'],
            'aadhaar_extracted_text' => ['nullable', 'string', 'max:50000'],
            'pan_extracted_text' => ['nullable', 'string', 'max:20000'],
        ]);

        $userId = (int) Auth::id();
        $aadhaarFile = $request->file('aadhaar');
        $panFile = $request->file('pan_card');

        // Extract Aadhaar fields + PAN number
        $aadhaarDetails = $this->verifier->extractDetails(
            $aadhaarFile,
            $validated['aadhaar_qr_payload'] ?? null,
            $validated['aadhaar_extracted_text'] ?? null
        );
        $panNumber = $this->verifier->extractPanNumber($panFile, $validated['pan_extracted_text'] ?? null);

        // Stage uploaded files privately in session until Step 2 profile creation completes
        $stagedPanPath = $panFile->store("kyc_staging/{$userId}", 'local');
        $stagedAadhaarPath = $aadhaarFile->store("kyc_staging/{$userId}", 'local');

        $request->session()->put('onboarding_kyc', [
            'pan_path' => $stagedPanPath,
            'aadhaar_path' => $stagedAadhaarPath,
            'aadhaar_qr_payload' => $validated['aadhaar_qr_payload'] ?? null,
            'aadhaar_extracted_text' => $validated['aadhaar_extracted_text'] ?? null,
        ]);

        // Pre-fill phone from logged-in user if card didn't have mobile number
        $phone = $aadhaarDetails['phone'] ?: (string) ($request->user()->phone ?? '');

        return response()->json([
            'ok' => true,
            'found' => $aadhaarDetails['found'] || $panNumber !== '',
            'source' => $aadhaarDetails['source'],
            'fields' => [
                'pan_number' => $panNumber,
                'aadhar_number' => $aadhaarDetails['aadhar_number'],
                'name' => $aadhaarDetails['name'] ?: (string) ($request->user()->name ?? ''),
                'dob' => $aadhaarDetails['dob'],
                'phone' => $phone,
                'email' => (string) ($request->user()->email ?? ''),
                'relation_type' => $aadhaarDetails['relation_type'],
                'guardian_name' => $aadhaarDetails['guardian_name'],
                'address' => $aadhaarDetails['address'],
                'taluk' => $aadhaarDetails['taluk'],
                'district' => $aadhaarDetails['district'],
                'state' => $aadhaarDetails['state'],
                'pincode' => $aadhaarDetails['pincode'],
            ],
            'message' => 'Documents scanned! Review your extracted details and create your profile.',
        ]);
    }

    /**
     * Step 2 "Create Profile": Verify Aadhaar match, persist UserInformation & aadhars, unlock Main Page.
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        $staged = $request->session()->get('onboarding_kyc');

        if (! $staged || empty($staged['aadhaar_path']) || empty($staged['pan_path'])
            || ! Storage::disk('local')->exists($staged['aadhaar_path'])
            || ! Storage::disk('local')->exists($staged['pan_path'])) {
            return $this->fail($request, 'Please upload your PAN card and Aadhaar card first (Step 1).');
        }

        $input = $request->all();
        $input['aadhar_number'] = preg_replace('/\D+/', '', (string) ($input['aadhar_number'] ?? ''));
        $input['pan_number'] = strtoupper(trim((string) ($input['pan_number'] ?? '')));
        $input['phone'] = preg_replace('/\D+/', '', (string) ($input['phone'] ?? ''));
        if (strlen($input['phone']) > 10 && str_starts_with($input['phone'], '91')) {
            $input['phone'] = substr($input['phone'], -10);
        }

        $validated = validator($input, [
            'pan_number' => [
                'required',
                'string',
                'size:10',
                function (string $attr, mixed $val, \Closure $fail): void {
                    if (! $this->verifier->isValidPanNumber((string) $val)) {
                        $fail('Please enter a valid 10-character PAN number (e.g. ABCDE1234F).');
                    }
                },
            ],
            'aadhar_number' => [
                'required',
                'digits:12',
                function (string $attr, mixed $val, \Closure $fail): void {
                    if (! $this->verifier->isValidAadhaarNumber((string) $val)) {
                        $fail('Please enter a valid 12-digit Aadhaar number.');
                    }
                },
            ],
            'name' => ['required', 'string', 'max:255'],
            'dob' => ['required', 'date', 'before:today'],
            'phone' => ['required', 'digits:10', 'regex:/^[6-9][0-9]{9}$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'relation_type' => ['nullable', 'string', 'max:10'],
            'guardian_name' => ['nullable', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:500'],
            'taluk' => ['nullable', 'string', 'max:255'],
            'district' => ['nullable', 'string', 'max:255'],
            'state' => ['nullable', 'string', 'max:255'],
            'pincode' => ['nullable', 'digits:6'],
            'occupation' => ['nullable', 'string', 'max:120'],
            'annual_income' => ['nullable', 'integer', 'min:0', 'max:1000000000'],
        ])->validate();

        $aadharHash = $this->verifier->hashAadhaarNumber($validated['aadhar_number']);
        $maskedAadhar = $this->verifier->maskAadhaarNumber($validated['aadhar_number']);

        $duplicateAadhaar = aadharr::where('aadhar_hash', $aadharHash)
            ->where('user_id', '!=', $user->id)
            ->exists();
        if ($duplicateAadhaar) {
            return $this->fail($request, 'This Aadhaar number is already linked to another account.');
        }

        $duplicatePan = UserInformation::where('pan_number', $validated['pan_number'])
            ->where('user_id', '!=', $user->id)
            ->exists();
        if ($duplicatePan) {
            return $this->fail($request, 'This PAN number is already linked to another account.');
        }

        // Verify entered details against uploaded Aadhaar document
        $aadhaarAbsolute = Storage::disk('local')->path($staged['aadhaar_path']);
        $uploadedMock = new \Illuminate\Http\UploadedFile(
            $aadhaarAbsolute,
            basename($aadhaarAbsolute),
            null,
            null,
            true
        );

        $verification = $this->verifier->verify(
            $validated,
            $uploadedMock,
            $staged['aadhaar_qr_payload'] ?? null,
            $staged['aadhaar_extracted_text'] ?? null
        );

        if (! $verification['verified']) {
            return $this->fail($request, $verification['message'], $verification);
        }

        // Move staged files to permanent private folders
        $finalPanPath = 'kyc_documents/pan/'.basename($staged['pan_path']);
        $finalAadhaarPath = 'kyc_documents/aadhaar/'.basename($staged['aadhaar_path']);
        Storage::disk('local')->move($staged['pan_path'], $finalPanPath);
        Storage::disk('local')->move($staged['aadhaar_path'], $finalAadhaarPath);

        DB::transaction(function () use ($user, $validated, $aadharHash, $maskedAadhar, $finalPanPath, $finalAadhaarPath, $verification): void {
            UserInformation::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'pan_number' => $validated['pan_number'],
                    'aadhar_masked' => $maskedAadhar,
                    'full_name' => trim($validated['name']),
                    'dob' => $validated['dob'],
                    'phone' => $validated['phone'],
                    'email' => $validated['email'] ?? $user->email,
                    'relation_type' => $validated['relation_type'] ?? null,
                    'guardian_name' => $validated['guardian_name'] ?? null,
                    'address' => trim($validated['address']),
                    'taluk' => $validated['taluk'] ?? null,
                    'district' => $validated['district'] ?? null,
                    'state' => $validated['state'] ?? null,
                    'pincode' => $validated['pincode'] ?? null,
                    'occupation' => $validated['occupation'] ?? null,
                    'annual_income' => $validated['annual_income'] ?? null,
                    'pan_document_path' => $finalPanPath,
                    'aadhar_document_path' => $finalAadhaarPath,
                    'kyc_verified_at' => now(),
                ]
            );

            aadharr::updateOrCreate(
                ['aadhar_hash' => $aadharHash],
                [
                    'user_id' => $user->id,
                    'aadhar_number' => $maskedAadhar,
                    'pan_number' => $validated['pan_number'],
                    'name' => trim($validated['name']),
                    'dob' => $validated['dob'],
                    'phone' => $validated['phone'],
                    'relation_type' => $validated['relation_type'] ?? null,
                    'guardian_name' => $validated['guardian_name'] ?? null,
                    'address' => trim($validated['address']),
                    'taluk' => $validated['taluk'] ?? null,
                    'district' => $validated['district'] ?? null,
                    'state' => $validated['state'] ?? null,
                    'pincode' => $validated['pincode'] ?? null,
                    'document_path' => $finalAadhaarPath,
                    'pan_document_path' => $finalPanPath,
                    'verification_status' => 'verified',
                    'match_score' => $verification['score'],
                    'verification_details' => $verification['checks'],
                    'verified_at' => now(),
                ]
            );

            $user->forceFill([
                'name' => trim($validated['name']),
                'kyc_completed_at' => now(),
            ])->save();
        });

        $request->session()->forget('onboarding_kyc');

        if ($request->expectsJson()) {
            return response()->json([
                'verified' => true,
                'redirect' => route('insurance.home'),
                'message' => 'Profile created and KYC verified! Redirecting to Insuredot plans...',
            ], 201);
        }

        return redirect()
            ->route('insurance.home')
            ->with('success', 'Welcome to Insuredot! Your KYC profile has been created.');
    }

    /**
     * @param  array<string, mixed>|null  $verification
     */
    private function fail(Request $request, string $message, ?array $verification = null): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'verified' => false,
                'message' => $message,
                'checks' => $verification['checks'] ?? null,
            ], 422);
        }

        return redirect()->back()->withInput()->withErrors(['kyc' => $message]);
    }
}
