<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Achievement extends Model
{
    protected $fillable = ['annual_record_id', 'ten_de_tai', 'loai', 'file_minh_chung'];

    public function annualRecord(): BelongsTo
    {
        return $this->belongsTo(AnnualRecord::class);
    }
}
