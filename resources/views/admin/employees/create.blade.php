<x-adminlte-layout title="Thêm người dùng mới">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
            <form action="{{ route('admin.employees.store') }}" method="POST">
                @csrf

                <div class="row">
                    {{-- Thông tin cá nhân & Công tác --}}
                    <div class="col-12 col-lg-7 mb-4">
                        <div class="card card-outline card-primary shadow-sm h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h3 class="card-title font-weight-bold">
                                    <i class="fas fa-user-plus text-primary mr-1"></i> Thông tin cán bộ nhân viên
                                </h3>
                                <a href="{{ route('admin.employees.index') }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-arrow-left mr-1"></i> Quay lại
                                </a>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12 col-md-5 mb-3">
                                        <label class="font-weight-bold text-muted small text-uppercase">Mã nhân viên <span class="text-danger">*</span></label>
                                        <input type="text" name="ma_nhan_vien" value="{{ old('ma_nhan_vien') }}"
                                               class="form-control @error('ma_nhan_vien') is-invalid @enderror" placeholder="VD: NV001" required>
                                        @error('ma_nhan_vien') <span class="invalid-feedback d-block small">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-12 col-md-7 mb-3">
                                        <label class="font-weight-bold text-muted small text-uppercase">Họ và tên <span class="text-danger">*</span></label>
                                        <input type="text" name="ho_ten" value="{{ old('ho_ten') }}"
                                               class="form-control @error('ho_ten') is-invalid @enderror" placeholder="Nguyễn Văn A" required>
                                        @error('ho_ten') <span class="invalid-feedback d-block small">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-md-6 mb-3">
                                        <label class="font-weight-bold text-muted small text-uppercase">Khoa / Phòng</label>
                                        <select name="khoa_phong" class="form-control">
                                            <option value="">-- Chọn khoa/phòng --</option>
                                            @foreach ($departments as $department)
                                                <option value="{{ $department->ten_khoa_phong }}" @selected(old('khoa_phong') === $department->ten_khoa_phong)>
                                                    {{ $department->ten_khoa_phong }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12 col-md-6 mb-3">
                                        <label class="font-weight-bold text-muted small text-uppercase">Chức vụ</label>
                                        <input type="text" name="chuc_vu" value="{{ old('chuc_vu') }}" class="form-control" placeholder="Trưởng khoa, Phó khoa...">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-md-6 mb-3">
                                        <label class="font-weight-bold text-muted small text-uppercase">Ngày sinh</label>
                                        <input type="date" name="ngay_sinh" value="{{ old('ngay_sinh') }}" class="form-control">
                                    </div>
                                    <div class="col-12 col-md-6 mb-3">
                                        <label class="font-weight-bold text-muted small text-uppercase">Số điện thoại</label>
                                        <input type="text" name="so_dien_thoai" value="{{ old('so_dien_thoai') }}" class="form-control" placeholder="09xxxxxxxx">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-md-6 mb-3">
                                        <label class="font-weight-bold text-muted small text-uppercase">Đối tượng</label>
                                        <input type="text" name="doi_tuong" value="{{ old('doi_tuong') }}" class="form-control" placeholder="Viên chức, HĐLĐ 68...">
                                    </div>
                                    <div class="col-12 col-md-6 mb-3">
                                        <label class="font-weight-bold text-muted small text-uppercase">Chức danh</label>
                                        <input type="text" name="chuc_danh" value="{{ old('chuc_danh') }}" class="form-control" placeholder="Bác sĩ, Điều dưỡng...">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-md-6 mb-3">
                                        <label class="font-weight-bold text-muted small text-uppercase">Vị trí việc làm</label>
                                        <input type="text" name="vi_tri_viec_lam" value="{{ old('vi_tri_viec_lam') }}" class="form-control" placeholder="BS chuyên khoa...">
                                    </div>
                                    <div class="col-12 col-md-6 mb-3">
                                        <label class="font-weight-bold text-muted small text-uppercase">Ngày vào làm</label>
                                        <input type="date" name="ngay_vao_lam" value="{{ old('ngay_vao_lam') }}" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group mb-0">
                                    <label class="font-weight-bold text-muted small text-uppercase">Ghi chú</label>
                                    <input type="text" name="ghi_chu" value="{{ old('ghi_chu') }}" class="form-control" placeholder="Ghi chú thêm...">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Tài khoản đăng nhập --}}
                    <div class="col-12 col-lg-5 mb-4">
                        <div class="card card-outline card-info shadow-sm h-100">
                            <div class="card-header">
                                <h3 class="card-title font-weight-bold">
                                    <i class="fas fa-key text-info mr-1"></i> Tài khoản đăng nhập
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold text-muted small text-uppercase">Số CCCD (12 số) — Tên đăng nhập <span class="text-danger">*</span></label>
                                    <input type="text" name="cccd" value="{{ old('cccd') }}" maxlength="12" inputmode="numeric" pattern="\d{12}"
                                           class="form-control @error('cccd') is-invalid @enderror" placeholder="Nhập 12 số CCCD" required>
                                    @error('cccd') <span class="invalid-feedback d-block small">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label class="font-weight-bold text-muted small text-uppercase">Mật khẩu khởi tạo</label>
                                    <input type="text" name="password" placeholder="Để trống dùng mặc định: Admin@123"
                                           class="form-control @error('password') is-invalid @enderror">
                                    <small class="form-text text-muted">
                                        Để trống sẽ dùng mật khẩu mặc định <code>Admin@123</code> và bắt buộc đổi mật khẩu ở lần đăng nhập đầu tiên.
                                    </small>
                                    @error('password') <span class="invalid-feedback d-block small">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group mb-4">
                                    <label class="font-weight-bold text-muted small text-uppercase">Phân quyền</label>
                                    <select name="role" class="form-control">
                                        <option value="employee" @selected(old('role', 'employee') === 'employee')>Nhân viên (Xem hồ sơ & thành tích của mình)</option>
                                        <option value="admin" @selected(old('role') === 'admin')>Quản lý / Quản trị viên (Toàn quyền quản lý + Xem hồ sơ của mình)</option>
                                    </select>
                                    @error('role') <span class="invalid-feedback d-block small">{{ $message }}</span> @enderror
                                </div>

                                <div class="d-flex gap-2 pt-3">
                                    <button type="submit" class="btn btn-primary px-4 flex-grow-1">
                                        <i class="fas fa-check mr-1"></i> Tạo người dùng
                                    </button>
                                    <a href="{{ route('admin.employees.index') }}" class="btn btn-outline-secondary">Huỷ</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-adminlte-layout>
