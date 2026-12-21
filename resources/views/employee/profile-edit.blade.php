<x-adminlte-layout title="Cập nhật thông tin cá nhân">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card card-outline card-primary shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title font-weight-bold mb-0">
                        <i class="fas fa-user-edit text-primary mr-1"></i> Chỉnh sửa hồ sơ cá nhân
                    </h3>
                    <a href="{{ route('employee.profile') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left mr-1"></i> Quay lại
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('employee.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-muted small text-uppercase">Họ và tên <span class="text-danger">*</span></label>
                            <input type="text" name="ho_ten" value="{{ old('ho_ten', $employee->ho_ten) }}"
                                   class="form-control @error('ho_ten') is-invalid @enderror" required>
                            @error('ho_ten') <span class="invalid-feedback d-block small">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-muted small text-uppercase">Khoa / Phòng</label>
                            <input type="text" name="khoa_phong" value="{{ old('khoa_phong', $employee->khoa_phong) }}" class="form-control">
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-muted small text-uppercase">Chức vụ</label>
                            <input type="text" name="chuc_vu" value="{{ old('chuc_vu', $employee->chuc_vu) }}" class="form-control">
                        </div>

                        <div class="alert alert-light border small text-muted mb-4">
                            <i class="fas fa-info-circle mr-1 text-info"></i>
                            Mã nhân viên, số CCCD và ngày vào làm do Quản trị viên quản lý.
                            Nếu muốn đổi mật khẩu, vui lòng vào <a href="{{ route('profile.edit') }}" class="font-weight-bold">Hồ sơ tài khoản</a>.
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save mr-1"></i> Lưu thay đổi
                            </button>
                            <a href="{{ route('employee.profile') }}" class="btn btn-outline-secondary">Huỷ</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-adminlte-layout>
