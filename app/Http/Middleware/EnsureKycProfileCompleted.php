<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureKycProfileCompleted
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->hasCompletedKyc()) {
            return redirect()
                ->route('onboarding.kyc')
                ->with('info', 'Please upload your PAN & Aadhaar and create your profile to access Insuredot plans.');
        }

        return $next($request);
    }
}
