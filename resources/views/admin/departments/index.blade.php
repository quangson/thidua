<x-adminlte-layout title="Danh mục Khoa/phòng">
    {{-- Header Action --}}
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <button type="button" class="btn btn-outline-secondary mb-2" data-toggle="collapse" data-target="#importDeptCard">
            <i class="fas fa-file-excel text-success mr-1"></i> Import Excel
        </button>
        <a href="{{ route('admin.departments.create') }}" class="btn btn-primary mb-2">
            <i class="fas fa-plus mr-1"></i> Thêm khoa/phòng
        </a>
    </div>

    {{-- Collapsible Excel Import --}}
    <div class="collapse mb-3" id="importDeptCard">
        <div class="card card-outline card-success shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-file-excel text-success mr-1"></i> Import danh mục Khoa/phòng từ Excel
                </h3>
                <a href="{{ route('admin.departments.import.template') }}" class="btn btn-sm btn-outline-success">
                    <i class="fas fa-download mr-1"></i> Tải file mẫu
                </a>
            </div>
            <div class="card-body">
                <p class="text-muted small mb-3">
                    Mỗi thành phần 1 cột riêng: mã khoa/phòng (không bắt buộc), tên khoa/phòng, mô tả.
                </p>
                <form action="{{ route('admin.departments.import') }}" method="POST" enctype="multipart/form-data" class="d-flex flex-wrap gap-2 align-items-center">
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

    {{-- Departments Table --}}
    <div class="card card-outline card-primary">
        <div class="table-scroll-hint px-3 pt-2">
            <i class="fas fa-arrows-alt-h mr-1"></i> Vuốt ngang để xem đủ thông tin
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 120px;">Mã</th>
                        <th>Tên khoa / phòng</th>
                        <th>Mô tả</th>
                        <th class="text-center" style="width: 100px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($departments as $department)
                        <tr>
                            <td>
                                @if ($department->ma_khoa_phong)
                                    <span class="badge badge-light border">{{ $department->ma_khoa_phong }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="font-weight-bold text-dark">{{ $department->ten_khoa_phong }}</td>
                            <td class="text-muted small">{{ $department->mo_ta ?? '—' }}</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.departments.edit', $department) }}" class="btn btn-outline-secondary" title="Sửa">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <form action="{{ route('admin.departments.destroy', $department) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Xoá khoa/phòng {{ $department->ten_khoa_phong }}? Nhân viên đã gán khoa/phòng này sẽ không bị ảnh hưởng.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" title="Xoá">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    @if ($departments->isEmpty())
                        <tr>
                            <td colspan="4" class="text-center text-muted py-5">
                                <i class="fas fa-sitemap fa-3x mb-2 text-muted" style="opacity: 0.5;"></i>
                                <div>Chưa có khoa/phòng nào.</div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white d-flex justify-content-between align-items-center">
            <div class="small text-muted">
                Tổng số {{ $departments->total() }} khoa/phòng
            </div>
            <div>
                {{ $departments->links() }}
            </div>
        </div>
    </div>

    <script>
        document.getElementById('importFile')?.addEventListener('change', function (e) {
            var label = e.target.nextElementSibling;
            if (label) label.textContent = e.target.files[0]?.name || 'Chọn file...';
        });
    </script>
</x-adminlte-layout>
