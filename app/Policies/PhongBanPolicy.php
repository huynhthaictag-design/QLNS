<?php

namespace App\Policies;

use App\Models\PhongBan;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PhongBanPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->canManage();
    }

    public function create(User $user): bool
    {
        return $user->canManage();
    }

    public function update(User $user, PhongBan $phongBan): bool
    {
        return $user->canManage() && ($user->isSuperAdmin() || (int) $phongBan->doanhnghiep_id === (int) $user->doanhnghiep_id);
    }

    public function delete(User $user, PhongBan $phongBan): bool
    {
        return $user->isAdmin() && ($user->isSuperAdmin() || (int) $phongBan->doanhnghiep_id === (int) $phongBan->doanhnghiep_id);
    }
}
