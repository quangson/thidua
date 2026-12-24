<?php

use App\Http\Controllers\Admin\AnnualRecordController as AdminAnnualRecordController;
use App\Http\Controllers\Admin\AnnualRecordTrackingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DepartmentController as AdminDepartmentController;
use App\Http\Controllers\Admin\DepartmentImportController;
use App\Http\Controllers\Admin\EmployeeAccountController;
use App\Http\Controllers\Admin\EmployeeController as AdminEmployeeController;
use App\Http\Controllers\Admin\EmployeeImportController;
use App\Http\Controllers\Admin\EmulationImportController;
use App\Http\Controllers\DepartmentOverviewController;
use App\Http\Controllers\EmployeeAnnualRecordController;
use App\Http\Controllers\EmployeeProfileController;
use App\Http\Controllers\ForcePasswordChangeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Trang chủ mặc định: đưa thẳng người dùng đã đăng nhập tới trang phù hợp, chưa đăng nhập thì ra trang login
Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return auth()->user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('employee.annual-records.index');
});

// Một số view của Breeze có link cứng tới route tên 'dashboard' (ví dụ logo trên thanh menu)
Route::get('/dashboard', function () {
    return redirect('/');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {

    // ---- Trang bắt buộc đổi mật khẩu — KHÔNG bọc middleware 'force.password.change'
    // vì chính trang này là nơi để thoát khỏi tình trạng bị chặn ----
    Route::get('/doi-mat-khau-bat-buoc', [ForcePasswordChangeController::class, 'show'])
        ->name('password.force-change');
    Route::put('/doi-mat-khau-bat-buoc', [ForcePasswordChangeController::class, 'update'])
        ->name('password.force-change.update');

    // ---- Mọi route còn lại: nếu tài khoản đang phải đổi mật khẩu mặc định, luôn bị
    // chuyển hướng về trang trên trước khi làm được bất kỳ việc gì khác ----
    Route::middleware('force.password.change')->group(function () {

        // ---- Hồ sơ tài khoản do Laravel Breeze tạo sẵn (đổi tên/mật khẩu/ảnh...) ----
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        // ---- Nhân viên: xem/sửa thông tin cá nhân và xem thành tích của chính mình ----
        Route::get('/thong-tin-ca-nhan', [EmployeeProfileController::class, 'show'])
            ->name('employee.profile');
        Route::get('/thong-tin-ca-nhan/sua', [EmployeeProfileController::class, 'edit'])
            ->name('employee.profile.edit');
        Route::put('/thong-tin-ca-nhan', [EmployeeProfileController::class, 'update'])
            ->name('employee.profile.update');
        Route::post('/thong-tin-ca-nhan/lien-ket', [EmployeeProfileController::class, 'linkMyEmployee'])
            ->name('employee.profile.link');
        Route::delete('/thong-tin-ca-nhan/lien-ket', [EmployeeProfileController::class, 'unlinkMyEmployee'])
            ->name('employee.profile.unlink');
        Route::get('/thanh-tich-cua-toi', [EmployeeAnnualRecordController::class, 'index'])
            ->name('employee.annual-records.index');
        Route::get('/toan-khoa', [DepartmentOverviewController::class, 'index'])
            ->name('department.overview');

        // ---- Thông báo trong hệ thống — dùng chung cho cả admin lẫn nhân viên ----
        Route::get('/thong-bao', [NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/thong-bao/danh-dau-da-doc', [NotificationController::class, 'markAllRead'])
            ->name('notifications.mark-all-read');

        // ---- Quản trị viên: quản lý toàn viện ----
        Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
            Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

            Route::get('annual-records-tracking', [AnnualRecordTrackingController::class, 'index'])
                ->name('annual-records.tracking');

            Route::delete('annual-records-by-year', [AdminAnnualRecordController::class, 'destroyByYear'])
                ->name('annual-records.destroy-by-year');

            Route::resource('annual-records', AdminAnnualRecordController::class)->except(['show']);

            // ---- Import file theo dõi thi đua (bảng ngang nhiều năm) ----
            Route::get('annual-records-import/template', [EmulationImportController::class, 'template'])
                ->name('annual-records.import.template');
            Route::post('annual-records-import', [EmulationImportController::class, 'store'])
                ->name('annual-records.import');

            Route::delete('employees-bulk-destroy', [AdminEmployeeController::class, 'bulkDestroy'])
                ->name('employees.bulk-destroy');

            Route::resource('employees', AdminEmployeeController::class)->except(['show']);

            Route::post('employees/{employee}/account', [EmployeeAccountController::class, 'store'])
                ->name('employees.account.store');
            Route::put('employees/{employee}/account/reset-password', [EmployeeAccountController::class, 'resetPassword'])
                ->name('employees.account.reset-password');
            Route::patch('employees/{employee}/account/toggle', [EmployeeAccountController::class, 'toggleActive'])
                ->name('employees.account.toggle');
            Route::patch('employees/{employee}/account/role', [EmployeeAccountController::class, 'updateRole'])
                ->name('employees.account.role');

            Route::get('employees-import/template', [EmployeeImportController::class, 'template'])
                ->name('employees.import.template');
            Route::post('employees-import', [EmployeeImportController::class, 'store'])
                ->name('employees.import');

            // ---- Danh mục Khoa/phòng ----
            Route::resource('departments', AdminDepartmentController::class)->except(['show']);

            Route::get('departments-import/template', [DepartmentImportController::class, 'template'])
                ->name('departments.import.template');
            Route::post('departments-import', [DepartmentImportController::class, 'store'])
                ->name('departments.import');
        });
    });
});

// QUAN TRỌNG: dòng này nạp route đăng nhập/đăng ký/quên mật khẩu do Laravel Breeze tạo ra
// (routes/auth.php). Không được xoá dòng này, nếu không /login sẽ báo 404.
require __DIR__.'/auth.php';
