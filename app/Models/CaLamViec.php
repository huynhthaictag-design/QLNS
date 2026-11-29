<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class CaLamViec extends Model
{
    use BelongsToTenant;

    protected $table = 'calamviec';
    public $timestamps = false;

    protected $fillable = [
        'doanhnghiep_id',
        'ma_ca',
        'ten_ca',
        'gio_bat_dau',
        'gio_ket_thuc',
        'so_gio_cong',
        'mau_nhan',
    ];
}
