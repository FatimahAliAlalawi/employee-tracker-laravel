<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** صفحة الموظف (/employee) وصفحة الإدارة (/admin) — نفس الواجهة، كل صفحة تفتح القسم الخاص بها */
class AppController extends Controller
{
    public function employee(Request $request)
    {
        $employeeId = AuthController::employeeIdFromSession($request);
        if ($employeeId <= 0) {
            $request->session()->forget(AuthController::EMPLOYEE_SESSION_KEY);
            return redirect('/');
        }

        $employee = \ET_Employees::get($employeeId);
        $token = (string) $request->session()->get(AuthController::EMPLOYEE_SESSION_KEY);

        return $this->page('employee', [
            'employee_session' => \ET_REST_API::employee_session_payload($employee, $token),
        ]);
    }

    public function admin(Request $request)
    {
        $token = \ET_Security::issue_admin_session_token(Auth::id());
        \ET_Security::set_cookie(\ET_Security::ADMIN_COOKIE, $token, time() + 12 * HOUR_IN_SECONDS);

        return $this->page('admin', [
            'admin_token' => $token,
            'admin_name'  => (string) Auth::user()->name,
        ]);
    }

    private function page(string $mode, array $extra)
    {
        return response()
            ->view('tracker.app', array_merge([
                'mode'             => $mode,
                'system_name'      => (string) \ET_Settings::get()['system_name'],
                'rest_url'         => rest_url(\ET_REST_API::NS),
                'nonce'            => csrf_token(),
                'employee_session' => null,
                'admin_token'      => '',
                'admin_name'       => '',
            ], $extra))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }
}
