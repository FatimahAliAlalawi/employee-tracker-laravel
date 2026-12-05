<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * دخول واحد للإدارة: المدير الذي سجّل دخوله من لوحة الإدارة بالصفحة الرئيسية (كوكي جلسة الإدارة
 * الموقّعة) يُعتبر مسجّل الدخول أيضًا في صفحات الإدارة (الموظفون، التقارير، الإعدادات...)
 * المعروضة داخل نفس اللوحة — بدون تسجيل دخول ثانٍ.
 */
class AdminTokenSession
{
    public function handle(Request $request, Closure $next)
    {
        if (! Auth::check()) {
            $token = (string) ($_COOKIE[\ET_Security::ADMIN_COOKIE] ?? '');
            $uid = $token !== '' ? \ET_Security::admin_user_id_from_token($token) : 0;
            if ($uid > 0) {
                Auth::loginUsingId($uid);
                $request->session()->regenerate();
            }
        }

        return $next($request);
    }
}
