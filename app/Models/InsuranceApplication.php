<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InsuranceApplication extends Model
{
    protected $fillable = [
        'user_id',
        'application_number',
        'plan_slug',
        'plan_name',
        'category',
        'coverage_amount',
        'tenure_years',
        'estimated_annual_premium',
        'nominee_name',
        'nominee_relation',
        'nominee_phone',
        'marital_status',
        'education',
        'annual_income',
        'employment_type',
        'employer_name',
        'designation',
        'monthly_net_salary',
        'work_experience_years',
        'cibil_score',
        'cibil_tier',
        'additional_details',
        'payslip_paths',
        'offer_letter_path',
        'bank_statement_path',
        'declaration_accepted',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'additional_details' => 'array',
            'payslip_paths' => 'array',
            'declaration_accepted' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
