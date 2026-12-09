<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('aadhars', function (Blueprint $table) {
            $table->id();
            $table->string('aadhar_number', 20);
            $table->string('aadhar_hash', 64)->unique();
            $table->string('name');
            $table->date('dob');
            $table->string('phone', 25)->nullable();
            $table->string('relation_type', 10)->nullable();
            $table->string('guardian_name')->nullable();
            $table->text('address');
            $table->string('taluk')->nullable();
            $table->string('district')->nullable();
            $table->string('state')->nullable();
            $table->string('pincode', 10)->nullable();
            $table->string('document_path');
            $table->string('verification_status', 30)->default('verified');
            $table->unsignedTinyInteger('match_score')->default(0);
            $table->json('verification_details')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aadhars');
    }
};
