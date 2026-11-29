<?php

namespace App\Observers;

use App\Models\PhongBan;
use Illuminate\Support\Facades\Cache;

class PhongBanObserver
{
    public function saving(PhongBan $phongBan): void
    {
        if (!empty($phongBan->ma_phongban)) {
            $phongBan->ma_phongban = mb_strtoupper(trim($phongBan->ma_phongban));
        }
        if (!empty($phongBan->ten_phongban)) {
            $phongBan->ten_phongban = trim($phongBan->ten_phongban);
        }
    }

    public function saved(PhongBan $phongBan): void
    {
        $this->clearDepartmentCache($phongBan);
    }

    public function deleted(PhongBan $phongBan): void
    {
        $this->clearDepartmentCache($phongBan);
    }

    private function clearDepartmentCache(PhongBan $phongBan): void
    {
        if ($phongBan->doanhnghiep_id) {
            Cache::forget('phongban_kpis_dn_' . $phongBan->doanhnghiep_id);
        }
    }
}
