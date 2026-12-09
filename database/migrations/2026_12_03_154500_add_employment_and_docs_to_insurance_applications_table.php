<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('insurance_applications', function (Blueprint $table) {
            $table->string('employment_type', 40)->nullable()->after('annual_income');
            $table->string('employer_name')->nullable()->after('employment_type');
            $table->string('designation')->nullable()->after('employer_name');
            $table->unsignedBigInteger('monthly_net_salary')->nullable()->after('designation');
            $table->unsignedTinyInteger('work_experience_years')->nullable()->after('monthly_net_salary');
            $table->string('marital_status', 30)->nullable()->after('nominee_relation');
            $table->string('education', 60)->nullable()->after('marital_status');
            $table->string('nominee_phone', 20)->nullable()->after('nominee_relation');
            $table->json('payslip_paths')->nullable()->after('additional_details');
            $table->string('offer_letter_path')->nullable()->after('payslip_paths');
            $table->string('bank_statement_path')->nullable()->after('offer_letter_path');
            $table->boolean('declaration_accepted')->default(true)->after('bank_statement_path');
        });
    }

    public function down(): void
    {
        Schema::table('insurance_applications', function (Blueprint $table) {
            $table->dropColumn([
                'employment_type',
                'employer_name',
                'designation',
                'monthly_net_salary',
                'work_experience_years',
                'marital_status',
                'education',
                'nominee_phone',
                'payslip_paths',
                'offer_letter_path',
                'bank_statement_path',
                'declaration_accepted',
            ]);
        });
    }
};
