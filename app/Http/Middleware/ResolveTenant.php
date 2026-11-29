<?php

namespace App\Http\Middleware;

use App\Models\DoanhNghiep;
use App\Services\SchemaAutoSync;
use App\Services\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class ResolveTenant
{
    public function handle(Request $request, Closure $next)
    {
        SchemaAutoSync::ensureUpToDate();

        $user = $request->user();
        if (!$user) {
            return redirect()->route('login');
        }

        // Nếu là Super Admin: cho phép truy cập chế độ xem trước 1 doanh nghiệp nếu đã chọn, ngược lại chuyển về cổng Super Admin
        if ($user->isSuperAdmin()) {
            $previewTenantId = $request->session()->get('superadmin_tenant_id');
            if ($previewTenantId) {
                $dn = DoanhNghiep::find($previewTenantId);
                if ($dn) {
                    app(TenantContext::class)->setTenant($dn);
                    View::share('currentTenant', $dn);
                    View::share('isSuperAdminPreview', true);

                    return $next($request);
                }
                $request->session()->forget('superadmin_tenant_id');
            }

            return redirect()->route('superadmin.dashboard');
        }

        if (!$user->doanhnghiep_id) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'Tài khoản chưa được liên kết với doanh nghiệp nào.']);
        }

        $dn = DoanhNghiep::find($user->doanhnghiep_id);

        if (!$dn || !$dn->isActive()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'Doanh nghiệp của bạn hiện đang tạm khóa dịch vụ trên nền tảng SaaS.']);
        }

        if ($dn->isExpired()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'Gói thuê bao của doanh nghiệp "' . $dn->ten_dn . '" đã hết hạn sử dụng. Vui lòng liên hệ Quản trị nền tảng để gia hạn.']);
        }

        app(TenantContext::class)->setTenant($dn);
        View::share('currentTenant', $dn);
        View::share('isSuperAdminPreview', false);

        return $next($request);
    }
}
