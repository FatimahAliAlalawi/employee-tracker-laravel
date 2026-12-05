<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

/**
 * صفحة الدخول الموحّدة (/): بريد + كلمة مرور للجميع. النظام يحدد نوع الحساب:
 * مدير ⇒ صفحة الإدارة (/admin)، موظف ⇒ صفحة الموظف (/employee).
 * وأيضًا ?et_file=... لفتح المرفقات المحمية (نفس صيغة روابط النسخة السابقة).
 */
class AuthController extends Controller
{
    public const EMPLOYEE_SESSION_KEY = 'et_employee_token';

    public function show(Request $request)
    {
        if ($request->query->has(\ET_Files::QUERY_VAR)) {
            return \ET_Files::serve((string) $request->query(\ET_Files::QUERY_VAR));
        }
        if (Auth::check()) {
            return redirect('/admin');
        }
        if (self::employeeIdFromSession($request) > 0) {
            return redirect('/employee');
        }

        return response()
            ->view('tracker.login', [
                'system_name' => (string) \ET_Settings::get()['system_name'],
                'error'       => (string) session('login_error', ''),
                'email'       => (string) old('email', ''),
            ])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function login(Request $request)
    {
        $email = strtolower(trim((string) $request->input('email', '')));
        $password = (string) $request->input('password', '');
        $fail = fn (string $msg) => redirect('/')->withInput(['email' => $email])->with('login_error', $msg);

        if ($email === '' || $password === '') {
            return $fail('أدخل البريد الإلكتروني وكلمة المرور.');
        }

        // قفل مؤقت لكل حساب ولكل IP بعد محاولات خاطئة متتالية
        $acctKey = 'login:' . sha1($email);
        $ipKey = 'login-ip:' . $request->ip();
        if (RateLimiter::tooManyAttempts($acctKey, 5) || RateLimiter::tooManyAttempts($ipKey, 30)) {
            $minutes = (int) ceil(max(RateLimiter::availableIn($acctKey), RateLimiter::availableIn($ipKey)) / 60);
            return $fail('تم إيقاف الدخول مؤقتًا بسبب محاولات خاطئة متكررة. حاول بعد ' . max(1, $minutes) . ' دقيقة أو تواصل مع الإدارة.');
        }

        // 1) حساب مدير؟
        $admin = \ET_Security::find_admin_by_credentials($email, $password);
        if ($admin) {
            RateLimiter::clear($acctKey);
            Auth::login($admin, $request->boolean('remember'));
            $request->session()->regenerate();

            return redirect('/admin');
        }

        // 2) حساب موظف؟
        $employee = \ET_Employees::find_active_by_email($email);
        if ($employee && trim((string) $employee->access_code) !== '' && \ET_Security::code_matches($password, (string) $employee->access_code)) {
            RateLimiter::clear($acctKey);
            $request->session()->regenerate();
            $token = \ET_Security::issue_employee_token($employee->id);
            $request->session()->put(self::EMPLOYEE_SESSION_KEY, $token);
            \ET_Security::set_cookie(\ET_Security::EMPLOYEE_COOKIE, $token, time() + \ET_Security::employee_session_hours() * HOUR_IN_SECONDS);

            return redirect('/employee');
        }

        RateLimiter::hit($acctKey, 900);
        RateLimiter::hit($ipKey, 900);

        // رسالة واحدة لكل حالات الفشل حتى لا يُعرف إن كان البريد مسجّلًا أصلًا
        return $fail('البريد الإلكتروني أو كلمة المرور غير صحيحة.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        \ET_Security::clear_cookie(\ET_Security::EMPLOYEE_COOKIE);
        \ET_Security::clear_cookie(\ET_Security::ADMIN_COOKIE);

        return redirect('/');
    }

    /** رقم الموظف صاحب جلسة الموظف الحالية (توكن صالح)، أو 0 */
    public static function employeeIdFromSession(Request $request): int
    {
        $token = (string) $request->session()->get(self::EMPLOYEE_SESSION_KEY, '');
        if ($token === '') {
            return 0;
        }
        $id = \ET_Security::verify_employee_token($token);

        return is_wp_error($id) ? 0 : (int) $id;
    }
}
