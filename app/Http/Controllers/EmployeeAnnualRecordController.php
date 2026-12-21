<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * Trang "Thành tích của tôi" — nhân viên và quản lý xem dữ liệu gắn với tài khoản
 * của mình (qua users.employee_id).
 */
class EmployeeAnnualRecordController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user() ?: auth()->user();
        $employee = $user?->employee;

        if (! $employee) {
            if ($user && $user->isAdmin()) {
                $records = collect();
                return view('employee.annual-records.index', compact('records', 'employee'));
            }

            abort(403, 'Tài khoản của bạn chưa được gắn với hồ sơ nhân viên. Vui lòng liên hệ quản trị viên.');
        }

        $records = $employee->annualRecords()
            ->with('achievements')
            ->orderByDesc('nam')
            ->get();

        return view('employee.annual-records.index', compact('records', 'employee'));
    }
}
