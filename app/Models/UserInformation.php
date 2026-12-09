<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserInformation extends Model
{
    protected $table = 'userinformation';

    protected $fillable = [
        'user_id',
        'pan_number',
        'aadhar_masked',
        'full_name',
        'dob',
        'phone',
        'email',
        'relation_type',
        'guardian_name',
        'address',
        'taluk',
        'district',
        'state',
        'pincode',
        'occupation',
        'annual_income',
        'pan_document_path',
        'aadhar_document_path',
        'kyc_verified_at',
    ];

    protected function casts(): array
    {
        return [
            'dob' => 'date',
            'kyc_verified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
