<x-adminlte-layout title="Sửa thông tin Khoa/phòng">
    <div class="row justify-content-center">
        <div class="col-12 col-md-7 col-lg-6">
            <div class="card card-outline card-primary shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title font-weight-bold mb-0">
                        <i class="fas fa-edit text-primary mr-1"></i> Cập nhật Khoa / Phòng ban
                    </h3>
                    <a href="{{ route('admin.departments.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left mr-1"></i> Quay lại
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.departments.update', $department) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-muted small text-uppercase">Mã khoa/phòng (không bắt buộc)</label>
                            <input type="text" name="ma_khoa_phong" value="{{ old('ma_khoa_phong', $department->ma_khoa_phong) }}"
                                   class="form-control @error('ma_khoa_phong') is-invalid @enderror" placeholder="VD: KHTH">
                            @error('ma_khoa_phong') <span class="invalid-feedback d-block small">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-muted small text-uppercase">Tên khoa/phòng <span class="text-danger">*</span></label>
                            <input type="text" name="ten_khoa_phong" value="{{ old('ten_khoa_phong', $department->ten_khoa_phong) }}"
                                   class="form-control @error('ten_khoa_phong') is-invalid @enderror" placeholder="Phòng Kế hoạch tổng hợp" required>
                            @error('ten_khoa_phong') <span class="invalid-feedback d-block small">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold text-muted small text-uppercase">Mô tả chức năng</label>
                            <input type="text" name="mo_ta" value="{{ old('mo_ta', $department->mo_ta) }}" class="form-control" placeholder="Mô tả chức năng nhiệm vụ...">
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save mr-1"></i> Lưu thay đổi
                            </button>
                            <a href="{{ route('admin.departments.index') }}" class="btn btn-outline-secondary">Huỷ</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-adminlte-layout>
