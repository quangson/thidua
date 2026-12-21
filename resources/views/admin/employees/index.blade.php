<x-adminlte-layout title="Danh sách người dùng">
    {{-- Action Bar --}}
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-secondary mb-2" data-toggle="collapse" data-target="#importEmployeeCard">
                <i class="fas fa-file-excel text-success mr-1"></i> Import Excel
            </button>
        </div>
        <a href="{{ route('admin.employees.create') }}" class="btn btn-primary mb-2">
            <i class="fas fa-plus mr-1"></i> Thêm người dùng
        </a>
    </div>

    @if (session('import_generated_passwords') && count(session('import_generated_passwords')) > 0)
        <div class="alert alert-warning mb-3">
            <p class="font-weight-bold mb-1"><i class="fas fa-key mr-1"></i> Mật khẩu vừa tạo khi import (chỉ hiển thị 1 lần, hãy lưu lại ngay):</p>
            <ul class="mb-0 pl-3">
                @foreach (session('import_generated_passwords') as $maNhanVien => $password)
                    <li>{{ $maNhanVien }}: <code>{{ $password }}</code></li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Collapsible Excel Import --}}
    <div class="collapse mb-3" id="importEmployeeCard">
        <div class="card card-outline card-success shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-file-excel text-success mr-1"></i> Import danh sách nhân viên từ Excel
                </h3>
                <a href="{{ route('admin.employees.import.template') }}" class="btn btn-sm btn-outline-success">
                    <i class="fas fa-download mr-1"></i> Tải file mẫu Excel
                </a>
            </div>
            <div class="card-body">
                <p class="text-muted small mb-3">
                    Nếu điền cột <code>cccd</code>, hệ thống sẽ tạo luôn tài khoản đăng nhập (mật khẩu mặc định <code>Admin@123</code>).
                    Trong file mẫu có sẵn sheet "Hướng dẫn" giải thích chi tiết các cột.
                </p>
                <form action="{{ route('admin.employees.import') }}" method="POST" enctype="multipart/form-data" class="d-flex flex-wrap gap-2 align-items-center">
                    @csrf
                    <div class="custom-file flex-grow-1" style="max-width: 400px;">
                        <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="custom-file-input" id="importFile">
                        <label class="custom-file-label text-truncate" for="importFile">Chọn file Excel...</label>
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-upload mr-1"></i> Bắt đầu nạp file
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="card card-outline card-primary mb-3">
        <div class="card-body py-3">
            <form method="GET" class="row align-items-center">
                <div class="col-12 col-md-5 mb-2 mb-md-0">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white border-right-0 text-muted"><i class="fas fa-search"></i></span>
                        </div>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Tìm theo tên, mã NV hoặc CCCD..."
                               class="form-control border-left-0">
                    </div>
                </div>
                <div class="col-12 col-md-4 mb-2 mb-md-0">
                    <select name="khoa_phong" class="form-control">
                        <option value="">-- Tất cả khoa/phòng --</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->ten_khoa_phong }}" @selected(request('khoa_phong') === $department->ten_khoa_phong)>
                                {{ $department->ten_khoa_phong }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="fas fa-filter mr-1"></i> Lọc
                    </button>
                    @if (request('q') || request('khoa_phong'))
                        <a href="{{ route('admin.employees.index') }}" class="btn btn-outline-secondary" title="Xoá lọc">
                            <i class="fas fa-undo"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Bulk delete form --}}
    <form id="bulk-delete-form" action="{{ route('admin.employees.bulk-destroy') }}" method="POST"
          onsubmit="return confirm('Xoá tất cả nhân viên đã chọn? Hành động này không thể hoàn tác.');">
        @csrf
        @method('DELETE')
    </form>

    {{-- Main Employee Table --}}
    <div class="card card-outline card-secondary">
        <div class="card-header d-flex justify-content-between align-items-center py-2">
            <div class="custom-control custom-checkbox">
                <input type="checkbox" class="custom-control-input" id="select-all">
                <label class="custom-control-label small font-weight-bold cursor-pointer" for="select-all">Chọn tất cả trang này</label>
            </div>
            <button type="submit" form="bulk-delete-form" class="btn btn-danger btn-sm">
                <i class="fas fa-trash mr-1"></i> Xoá đã chọn
            </button>
        </div>

        <div class="table-scroll-hint px-3 pt-2">
            <i class="fas fa-arrows-alt-h mr-1"></i> Vuốt ngang để xem đủ thông tin nhân viên
        </div>

        <div class="card-body p-0 table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 38px;"></th>
                        <th>Họ tên</th>
                        <th>Mã NV</th>
                        <th>Khoa / Phòng</th>
                        <th>Chức danh</th>
                        <th>Điện thoại</th>
                        <th>Trạng thái tài khoản</th>
                        <th class="text-center" style="width: 100px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($employees as $employee)
                        <tr>
                            <td>
                                <input type="checkbox" class="row-checkbox" name="employee_ids[]"
                                       value="{{ $employee->id }}" form="bulk-delete-form">
                            </td>
                            <td>
                                <div class="font-weight-bold text-dark">{{ $employee->ho_ten }}</div>
                                <div class="small text-muted">{{ $employee->ngay_sinh ? \Carbon\Carbon::parse($employee->ngay_sinh)->format('d/m/Y') : '' }}</div>
                            </td>
                            <td>
                                <span class="badge badge-light border font-weight-normal">{{ $employee->ma_nhan_vien }}</span>
                            </td>
                            <td>{{ $employee->khoa_phong }}</td>
                            <td>{{ $employee->chuc_danh ?? '—' }}</td>
                            <td>{{ $employee->so_dien_thoai ?? '—' }}</td>
                            <td>
                                @if ($employee->user)
                                    <div class="d-flex align-items-center flex-wrap gap-1">
                                        <code class="text-dark">{{ $employee->user->cccd }}</code>
                                        @if ($employee->user->isAdmin())
                                            <span class="badge badge-danger ml-1">Quản lý</span>
                                        @endif
                                        @if (! $employee->user->is_active)
                                            <span class="badge badge-secondary ml-1">Đã khoá</span>
                                        @elseif ($employee->user->must_change_password)
                                            <span class="badge badge-warning ml-1">Chưa đổi MK</span>
                                        @else
                                            <span class="badge badge-success ml-1">Hoạt động</span>
                                        @endif
                                    </div>
                                @else
                                    <a href="{{ route('admin.employees.edit', $employee) }}#tai-khoan" class="btn btn-primary btn-xs" style="padding: 2px 8px; font-size: 11px;">
                                        <i class="fas fa-key mr-1"></i> Cấp tài khoản
                                    </a>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-outline-secondary" title="Sửa thông tin">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <form action="{{ route('admin.employees.destroy', $employee) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Xoá nhân viên {{ $employee->ho_ten }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" title="Xoá nhân viên">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    @if ($employees->isEmpty())
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="fas fa-users-slash fa-3x mb-2 text-muted" style="opacity: 0.5;"></i>
                                <div>Không tìm thấy nhân viên nào phù hợp.</div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center">
            <div class="small text-muted mb-2 mb-md-0">
                Hiển thị {{ $employees->firstItem() ?? 0 }} - {{ $employees->lastItem() ?? 0 }} trong tổng số {{ $employees->total() }} nhân viên
            </div>
            <div>
                {{ $employees->links() }}
            </div>
        </div>
    </div>

    <script>
        document.getElementById('select-all')?.addEventListener('change', function (e) {
            document.querySelectorAll('.row-checkbox').forEach(function (checkbox) {
                checkbox.checked = e.target.checked;
            });
        });
        document.getElementById('importFile')?.addEventListener('change', function (e) {
            var label = e.target.nextElementSibling;
            if (label) label.textContent = e.target.files[0]?.name || 'Chọn file...';
        });
    </script>
</x-adminlte-layout>
