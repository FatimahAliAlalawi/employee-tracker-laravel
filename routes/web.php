<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminUsersController;
use App\Http\Controllers\AppController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

/*
| ثلاث صفحات:
|   /          صفحة الدخول (بريد + كلمة مرور) — وأيضًا ?et_file=... لفتح المرفقات المحمية
|   /employee  صفحة الموظف
|   /admin     صفحة الإدارة (كل شيء: المهام، الحضور، الإجازات، الموظفون، التقارير، الإعدادات...)
*/
Route::get('/', [AuthController::class, 'show'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:30,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/login', fn () => redirect('/'));

Route::get('/employee', [AppController::class, 'employee'])->name('employee');

Route::middleware(['admin.token', 'auth'])->group(function () {
    Route::get('/admin', [AppController::class, 'admin'])->name('admin');

    // أقسام الإدارة التي تُعرض داخل صفحة الإدارة (?embed=1)
    Route::get('/admin/et-admins', [AdminUsersController::class, 'index'])->name('admins.index');
    Route::post('/admin/et-admins', [AdminUsersController::class, 'store'])->name('admins.store');
    Route::post('/admin/et-admins/{user}/password', [AdminUsersController::class, 'updatePassword'])->name('admins.password');
    Route::post('/admin/et-admins/{user}/delete', [AdminUsersController::class, 'destroy'])->name('admins.destroy');

    Route::match(['get', 'post'], '/admin/{page}', [AdminController::class, 'show'])
        ->where('page', 'employee-tracker|et-[a-z-]+')
        ->name('admin.page');
});
