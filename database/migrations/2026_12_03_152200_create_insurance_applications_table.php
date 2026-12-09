<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('insurance_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('application_number', 32)->unique();
            $table->string('plan_slug', 64);
            $table->string('plan_name');
            $table->string('category', 50);
            $table->unsignedBigInteger('coverage_amount');
            $table->unsignedSmallInteger('tenure_years');
            $table->unsignedInteger('estimated_annual_premium');
            $table->string('nominee_name');
            $table->string('nominee_relation', 50);
            $table->unsignedBigInteger('annual_income');
            $table->unsignedSmallInteger('cibil_score');
            $table->string('cibil_tier', 40);
            $table->json('additional_details')->nullable();
            $table->string('status', 30)->default('submitted');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('insurance_applications');
    }
};
