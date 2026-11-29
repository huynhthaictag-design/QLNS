<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class PhanCa extends Model
{
    use BelongsToTenant;

    protected $table = 'phanca';
    public $timestamps = false;

    protected $fillable = [
        'doanhnghiep_id',
        'nhanvien_id',
        'calamviec_id',
        'ngay_lam_viec',
        'ghi_chu',
    ];

    public function nhanVien()
    {
        return $this->belongsTo(User::class, 'nhanvien_id');
    }

    public function caLamViec()
    {
        return $this->belongsTo(CaLamViec::class, 'calamviec_id');
    }

    public function chamCong()
    {
        return $this->hasOne(ChamCong::class, 'phanca_id');
    }
}
