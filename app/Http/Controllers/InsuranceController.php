<?php

namespace App\Http\Controllers;

use App\Models\InsuranceApplication;
use App\Services\InsuranceCatalogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class InsuranceController extends Controller
{
    public const PAISABAZAAR_CIBIL_URL = 'https://www.paisabazaar.com/cibil/how-to-check-cibil-score-by-pan-card/';

    public function __construct(private readonly InsuranceCatalogService $catalog)
    {
    }

    /**
     * Main Insuredot Page (accessible after login + KYC profile creation).
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $profile = $user->profile;
        $categories = $this->catalog->categories();
        $plans = $this->catalog->allPlans();
        $applications = $user->applications()->latest()->get();

        return view('insurance.index', [
            'user' => $user,
            'profile' => $profile,
            'categories' => $categories,
            'plans' => $plans,
            'applications' => $applications,
        ]);
    }

    /**
     * Insurance Application Form: pre-fills logged-in user's Aadhaar + PAN profile, asks only remaining fields + CIBIL.
     */
    public function apply(Request $request, string $slug): View
    {
        $plan = $this->catalog->findPlan($slug);
        abort_if($plan === null, 404);

        $user = $request->user();
        $profile = $user->profile;

        return view('insurance.apply', [
            'user' => $user,
            'profile' => $profile,
            'plan' => $plan,
            'paisabazaarUrl' => self::PAISABAZAAR_CIBIL_URL,
        ]);
    }

    /**
     * Save submitted insurance application with CIBIL score & pre-filled KYC profile.
     */
    public function submitApplication(Request $request, string $slug): RedirectResponse
    {
        $plan = $this->catalog->findPlan($slug);
        abort_if($plan === null, 404);

        $rules = [
            'coverage_amount' => ['required', 'integer', 'min:'.$plan['min_cover'], 'max:'.$plan['max_cover']],
            'tenure_years' => ['required', 'integer', 'in:'.implode(',', $plan['tenure_options'])],
            'annual_income' => ['required', 'integer', 'min:50000', 'max:1000000000'],
            'employment_type' => ['required', 'string', 'in:Salaried,Self-Employed,Business Owner,Government Employee,Student / Homemaker'],
            'employer_name' => ['required', 'string', 'max:255'],
            'designation' => ['required', 'string', 'max:150'],
            'monthly_net_salary' => ['required', 'integer', 'min:5000', 'max:100000000'],
            'work_experience_years' => ['required', 'integer', 'min:0', 'max:60'],
            'marital_status' => ['required', 'string', 'in:Single,Married,Divorced,Widowed'],
            'education' => ['required', 'string', 'max:60'],
            'nominee_name' => ['required', 'string', 'max:255'],
            'nominee_relation' => ['required', 'string', 'max:50'],
            'nominee_phone' => ['required', 'regex:/^[6-9][0-9]{9}$/'],
            'cibil_score' => ['required', 'integer', 'min:300', 'max:900'],
            'payslips' => ['required', 'array', 'min:1', 'max:6'],
            'payslips.*' => ['file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
            'offer_letter' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
            'bank_statement' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
            'declaration_accepted' => ['accepted'],
        ];

        foreach ($plan['specific_fields'] as $field) {
            $rules['extra.'.$field['name']] = ['required', 'string', 'max:255'];
        }

        $validated = $request->validate($rules, [
            'cibil_score.min' => 'CIBIL score must be between 300 and 900.',
            'cibil_score.max' => 'CIBIL score must be between 300 and 900.',
            'nominee_phone.regex' => 'Enter a valid 10-digit nominee mobile number.',
            'payslips.required' => 'Please upload your last 6 months payslip(s) (1 combined PDF or up to 6 files).',
            'offer_letter.required' => 'Please upload your Offer / Appointment Letter.',
            'declaration_accepted.accepted' => 'Please confirm the applicant declaration before submitting.',
        ]);

        $user = $request->user();
        $cibilScore = (int) $validated['cibil_score'];
        $cibilTier = $this->catalog->cibilTier($cibilScore);
        $estimatedPremium = $this->catalog->estimateAnnualPremium(
            $plan,
            (int) $validated['coverage_amount'],
            $cibilScore
        );

        $applicationNumber = 'INS-'.now()->format('Y').'-'.strtoupper(Str::random(6));
        $baseDir = "application_documents/{$user->id}/{$applicationNumber}";

        $payslipPaths = [];
        foreach ($request->file('payslips', []) as $file) {
            $payslipPaths[] = $file->store("{$baseDir}/payslips", 'local');
        }
        $offerLetterPath = $request->file('offer_letter')->store("{$baseDir}/offer_letter", 'local');
        $bankStatementPath = $request->hasFile('bank_statement')
            ? $request->file('bank_statement')->store("{$baseDir}/bank_statement", 'local')
            : null;

        InsuranceApplication::create([
            'user_id' => $user->id,
            'application_number' => $applicationNumber,
            'plan_slug' => $plan['slug'],
            'plan_name' => $plan['name'],
            'category' => $plan['category'],
            'coverage_amount' => (int) $validated['coverage_amount'],
            'tenure_years' => (int) $validated['tenure_years'],
            'estimated_annual_premium' => $estimatedPremium,
            'nominee_name' => trim($validated['nominee_name']),
            'nominee_relation' => trim($validated['nominee_relation']),
            'nominee_phone' => trim($validated['nominee_phone']),
            'marital_status' => $validated['marital_status'],
            'education' => $validated['education'],
            'annual_income' => (int) $validated['annual_income'],
            'employment_type' => $validated['employment_type'],
            'employer_name' => trim($validated['employer_name']),
            'designation' => trim($validated['designation']),
            'monthly_net_salary' => (int) $validated['monthly_net_salary'],
            'work_experience_years' => (int) $validated['work_experience_years'],
            'cibil_score' => $cibilScore,
            'cibil_tier' => $cibilTier,
            'additional_details' => $validated['extra'] ?? [],
            'payslip_paths' => $payslipPaths,
            'offer_letter_path' => $offerLetterPath,
            'bank_statement_path' => $bankStatementPath,
            'declaration_accepted' => true,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('insurance.home')
            ->with('success', "Application {$applicationNumber} submitted for {$plan['name']}! Estimated annual premium: ₹".number_format($estimatedPremium).' (CIBIL: '.$cibilScore.' - '.$cibilTier.').');
    }

    /**
     * View user's verified KYC & Profile details.
     */
    public function profile(Request $request): View
    {
        return view('insurance.profile', [
            'user' => $request->user(),
            'profile' => $request->user()->profile,
        ]);
    }
}
