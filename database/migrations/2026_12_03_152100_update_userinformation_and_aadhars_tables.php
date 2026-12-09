<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('userinformation', function (Blueprint $table) {
            if (! Schema::hasColumn('userinformation', 'user_id')) {
                $table->foreignId('user_id')->unique()->after('id')->constrained()->cascadeOnDelete();
                $table->string('pan_number', 10)->unique()->after('user_id');
                $table->string('aadhar_masked', 20)->after('pan_number');
                $table->string('full_name')->after('aadhar_masked');
                $table->date('dob')->after('full_name');
                $table->string('phone', 20)->after('dob');
                $table->string('email')->nullable()->after('phone');
                $table->string('relation_type', 10)->nullable()->after('email');
                $table->string('guardian_name')->nullable()->after('relation_type');
                $table->text('address')->after('guardian_name');
                $table->string('taluk')->nullable()->after('address');
                $table->string('district')->nullable()->after('taluk');
                $table->string('state')->nullable()->after('district');
                $table->string('pincode', 10)->nullable()->after('state');
                $table->string('occupation')->nullable()->after('pincode');
                $table->unsignedBigInteger('annual_income')->nullable()->after('occupation');
                $table->string('pan_document_path')->after('annual_income');
                $table->string('aadhar_document_path')->after('pan_document_path');
                $table->timestamp('kyc_verified_at')->nullable()->after('aadhar_document_path');
            }
        });

        if (Schema::hasTable('aadhars')) {
            Schema::table('aadhars', function (Blueprint $table) {
                if (! Schema::hasColumn('aadhars', 'user_id')) {
                    $table->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
                }
                if (! Schema::hasColumn('aadhars', 'pan_number')) {
                    $table->string('pan_number', 10)->nullable()->after('aadhar_hash');
                }
                if (! Schema::hasColumn('aadhars', 'pan_document_path')) {
                    $table->string('pan_document_path')->nullable()->after('document_path');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('aadhars')) {
            Schema::table('aadhars', function (Blueprint $table) {
                if (Schema::hasColumn('aadhars', 'user_id')) {
                    $table->dropConstrainedForeignId('user_id');
                }
                foreach (['pan_number', 'pan_document_path'] as $col) {
                    if (Schema::hasColumn('aadhars', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
