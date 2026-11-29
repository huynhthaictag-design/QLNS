<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class ChucVu extends Model
{
    use BelongsToTenant;

    protected $table = 'chucvu';
    public $timestamps = false;

    protected $fillable = [
        'doanhnghiep_id',
        'ten_chucvu',
        'he_so_luong',
    ];
}
