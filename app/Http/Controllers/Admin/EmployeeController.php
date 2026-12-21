<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with('user')->orderBy('ho_ten');

        if ($q = trim((string) $request->query('q'))) {
            $query->where(function ($sub) use ($q) {
                $sub->where('ho_ten', 'like', "%{$q}%")
                    ->orWhere('ma_nhan_vien', 'like', "%{$q}%")
                    ->orWhereHas('user', fn ($u) => $u->where('cccd', 'like', "%{$q}%"));
            });
        }

        if ($kp = $request->query('khoa_phong')) {
            $query->where('khoa_phong', $kp);
        }

        $employees = $query->paginate(30)->withQueryString();
        $departments = Department::orderBy('ten_khoa_phong')->get();

        return view('admin.employees.index', compact('employees', 'departments'));
    }

    public function create()
    {
        $departments = Department::orderBy('ten_khoa_phong')->get();

        return view('admin.employees.create', compact('departments'));
    }

    /**
     * Tạo hồ sơ nhân viên VÀ tài khoản đăng nhập trong cùng 1 màn hình, 1 lần lưu.
     * Mật khẩu mặc định là User::DEFAULT_PASSWORD nếu admin để trống — tài khoản
     * loại "employee" sẽ bị bắt buộc đổi mật khẩu ở lần đăng nhập đầu tiên.
     */
    public function store(StoreEmployeeRequest $request)
    {
        $password = $request->validated('password') ?: User::DEFAULT_PASSWORD;

        $employee = DB::transaction(function () use ($request, $password) {
            $employee = Employee::create($request->safe()->only([
                'ma_nhan_vien', 'ho_ten', 'ngay_sinh', 'khoa_phong', 'doi_tuong',
                'vi_tri_viec_lam', 'chuc_danh', 'so_dien_thoai', 'chuc_vu',
                'ngay_vao_lam', 'ghi_chu',
            ]));

            $employee->user()->create([
                'name' => $employee->ho_ten,
                'cccd' => $request->validated('cccd'),
                'password' => Hash::make($password),
                'role' => $request->validated('role'),
                'must_change_password' => $request->validated('role') === 'employee',
            ]);

            return $employee;
        });

        return redirect()
            ->route('admin.employees.edit', $employee)
            ->with('status', 'Đã tạo nhân viên và cấp tài khoản đăng nhập.')
            ->with('generated_password', $password);
    }

    public function edit(Employee $employee)
    {
        $employee->load('user');
        $departments = Department::orderBy('ten_khoa_phong')->get();

        return view('admin.employees.edit', compact('employee', 'departments'));
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee)
    {
        $employee->update($request->validated());

        return redirect()
            ->route('admin.employees.index')
            ->with('status', 'Đã cập nhật thông tin nhân viên.');
    }

    public function destroy(Employee $employee)
    {
        // Xoá nhân viên sẽ kéo theo xoá annual_records (cascade) và huỷ liên kết tài khoản (nullOnDelete)
        $employee->delete();

        return back()->with('status', 'Đã xoá nhân viên.');
    }

    /**
     * Xoá nhiều nhân viên cùng lúc — nhận danh sách ID từ checkbox trong danh sách.
     */
    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'employee_ids' => ['required', 'array', 'min:1'],
            'employee_ids.*' => ['integer', 'exists:employees,id'],
        ]);

        $count = Employee::whereIn('id', $validated['employee_ids'])->delete();

        return back()->with('status', "Đã xoá {$count} nhân viên đã chọn.");
    }
}
