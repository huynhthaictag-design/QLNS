<?php

namespace App\Services;

use App\Models\DoanhNghiep;

class TenantContext
{
    protected ?int $tenantId = null;
    protected ?DoanhNghiep $tenant = null;

    public function setTenant(?DoanhNghiep $tenant): void
    {
        $this->tenant = $tenant;
        $this->tenantId = $tenant ? (int) $tenant->id : null;
    }

    public function setTenantId(?int $tenantId): void
    {
        $this->tenantId = $tenantId ? (int) $tenantId : null;
        if ($this->tenant && (int) $this->tenant->id !== $this->tenantId) {
            $this->tenant = null;
        }
    }

    public function clear(): void
    {
        $this->tenantId = null;
        $this->tenant = null;
    }

    public function id(): ?int
    {
        return $this->tenantId;
    }

    public function hasTenant(): bool
    {
        return $this->tenantId !== null;
    }

    public function tenant(): ?DoanhNghiep
    {
        if ($this->tenant === null && $this->tenantId !== null) {
            $this->tenant = DoanhNghiep::find($this->tenantId);
        }

        return $this->tenant;
    }

    /**
     * Thực thi callback trong ngữ cảnh của một doanh nghiệp cụ thể rồi khôi phục lại ngữ cảnh cũ.
     */
    public function forTenant($tenantOrId, callable $callback)
    {
        $prevTenant = $this->tenant;
        $prevId = $this->tenantId;

        try {
            if ($tenantOrId instanceof DoanhNghiep) {
                $this->setTenant($tenantOrId);
            } else {
                $this->setTenantId($tenantOrId ? (int) $tenantOrId : null);
            }

            return $callback();
        } finally {
            $this->tenant = $prevTenant;
            $this->tenantId = $prevId;
        }
    }

    /**
     * Thực thi callback không áp dụng bộ lọc doanh nghiệp (dành cho Super Admin / thống kê toàn nền tảng).
     */
    public function withoutTenant(callable $callback)
    {
        $prevTenant = $this->tenant;
        $prevId = $this->tenantId;

        try {
            $this->clear();

            return $callback();
        } finally {
            $this->tenant = $prevTenant;
            $this->tenantId = $prevId;
        }
    }
}
