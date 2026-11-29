<?php

namespace App\Http\Middleware;

use App\Services\TenantContext;
use Closure;
use Illuminate\Http\Request;

class EnsureSuperAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user || !$user->isSuperAdmin()) {
            if ($request->expectsJson()) {
                abort(403, 'Chỉ Super Admin mới có quyền truy cập khu vực quản trị nền tảng.');
            }

            return redirect()->route('dashboard.index')
                ->with('error', 'Bạn không có quyền truy cập trang Quản trị nền tảng (Super Admin).');
        }

        // Luôn xóa ngữ cảnh doanh nghiệp khi ở trang Super Admin để truy vấn toàn cục chính xác
        app(TenantContext::class)->clear();

        return $next($request);
    }
}
