<?php

namespace App\Http\Controllers;

use App\Models\InsuranceApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('admin_authenticated', false)) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $inputUser = strtolower(trim($validated['username']));
        $expectedUser = strtolower(trim((string) env('ADMIN_USERNAME', 'insure dot')));
        $expectedPass = (string) env('ADMIN_PASSWORD', 'password');

        $validUser = $inputUser === $expectedUser || ($expectedUser === 'insure dot' && $inputUser === 'insuredot');
        $validPass = hash_equals($expectedPass, $validated['password']);

        if (! $validUser || ! $validPass) {
            return redirect()
                ->back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Invalid admin username or password.']);
        }

        $request->session()->regenerate();
        $request->session()->put('admin_authenticated', true);
        $request->session()->put('admin_username', 'insure dot');

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['admin_authenticated', 'admin_username']);
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Logged out from Admin portal.');
    }

    public function dashboard(Request $request): View
    {
        $query = InsuranceApplication::with(['user.profile'])->latest();

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search): void {
                $q->where('application_number', 'like', "%{$search}%")
                    ->orWhere('plan_name', 'like', "%{$search}%")
                    ->orWhere('employer_name', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search): void {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    })
                    ->orWhereHas('user.profile', function ($pq) use ($search): void {
                        $pq->where('pan_number', 'like', "%{$search}%")
                            ->orWhere('full_name', 'like', "%{$search}%");
                    });
            });
        }

        if ($category = trim((string) $request->query('category', ''))) {
            $query->where('category', $category);
        }

        if ($status = trim((string) $request->query('status', ''))) {
            $query->where('status', $status);
        }

        $applications = $query->get();

        $stats = [
            'total' => InsuranceApplication::count(),
            'pending' => InsuranceApplication::where('status', 'pending')->count(),
            'under_review' => InsuranceApplication::where('status', 'under_review')->count(),
            'approved' => InsuranceApplication::where('status', 'approved')->count(),
        ];

        return view('admin.dashboard', [
            'applications' => $applications,
            'stats' => $stats,
            'filters' => [
                'search' => $search,
                'category' => $category,
                'status' => $status,
            ],
        ]);
    }

    public function showApplication(InsuranceApplication $application): View
    {
        $application->load(['user.profile']);

        return view('admin.show', [
            'application' => $application,
            'profile' => $application->user?->profile,
            'user' => $application->user,
        ]);
    }

    public function updateStatus(Request $request, InsuranceApplication $application): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:pending,under_review,pre_approved,approved,rejected'],
        ]);

        $application->update(['status' => $validated['status']]);

        return redirect()
            ->back()
            ->with('success', "Application {$application->application_number} status updated to ".str_replace('_', ' ', ucfirst($validated['status'])).'.');
    }

    public function downloadDocument(InsuranceApplication $application, string $type, int $index = 0): StreamedResponse
    {
        $application->load(['user.profile']);
        $profile = $application->user?->profile;

        $path = match ($type) {
            'offer_letter' => $application->offer_letter_path,
            'bank_statement' => $application->bank_statement_path,
            'payslip' => ($application->payslip_paths ?? [])[$index] ?? null,
            'pan' => $profile?->pan_document_path,
            'aadhaar' => $profile?->aadhar_document_path,
            default => null,
        };

        abort_if(! $path || ! Storage::disk('local')->exists($path), 404, 'Document not found.');

        return Storage::disk('local')->response($path);
    }
}
