<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LabResult extends Model
{
    protected $table = 'lab_results';

    protected $fillable = [
        'request_id',
        'parameter',
        'value',
        'unit',
        'validated',
    ];

    protected $casts = [
        'validated' => 'boolean',
    ];

    public function request(): BelongsTo
    {
        return $this->belongsTo(LabRequest::class, 'request_id', 'request_id');
    }
}
