<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

/**
 * Trang "Thông tin cá nhân" — người dùng (cả nhân viên và người có quyền quản lý)
 * tự xem VÀ sửa một phần hồ sơ của chính mình (họ tên, khoa/phòng, chức vụ).
 */
class EmployeeProfileController extends Controller
{
    public function show(Request $request)
    {
        $employee = $request->user()->employee;

        if (! $employee) {
            if ($request->user()->isAdmin()) {
                $unlinkedEmployees = Employee::whereDoesntHave('user')->orderBy('ho_ten')->get();
                return view('employee.profile', [
                    'employee' => null,
                    'unlinkedEmployees' => $unlinkedEmployees,
                ]);
            }

            abort(403, 'Tài khoản của bạn chưa được gắn với hồ sơ nhân viên. Vui lòng liên hệ quản trị viên.');
        }

        $employee->load('user');

        return view('employee.profile', compact('employee'));
    }

    public function edit(Request $request)
    {
        $employee = $this->currentEmployee($request);

        return view('employee.profile-edit', compact('employee'));
    }

    public function update(Request $request)
    {
        $employee = $this->currentEmployee($request);

        $validated = $request->validate([
            'ho_ten' => ['required', 'string', 'max:255'],
            'khoa_phong' => ['nullable', 'string', 'max:255'],
            'chuc_vu' => ['nullable', 'string', 'max:255'],
        ]);

        $employee->update($validated);

        // Đồng bộ tên hiển thị của tài khoản theo họ tên mới
        $employee->user->update(['name' => $validated['ho_ten']]);

        return redirect()->route('employee.profile')->with('status', 'Đã cập nhật thông tin cá nhân.');
    }

    /**
     * Cho phép tài khoản Quản trị viên chưa có hồ sơ liên kết với 1 hồ sơ nhân viên cụ thể.
     */
    public function linkMyEmployee(Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403);

        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
        ]);

        $employee = Employee::findOrFail($validated['employee_id']);

        if ($employee->user && $employee->user->id !== $request->user()->id) {
            return back()->withErrors(['employee_id' => 'Nhân viên này đã được liên kết với một tài khoản khác.']);
        }

        $request->user()->update([
            'employee_id' => $employee->id,
            'name' => $employee->ho_ten,
        ]);

        return redirect()->route('employee.profile')->with('status', 'Đã liên kết tài khoản Quản lý với hồ sơ nhân viên thành công.');
    }

    /**
     * Huỷ liên kết hồ sơ nhân viên của tài khoản Quản trị viên.
     */
    public function unlinkMyEmployee(Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403);

        $request->user()->update(['employee_id' => null]);

        return redirect()->route('employee.profile')->with('status', 'Đã huỷ liên kết hồ sơ nhân viên.');
    }

    private function currentEmployee(Request $request)
    {
        $employee = $request->user()->employee;

        abort_unless($employee, 403, 'Tài khoản của bạn chưa được gắn với hồ sơ nhân viên. Vui lòng liên hệ quản trị viên.');

        return $employee;
    }
}
