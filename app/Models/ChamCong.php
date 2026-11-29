<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChamCong extends Model
{
    use HasFactory;
    use BelongsToTenant;

    protected $table = 'chamcong';
    public $timestamps = false;

    protected $fillable = [
        'doanhnghiep_id',
        'phanca_id',
        'gio_checkin',
        'gio_checkout',
        'trang_thai',
    ];

    public function phanCa()
    {
        return $this->belongsTo(PhanCa::class, 'phanca_id');
    }
}
