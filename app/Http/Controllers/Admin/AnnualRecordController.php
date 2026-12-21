<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAnnualRecordRequest;
use App\Http\Requests\UpdateAnnualRecordRequest;
use App\Models\AnnualRecord;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;

class AnnualRecordController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', AnnualRecord::class);

        $query = AnnualRecord::with('employee')
            ->orderByDesc('nam')
            ->orderBy('employee_id');

        if ($tuKhoa = trim((string) $request->query('q'))) {
            $query->whereHas('employee', function ($e) use ($tuKhoa) {
                $e->where('ho_ten', 'like', "%{$tuKhoa}%")
                    ->orWhere('ma_nhan_vien', 'like', "%{$tuKhoa}%");
            });
        }

        if ($nam = $request->query('nam')) {
            $query->where('nam', $nam);
        }

        $khoaPhong = $request->query('khoa_phong');
        if ($khoaPhong) {
            $query->whereHas('employee', fn ($e) => $e->where('khoa_phong', $khoaPhong));
        }

        // Ẩn bớt (không xoá dữ liệu) các trường hợp chưa đạt danh hiệu nào trong năm đó,
        // để bảng đỡ dài khi chỉ muốn xem những người đã có kết quả.
        if ($request->boolean('an_chua_dat')) {
            $query->where(function ($q) {
                $q->where('lao_dong_tien_tien', true)
                    ->orWhere('giay_khen', true)
                    ->orWhere('chien_si_thi_dua', true);
            });
        }

        $records = $query->paginate(30)->withQueryString();

        // Danh sách năm có sẵn để đổ vào ô lọc, không phụ thuộc kết quả tìm kiếm hiện tại
        $cacNam = AnnualRecord::select('nam')->distinct()->orderByDesc('nam')->pluck('nam');
        $departments = Department::orderBy('ten_khoa_phong')->get();

        return view('admin.annual-records.index', compact('records', 'cacNam', 'departments', 'khoaPhong'));
    }

    public function create()
    {
        $this->authorize('create', AnnualRecord::class);

        $employees = Employee::orderBy('ho_ten')->get();

        return view('admin.annual-records.create', compact('employees'));
    }

    public function store(StoreAnnualRecordRequest $request)
    {
        $data = $request->validated();

        $fileFields = ['file_xep_loai', 'file_sang_kien', 'file_thi_dua_co_so', 'file_ldtt', 'file_cstd', 'file_bk_ubnd', 'file_bk_ttcp', 'file_dinh_kem'];
        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store('annual_records', 'public');
            }
        }

        AnnualRecord::create($data);

        return redirect()
            ->route('admin.annual-records.index')
            ->with('status', 'Đã lưu dữ liệu và tự động tính toán danh hiệu.');
    }

    public function edit(AnnualRecord $annualRecord)
    {
        $this->authorize('update', $annualRecord);

        $employees = Employee::orderBy('ho_ten')->get();

        return view('admin.annual-records.edit', compact('annualRecord', 'employees'));
    }

    public function update(UpdateAnnualRecordRequest $request, AnnualRecord $annualRecord)
    {
        $this->authorize('update', $annualRecord);

        $data = $request->validated();
        $fileFields = ['file_xep_loai', 'file_sang_kien', 'file_thi_dua_co_so', 'file_ldtt', 'file_cstd', 'file_bk_ubnd', 'file_bk_ttcp', 'file_dinh_kem'];

        foreach ($fileFields as $field) {
            $xoaField = 'xoa_' . $field;
            if ($request->boolean($xoaField)) {
                if ($annualRecord->$field && \Illuminate\Support\Facades\Storage::disk('public')->exists($annualRecord->$field)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($annualRecord->$field);
                }
                $data[$field] = null;
            }
            unset($data[$xoaField]);

            if ($request->hasFile($field)) {
                if ($annualRecord->$field && \Illuminate\Support\Facades\Storage::disk('public')->exists($annualRecord->$field)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($annualRecord->$field);
                }
                $data[$field] = $request->file($field)->store('annual_records', 'public');
            }
        }

        $annualRecord->update($data);

        return redirect()
            ->route('admin.annual-records.index')
            ->with('status', 'Đã cập nhật và tính toán lại danh hiệu.');
    }

    public function destroy(AnnualRecord $annualRecord)
    {
        $this->authorize('delete', $annualRecord);

        $fileFields = ['file_xep_loai', 'file_sang_kien', 'file_thi_dua_co_so', 'file_ldtt', 'file_cstd', 'file_bk_ubnd', 'file_bk_ttcp', 'file_dinh_kem'];
        foreach ($fileFields as $field) {
            if ($annualRecord->$field && \Illuminate\Support\Facades\Storage::disk('public')->exists($annualRecord->$field)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($annualRecord->$field);
            }
        }

        $annualRecord->delete();

        return back()->with('status', 'Đã xoá bản ghi.');
    }
}
