<?php

namespace App\Models\Concerns;

use App\Models\DoanhNghiep;
use App\Scopes\TenantScope;
use App\Services\TenantContext;

trait BelongsToTenant
{
    public static function bootBelongsToTenant(): void
    {
        static::addGlobalScope(new TenantScope());

        static::creating(function ($model) {
            if (empty($model->doanhnghiep_id) && app(TenantContext::class)->hasTenant()) {
                $model->doanhnghiep_id = app(TenantContext::class)->id();
            }
        });
    }

    public function doanhNghiep()
    {
        return $this->belongsTo(DoanhNghiep::class, 'doanhnghiep_id');
    }
}
