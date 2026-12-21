<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmployeeAccountRequest;
use App\Http\Requests\UpdateEmployeeAccountRoleRequest;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * Quản lý tài khoản đăng nhập gắn với 1 nhân viên: cấp tài khoản, đặt lại mật khẩu,
 * khoá/mở khoá, và phân quyền (employee <-> admin).
 *
 * Mật khẩu mặc định cho tài khoản mới hoặc vừa reset là User::DEFAULT_PASSWORD
 * (Admin@123) — hệ thống bắt buộc người dùng đổi mật khẩu ở lần đăng nhập kế tiếp.
 */
class EmployeeAccountController extends Controller
{
    public function store(StoreEmployeeAccountRequest $request, Employee $employee)
    {
        abort_if($employee->user, 422, 'Nhân viên này đã có tài khoản.');

        $password = $request->validated('password') ?: User::DEFAULT_PASSWORD;
        $role = $request->validated('role', 'employee');

        $employee->user()->create([
            'name' => $employee->ho_ten,
            'cccd' => $request->validated('cccd'),
            'password' => Hash::make($password),
            'role' => $role,
            'must_change_password' => $role === 'employee',
        ]);

        return back()
            ->with('status', 'Đã cấp tài khoản cho nhân viên.')
            ->with('generated_password', $password);
    }

    public function resetPassword(Employee $employee)
    {
        abort_unless($employee->user, 404, 'Nhân viên này chưa có tài khoản.');

        $employee->user->update([
            'password' => Hash::make(User::DEFAULT_PASSWORD),
            'must_change_password' => true,
        ]);

        return back()
            ->with('status', 'Đã đặt lại mật khẩu về mặc định.')
            ->with('generated_password', User::DEFAULT_PASSWORD);
    }

    public function toggleActive(Employee $employee)
    {
        abort_unless($employee->user, 404, 'Nhân viên này chưa có tài khoản.');

        $employee->user->update(['is_active' => ! $employee->user->is_active]);

        return back()->with('status', $employee->user->is_active
            ? 'Đã mở khoá tài khoản.'
            : 'Đã khoá tài khoản.');
    }

    public function updateRole(UpdateEmployeeAccountRoleRequest $request, Employee $employee)
    {
        abort_unless($employee->user, 404, 'Nhân viên này chưa có tài khoản.');

        // Không cho tự hạ quyền chính mình để tránh tự khoá mất quyền quản trị
        if ($employee->user->id === $request->user()->id && $request->validated('role') !== 'admin') {
            return back()->with('status', 'Bạn không thể tự hạ quyền của chính tài khoản đang đăng nhập.');
        }

        $employee->user->update(['role' => $request->validated('role')]);

        return back()->with('status', 'Đã cập nhật quyền tài khoản.');
    }
}
