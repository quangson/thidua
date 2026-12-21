<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmulationLog extends Model
{
    protected $fillable = ['annual_record_id', 'truoc', 'sau', 'changed_by'];

    protected $casts = [
        'truoc' => 'array',
        'sau' => 'array',
    ];

    public function annualRecord(): BelongsTo
    {
        return $this->belongsTo(AnnualRecord::class);
    }
}
