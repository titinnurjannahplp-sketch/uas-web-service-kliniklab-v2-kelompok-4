<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class LabRequest extends Model
{
    protected $table = 'lab_requests';

    protected $fillable = [
        'request_id',
        'patient_code',
        'patient_name',
        'test_code',
        'test_name',
        'doctor_code',
        'priority',
        'notes',
        'status',
        'requested_at',
    ];

    protected $casts = [
        'requested_at' => 'datetime',
    ];

    public function result(): HasOne
    {
        return $this->hasOne(LabResult::class, 'request_id', 'request_id');
    }
}
