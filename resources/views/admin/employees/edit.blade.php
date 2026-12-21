<x-adminlte-layout title="Sửa thông tin — {{ $employee->ho_ten }}">
    @if (session('generated_password'))
        <div class="alert alert-warning mb-3">
            <i class="fas fa-key mr-1"></i>
            Mật khẩu tài khoản: <code class="font-weight-bold">{{ session('generated_password') }}</code>
            <br>
            <small>Hãy thông báo cho nhân viên ngay — mật khẩu này chỉ hiển thị một lần và không thể xem lại sau khi rời trang.</small>
        </div>
    @endif

    <div class="row">
        {{-- Thông tin cá nhân & Công tác --}}
        <div class="col-12 col-lg-7 mb-4">
            <div class="card card-outline card-primary shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-user-edit text-primary mr-1"></i> Thông tin cán bộ nhân viên
                    </h3>
                    <a href="{{ route('admin.employees.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left mr-1"></i> Quay lại
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.employees.update', $employee) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-12 col-md-5 mb-3">
                                <label class="font-weight-bold text-muted small text-uppercase">Mã nhân viên <span class="text-danger">*</span></label>
                                <input type="text" name="ma_nhan_vien" value="{{ old('ma_nhan_vien', $employee->ma_nhan_vien) }}"
                                       class="form-control @error('ma_nhan_vien') is-invalid @enderror" required>
                                @error('ma_nhan_vien') <span class="invalid-feedback d-block small">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-12 col-md-7 mb-3">
                                <label class="font-weight-bold text-muted small text-uppercase">Họ và tên <span class="text-danger">*</span></label>
                                <input type="text" name="ho_ten" value="{{ old('ho_ten', $employee->ho_ten) }}"
                                       class="form-control @error('ho_ten') is-invalid @enderror" required>
                                @error('ho_ten') <span class="invalid-feedback d-block small">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold text-muted small text-uppercase">Khoa / Phòng</label>
                                <select name="khoa_phong" class="form-control">
                                    <option value="">-- Chọn khoa/phòng --</option>
                                    @if ($employee->khoa_phong && ! $departments->contains('ten_khoa_phong', $employee->khoa_phong))
                                        <option value="{{ $employee->khoa_phong }}" selected>
                                            {{ $employee->khoa_phong }} (chưa có trong danh mục)
                                        </option>
                                    @endif
                                    @foreach ($departments as $department)
                                        <option value="{{ $department->ten_khoa_phong }}" @selected(old('khoa_phong', $employee->khoa_phong) === $department->ten_khoa_phong)>
                                            {{ $department->ten_khoa_phong }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold text-muted small text-uppercase">Chức vụ</label>
                                <input type="text" name="chuc_vu" value="{{ old('chuc_vu', $employee->chuc_vu) }}" class="form-control" placeholder="Trưởng khoa, Phó khoa...">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold text-muted small text-uppercase">Ngày sinh</label>
                                <input type="date" name="ngay_sinh" value="{{ old('ngay_sinh', $employee->ngay_sinh?->format('Y-m-d')) }}" class="form-control">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold text-muted small text-uppercase">Số điện thoại</label>
                                <input type="text" name="so_dien_thoai" value="{{ old('so_dien_thoai', $employee->so_dien_thoai) }}" class="form-control" placeholder="09xxxxxxxx">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold text-muted small text-uppercase">Đối tượng</label>
                                <input type="text" name="doi_tuong" value="{{ old('doi_tuong', $employee->doi_tuong) }}" class="form-control" placeholder="Viên chức, HĐLĐ 68...">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold text-muted small text-uppercase">Chức danh nghề nghiệp</label>
                                <input type="text" name="chuc_danh" value="{{ old('chuc_danh', $employee->chuc_danh) }}" class="form-control" placeholder="Bác sĩ, Điều dưỡng...">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold text-muted small text-uppercase">Vị trí việc làm</label>
                                <input type="text" name="vi_tri_viec_lam" value="{{ old('vi_tri_viec_lam', $employee->vi_tri_viec_lam) }}" class="form-control" placeholder="BS chuyên khoa...">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold text-muted small text-uppercase">Ngày vào làm</label>
                                <input type="date" name="ngay_vao_lam" value="{{ old('ngay_vao_lam', $employee->ngay_vao_lam?->format('Y-m-d')) }}" class="form-control">
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold text-muted small text-uppercase">Ghi chú</label>
                            <input type="text" name="ghi_chu" value="{{ old('ghi_chu', $employee->ghi_chu) }}" class="form-control" placeholder="Ghi chú thêm...">
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save mr-1"></i> Lưu thông tin
                            </button>
                            <a href="{{ route('admin.employees.index') }}" class="btn btn-outline-secondary">Huỷ</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Tài khoản đăng nhập & Phân quyền --}}
        <div class="col-12 col-lg-5 mb-4" id="tai-khoan">
            <div class="card card-outline card-info shadow-sm h-100">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-shield-alt text-info mr-1"></i> Tài khoản đăng nhập & Phân quyền
                    </h3>
                </div>
                <div class="card-body">
                    @if ($employee->user)
                        <div class="bg-light p-3 rounded mb-3 border">
                            <div class="small text-muted text-uppercase font-weight-bold mb-1">Số CCCD (Tên đăng nhập)</div>
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <code class="font-weight-bold" style="font-size: 1.1rem;">{{ $employee->user->cccd }}</code>
                                @if (! $employee->user->is_active)
                                    <span class="badge badge-secondary ml-1">Đã khoá</span>
                                @elseif ($employee->user->must_change_password)
                                    <span class="badge badge-warning ml-1">Chưa đổi mật khẩu</span>
                                @else
                                    <span class="badge badge-success ml-1">Đang hoạt động</span>
                                @endif
                            </div>
                            <div>
                                <span class="badge {{ $employee->user->isAdmin() ? 'badge-danger' : 'badge-primary' }}">
                                    {{ $employee->user->roleLabel() }}
                                </span>
                            </div>
                        </div>

                        <div class="mb-4 d-flex flex-wrap gap-2">
                            <form action="{{ route('admin.employees.account.reset-password', $employee) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Đặt lại mật khẩu về mặc định (Admin@123) cho tài khoản này?');">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-undo mr-1"></i> Đặt lại mật khẩu
                                </button>
                            </form>

                            <form action="{{ route('admin.employees.account.toggle', $employee) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn {{ $employee->user->is_active ? 'btn-outline-danger' : 'btn-outline-success' }} btn-sm">
                                    <i class="fas {{ $employee->user->is_active ? 'fa-lock' : 'fa-unlock' }} mr-1"></i>
                                    {{ $employee->user->is_active ? 'Khoá tài khoản' : 'Mở khoá' }}
                                </button>
                            </form>
                        </div>

                        <hr>

                        <div class="font-weight-bold small text-muted text-uppercase mb-2">Thay đổi quyền hạn:</div>
                        <form action="{{ route('admin.employees.account.role', $employee) }}" method="POST"
                              onsubmit="return confirm('Thay đổi quyền của tài khoản này?');">
                            @csrf
                            @method('PATCH')
                            <div class="input-group mb-2">
                                <select name="role" class="form-control">
                                    <option value="employee" @selected(! $employee->user->isAdmin())>Nhân viên (Xem hồ sơ & thành tích của mình)</option>
                                    <option value="admin" @selected($employee->user->isAdmin())>Quản lý / Quản trị viên (Toàn quyền quản lý + Xem hồ sơ của mình)</option>
                                </select>
                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-primary btn-sm px-3">
                                        Lưu quyền
                                    </button>
                                </div>
                            </div>
                        </form>
                        <small class="text-muted">
                            Quản lý / Quản trị viên có toàn quyền quản lý dữ liệu thi đua, người dùng toàn cơ quan và vẫn xem được thông tin cá nhân của chính mình.
                        </small>
                    @else
                        <div class="alert alert-info py-2 px-3 small mb-3">
                            <i class="fas fa-info-circle mr-1"></i> Nhân viên này chưa có tài khoản đăng nhập hệ thống.
                        </div>

                        <form action="{{ route('admin.employees.account.store', $employee) }}" method="POST">
                            @csrf
                            <div class="form-group mb-3">
                                <label class="font-weight-bold text-muted small text-uppercase">Số CCCD (12 số) <span class="text-danger">*</span></label>
                                <input type="text" name="cccd" value="{{ old('cccd') }}" maxlength="12" inputmode="numeric" pattern="\d{12}"
                                       class="form-control @error('cccd') is-invalid @enderror" placeholder="Nhập 12 số CCCD" required>
                                @error('cccd') <span class="invalid-feedback d-block small">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label class="font-weight-bold text-muted small text-uppercase">Mật khẩu khởi tạo</label>
                                <input type="text" name="password" placeholder="Để trống để dùng mật khẩu mặc định: Admin@123" class="form-control">
                                @error('password') <span class="invalid-feedback d-block small">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label class="font-weight-bold text-muted small text-uppercase">Phân quyền</label>
                                <select name="role" class="form-control">
                                    <option value="employee" selected>Nhân viên (Xem hồ sơ & thành tích của mình)</option>
                                    <option value="admin">Quản lý / Quản trị viên (Toàn quyền quản lý + Xem hồ sơ của mình)</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-user-plus mr-1"></i> Cấp tài khoản ngay
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-adminlte-layout>
