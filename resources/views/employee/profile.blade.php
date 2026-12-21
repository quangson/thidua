<x-adminlte-layout title="Thông tin cá nhân">
    @if ($employee)
        {{-- Profile Banner Card --}}
        <div class="card card-outline card-primary mb-4">
            <div class="card-body p-4">
                <div class="d-flex flex-column flex-md-row align-items-center gap-3">
                    <div class="user-avatar-circle" style="width: 72px; height: 72px; font-size: 28px; box-shadow: 0 8px 16px rgba(37, 99, 235, 0.3);">
                        {{ mb_strtoupper(mb_substr($employee->ho_ten ?? 'U', 0, 1)) }}
                    </div>
                    <div class="text-center text-md-left flex-grow-1">
                        <h3 class="font-weight-bold text-dark mb-1">{{ $employee->ho_ten }}</h3>
                        <div class="d-flex flex-wrap justify-content-center justify-content-md-start gap-2 align-items-center">
                            <span class="badge badge-light border">{{ $employee->ma_nhan_vien }}</span>
                            <span class="badge badge-primary">{{ $employee->khoa_phong ?: 'Chưa cập nhật khoa/phòng' }}</span>
                            <span class="badge {{ $employee->user?->isAdmin() ? 'badge-danger' : 'badge-info' }}">
                                {{ $employee->user?->roleLabel() ?? 'Nhân viên' }}
                            </span>
                        </div>
                    </div>
                    <div class="mt-3 mt-md-0 d-flex gap-2">
                        <a href="{{ route('employee.profile.edit') }}" class="btn btn-primary">
                            <i class="fas fa-user-edit mr-1"></i> Cập nhật thông tin
                        </a>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-outline-secondary" title="Sửa toàn bộ hồ sơ với quyền Quản lý">
                                <i class="fas fa-user-shield mr-1"></i> Quản lý hồ sơ
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Detailed Info Cards --}}
        <div class="row">
            {{-- Công tác & Chức danh --}}
            <div class="col-12 col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title font-weight-bold">
                            <i class="fas fa-briefcase text-primary mr-1"></i> Thông tin công tác
                        </h3>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="text-muted small text-uppercase font-weight-bold">Khoa / Phòng</span>
                                <span class="font-weight-bold text-dark">{{ $employee->khoa_phong ?: '—' }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="text-muted small text-uppercase font-weight-bold">Chức danh</span>
                                <span class="text-dark">{{ $employee->chuc_danh ?: '—' }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="text-muted small text-uppercase font-weight-bold">Vị trí việc làm</span>
                                <span class="text-dark">{{ $employee->vi_tri_viec_lam ?: $employee->chuc_vu ?: '—' }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="text-muted small text-uppercase font-weight-bold">Đối tượng</span>
                                <span class="text-dark">{{ $employee->doi_tuong ?: '—' }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="text-muted small text-uppercase font-weight-bold">Ngày vào làm</span>
                                <span class="text-dark">{{ $employee->ngay_vao_lam?->format('d/m/Y') ?: '—' }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Thông tin cá nhân & Tài khoản --}}
            <div class="col-12 col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title font-weight-bold">
                            <i class="fas fa-id-card text-primary mr-1"></i> Thông tin cá nhân & Tài khoản
                        </h3>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="text-muted small text-uppercase font-weight-bold">Số CCCD (Đăng nhập)</span>
                                <code class="text-dark font-weight-bold">{{ $employee->user?->cccd ?? auth()->user()->cccd }}</code>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="text-muted small text-uppercase font-weight-bold">Số điện thoại</span>
                                <span class="text-dark">{{ $employee->so_dien_thoai ?: '—' }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="text-muted small text-uppercase font-weight-bold">Ngày sinh</span>
                                <span class="text-dark">{{ $employee->ngay_sinh?->format('d/m/Y') ?: '—' }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="text-muted small text-uppercase font-weight-bold">Email tài khoản</span>
                                <span class="text-dark">{{ $employee->user?->email ?: (auth()->user()->email ?: '—') }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="text-muted small text-uppercase font-weight-bold">Hồ sơ thi đua</span>
                                <a href="{{ route('employee.annual-records.index') }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-award mr-1"></i> Xem thành tích của tôi
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @else
        {{-- Tài khoản Quản trị viên chưa liên kết hồ sơ nhân viên --}}
        <div class="card card-outline card-warning mb-4">
            <div class="card-header">
                <h3 class="card-title font-weight-bold text-dark">
                    <i class="fas fa-shield-alt text-warning mr-1"></i> Tài khoản Quản lý / Quản trị viên hệ thống
                </h3>
            </div>
            <div class="card-body">
                <div class="alert alert-info py-2 px-3 small mb-4">
                    <i class="fas fa-info-circle mr-1"></i>
                    Tài khoản <strong>{{ auth()->user()->name }}</strong> (CCCD: <code>{{ auth()->user()->cccd }}</code>) hiện có quyền <strong>{{ auth()->user()->roleLabel() }}</strong> nhưng chưa liên kết với hồ sơ nhân viên cụ thể trong danh sách cán bộ.
                </div>

                <div class="row">
                    <div class="col-12 col-md-6 mb-4">
                        <div class="card h-100 bg-light border">
                            <div class="card-body">
                                <h5 class="font-weight-bold mb-3"><i class="fas fa-link text-primary mr-1"></i> Liên kết với hồ sơ nhân viên của bạn</h5>
                                <p class="small text-muted mb-3">
                                    Nếu bạn là một cán bộ nhân viên trong danh sách và muốn xem thông tin cá nhân cũng như thành tích thi đua của chính mình khi đăng nhập, hãy chọn tên của bạn bên dưới:
                                </p>
                                <form action="{{ route('employee.profile.link') }}" method="POST">
                                    @csrf
                                    <div class="form-group mb-3">
                                        <label class="small font-weight-bold text-uppercase text-muted">Chọn hồ sơ nhân viên</label>
                                        <select name="employee_id" class="form-control" required>
                                            <option value="">-- Chọn nhân viên của bạn --</option>
                                            @foreach ($unlinkedEmployees as $unlinked)
                                                <option value="{{ $unlinked->id }}">
                                                    {{ $unlinked->ho_ten }} ({{ $unlinked->ma_nhan_vien }}) — {{ $unlinked->khoa_phong }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fas fa-check mr-1"></i> Xác nhận liên kết hồ sơ
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6 mb-4">
                        <div class="card h-100 bg-light border">
                            <div class="card-body d-flex flex-column justify-content-between">
                                <div>
                                    <h5 class="font-weight-bold mb-3"><i class="fas fa-users-cog text-info mr-1"></i> Quản lý toàn bộ nhân sự</h5>
                                    <p class="small text-muted mb-3">
                                        Với quyền Quản lý / Quản trị viên, bạn có thể xem, tìm kiếm, chỉnh sửa và phân quyền cho tất cả cán bộ nhân viên trong hệ thống tại phân hệ Quản lý người dùng.
                                    </p>
                                </div>
                                <div>
                                    <a href="{{ route('admin.employees.index') }}" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-users mr-1"></i> Đến Quản lý người dùng
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</x-adminlte-layout>
