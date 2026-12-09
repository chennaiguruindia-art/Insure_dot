<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class aadharr extends Model
{
    protected $fillable = [
        'user_id',
        'aadhar_number',
        'aadhar_hash',
        'pan_number',
        'name',
        'dob',
        'phone',
        'relation_type',
        'guardian_name',
        'address',
        'taluk',
        'district',
        'state',
        'pincode',
        'document_path',
        'pan_document_path',
        'verification_status',
        'match_score',
        'verification_details',
        'verified_at',
    ];

    protected $table = 'aadhars'; // Specify the table name if it's different from the default

    protected function casts(): array
    {
        return [
            'dob' => 'date',
            'verification_details' => 'array',
            'verified_at' => 'datetime',
        ];
    }
}
