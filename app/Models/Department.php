<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = ['ma_khoa_phong', 'ten_khoa_phong', 'mo_ta'];
}
