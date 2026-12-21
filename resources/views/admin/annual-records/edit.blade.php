<x-adminlte-layout title="Sửa dữ liệu thi đua — {{ $annualRecord->employee->ho_ten }} ({{ $annualRecord->nam }})">
    <style>
        .emulation-section {
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            background: #ffffff;
            padding: 1.25rem;
            margin-bottom: 1.25rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            transition: border-color 0.2s;
        }
        .emulation-section:hover {
            border-color: #cbd5e1;
        }
        .emulation-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.85rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #f1f5f9;
        }
        .emulation-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0;
        }
        .file-current-box {
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 6px;
            padding: 0.35rem 0.65rem;
            margin-bottom: 0.35rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
        }
    </style>

    <div class="row justify-content-center">
        <div class="col-12 col-xl-9">
            <div class="card card-outline card-primary shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title font-weight-bold mb-0">
                        <i class="fas fa-edit text-primary mr-1"></i> Chỉnh sửa kết quả thi đua
                    </h3>
                    <a href="{{ route('admin.annual-records.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left mr-1"></i> Quay lại danh sách
                    </a>
                </div>

                <div class="card-body">
                    @if (isset($errors) && $errors->any())
                        <div class="alert alert-danger mb-4">
                            <div class="font-weight-bold mb-1"><i class="fas fa-exclamation-triangle mr-1"></i> Có lỗi xảy ra, vui lòng kiểm tra lại:</div>
                            <ul class="mb-0 pl-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.annual-records.update', $annualRecord) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- THÔNG TIN CƠ BẢN --}}
                        <div class="bg-light p-3 rounded mb-4 border">
                            <div class="row">
                                <div class="col-12 col-md-7 mb-3 mb-md-0">
                                    <label class="font-weight-bold text-muted small text-uppercase">
                                        Nhân viên <span class="text-danger">*</span>
                                    </label>
                                    <select name="employee_id" class="form-control @error('employee_id') is-invalid @enderror" required>
                                        @foreach ($employees as $employee)
                                            <option value="{{ $employee->id }}" @selected(old('employee_id', $annualRecord->employee_id) == $employee->id)>
                                                {{ $employee->ho_ten }} ({{ $employee->ma_nhan_vien }}) - {{ $employee->khoa_phong }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('employee_id') <span class="invalid-feedback d-block small">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-12 col-md-5 mb-3 mb-md-0">
                                    <label class="font-weight-bold text-muted small text-uppercase">
                                        Năm đánh giá <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" name="nam" value="{{ old('nam', $annualRecord->nam) }}"
                                           class="form-control @error('nam') is-invalid @enderror" required>
                                    @error('nam') <span class="invalid-feedback d-block small">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        {{-- 1. XẾP LOẠI NĂM --}}
                        <div class="emulation-section">
                            <div class="emulation-header">
                                <h4 class="emulation-title">
                                    <span class="badge badge-primary px-2 py-1">1</span>
                                    <span>Xếp loại năm <span class="text-danger">*</span></span>
                                </h4>
                                <span class="small text-muted">Đánh giá phân loại cán bộ, viên chức</span>
                            </div>
                            <div class="row align-items-center">
                                <div class="col-12 col-md-4 mb-3">
                                    <label class="small font-weight-bold text-muted">Kết quả xếp loại:</label>
                                    <select name="xep_loai" class="form-control @error('xep_loai') is-invalid @enderror" required>
                                        @foreach (['khong_hoan_thanh' => 'Không hoàn thành', 'hoan_thanh' => 'Hoàn thành', 'hoan_thanh_tot' => 'Hoàn thành tốt', 'hoan_thanh_xuat_sac' => 'Hoàn thành xuất sắc'] as $value => $label)
                                            <option value="{{ $value }}" @selected(old('xep_loai', $annualRecord->xep_loai?->value) === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('xep_loai') <span class="invalid-feedback d-block small">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-12 col-md-4 mb-3">
                                    <label class="small font-weight-bold text-muted">Số quyết định xếp loại:</label>
                                    <input type="text" name="so_quyet_dinh_xep_loai" value="{{ old('so_quyet_dinh_xep_loai', $annualRecord->so_quyet_dinh_xep_loai) }}"
                                           placeholder="Số QĐ xếp loại (nếu có)..." class="form-control">
                                </div>
                                <div class="col-12 col-md-4 mb-3">
                                    <label class="small font-weight-bold text-muted">Tệp quyết định đính kèm:</label>
                                    @if ($annualRecord->file_xep_loai)
                                        <div class="file-current-box">
                                            <a href="{{ Storage::url($annualRecord->file_xep_loai) }}" target="_blank" class="small font-weight-bold text-primary text-truncate">
                                                <i class="fas fa-file-pdf text-danger mr-1"></i> {{ basename($annualRecord->file_xep_loai) }}
                                            </a>
                                            <div class="custom-control custom-checkbox text-nowrap">
                                                <input type="checkbox" name="xoa_file_xep_loai" value="1" id="xoaFileXl" class="custom-control-input">
                                                <label for="xoaFileXl" class="custom-control-label small text-danger cursor-pointer">Xoá</label>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="custom-file">
                                        <input type="file" name="file_xep_loai" class="custom-file-input" id="fileXepLoai"
                                               accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.zip,.rar"
                                               onchange="this.nextElementSibling.innerText = this.files[0] ? this.files[0].name : 'Chọn file thay thế...'">
                                        <label class="custom-file-label text-truncate" for="fileXepLoai">
                                            {{ $annualRecord->file_xep_loai ? 'Thay thế file...' : 'Chọn file...' }}
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 2. SÁNG KIẾN & QUYẾT ĐỊNH CÔNG NHẬN SÁNG KIẾN --}}
                        <div class="emulation-section">
                            <div class="emulation-header">
                                <h4 class="emulation-title">
                                    <span class="badge badge-info px-2 py-1">2</span>
                                    <span>Sáng kiến / Đề tài NCKH & Quyết định công nhận</span>
                                </h4>
                                <span class="small text-muted">Hội đồng sáng kiến công nhận</span>
                            </div>
                            <div class="row align-items-center">
                                <div class="col-12 col-md-4 mb-3">
                                    <label class="small font-weight-bold text-muted">Số lượng sáng kiến:</label>
                                    <input type="number" name="so_sang_kien" min="0" value="{{ old('so_sang_kien', $annualRecord->so_sang_kien) }}"
                                           class="form-control @error('so_sang_kien') is-invalid @enderror"
                                           placeholder="Số lượng sáng kiến">
                                    <small class="text-muted d-block mt-1">Là điều kiện để xét CSTĐ cơ sở</small>
                                    @error('so_sang_kien') <span class="invalid-feedback d-block small">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-12 col-md-4 mb-3">
                                    <label class="small font-weight-bold text-muted">Số quyết định công nhận sáng kiến:</label>
                                    <input type="text" name="so_quyet_dinh_sang_kien" value="{{ old('so_quyet_dinh_sang_kien', $annualRecord->so_quyet_dinh_sang_kien) }}"
                                           placeholder="Số QĐ công nhận sáng kiến..." class="form-control">
                                </div>
                                <div class="col-12 col-md-4 mb-3">
                                    <label class="small font-weight-bold text-muted">Tệp quyết định sáng kiến:</label>
                                    @if ($annualRecord->file_sang_kien)
                                        <div class="file-current-box">
                                            <a href="{{ Storage::url($annualRecord->file_sang_kien) }}" target="_blank" class="small font-weight-bold text-primary text-truncate">
                                                <i class="fas fa-file-pdf text-danger mr-1"></i> {{ basename($annualRecord->file_sang_kien) }}
                                            </a>
                                            <div class="custom-control custom-checkbox text-nowrap">
                                                <input type="checkbox" name="xoa_file_sang_kien" value="1" id="xoaFileSk" class="custom-control-input">
                                                <label for="xoaFileSk" class="custom-control-label small text-danger cursor-pointer">Xoá</label>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="custom-file">
                                        <input type="file" name="file_sang_kien" class="custom-file-input" id="fileSangKien"
                                               accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.zip,.rar"
                                               onchange="this.nextElementSibling.innerText = this.files[0] ? this.files[0].name : 'Chọn file thay thế...'">
                                        <label class="custom-file-label text-truncate" for="fileSangKien">
                                            {{ $annualRecord->file_sang_kien ? 'Thay thế file...' : 'Chọn file...' }}
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 3. THI ĐUA CƠ SỞ (LĐTT, GIẤY KHEN, CHIẾN SĨ THI ĐUA CƠ SỞ - CÙNG 1 QUYẾT ĐỊNH) --}}
                        @php
                            $currentQdThiDua = $annualRecord->so_quyet_dinh_thi_dua_co_so ?: ($annualRecord->so_quyet_dinh_cstd ?: $annualRecord->so_quyet_dinh_ldtt);
                            $currentFileThiDua = $annualRecord->file_thi_dua_co_so ?: ($annualRecord->file_cstd ?: $annualRecord->file_ldtt);
                        @endphp
                        <div class="emulation-section">
                            <div class="emulation-header">
                                <h4 class="emulation-title">
                                    <span class="badge badge-success px-2 py-1">3</span>
                                    <span>Danh hiệu Thi đua cấp cơ sở & Giấy khen (Cùng 1 quyết định)</span>
                                </h4>
                                <span class="small text-muted font-italic">LĐTT, Giấy khen, CSTĐ dùng chung QĐ này</span>
                            </div>

                            <div class="bg-light p-3 rounded mb-3 border">
                                <div class="row">
                                    <div class="col-12 col-md-4 mb-2 mb-md-0">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" name="lao_dong_tien_tien" value="1" id="ldttCheck" class="custom-control-input"
                                                   @checked(old('lao_dong_tien_tien', $annualRecord->lao_dong_tien_tien))>
                                            <label for="ldttCheck" class="custom-control-label font-weight-bold cursor-pointer">
                                                Lao động tiên tiến
                                            </label>
                                        </div>
                                        <small class="text-muted d-block mt-1">Được tự động tính nếu HT Tốt trở lên</small>
                                    </div>

                                    <div class="col-12 col-md-4 mb-2 mb-md-0">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" name="giay_khen" value="1" id="gkCheck" class="custom-control-input"
                                                   @checked(old('giay_khen', $annualRecord->giay_khen || $annualRecord->giay_khen_khac))>
                                            <label for="gkCheck" class="custom-control-label font-weight-bold cursor-pointer">
                                                Giấy khen đơn vị
                                            </label>
                                        </div>
                                        <small class="text-muted d-block mt-1">Tự động đạt nếu HT Xuất sắc hoặc tích chọn</small>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" name="chien_si_thi_dua" value="1" id="cstdCheck" class="custom-control-input"
                                                   @checked(old('chien_si_thi_dua', $annualRecord->chien_si_thi_dua))>
                                            <label for="cstdCheck" class="custom-control-label font-weight-bold cursor-pointer">
                                                Chiến sĩ thi đua cơ sở
                                            </label>
                                        </div>
                                        <small class="text-muted d-block mt-1">Đạt khi có sáng kiến hoặc HT Xuất sắc</small>
                                    </div>
                                </div>
                            </div>

                            <div class="row align-items-center">
                                <div class="col-12 col-md-6 mb-3 mb-md-0">
                                    <label class="small font-weight-bold text-muted">Số quyết định thi đua cấp cơ sở (Dùng chung cho LĐTT, GK, CSTĐ):</label>
                                    <input type="text" name="so_quyet_dinh_thi_dua_co_so" value="{{ old('so_quyet_dinh_thi_dua_co_so', $currentQdThiDua) }}"
                                           placeholder="Số QĐ khen thưởng thi đua cơ sở..." class="form-control">
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="small font-weight-bold text-muted">Tệp quyết định thi đua cơ sở đính kèm:</label>
                                    @if ($currentFileThiDua)
                                        <div class="file-current-box">
                                            <a href="{{ Storage::url($currentFileThiDua) }}" target="_blank" class="small font-weight-bold text-primary text-truncate">
                                                <i class="fas fa-file-pdf text-danger mr-1"></i> {{ basename($currentFileThiDua) }}
                                            </a>
                                            <div class="custom-control custom-checkbox text-nowrap">
                                                <input type="checkbox" name="xoa_file_thi_dua_co_so" value="1" id="xoaFileTdcs" class="custom-control-input">
                                                <label for="xoaFileTdcs" class="custom-control-label small text-danger cursor-pointer">Xoá</label>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="custom-file">
                                        <input type="file" name="file_thi_dua_co_so" class="custom-file-input" id="fileThiDuaCoSo"
                                               accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.zip,.rar"
                                               onchange="this.nextElementSibling.innerText = this.files[0] ? this.files[0].name : 'Chọn file thay thế...'">
                                        <label class="custom-file-label text-truncate" for="fileThiDuaCoSo">
                                            {{ $currentFileThiDua ? 'Thay thế file...' : 'Chọn file...' }}
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 4. BẰNG KHEN UBND TỈNH / BỘ / NGÀNH --}}
                        <div class="emulation-section">
                            <div class="emulation-header">
                                <h4 class="emulation-title">
                                    <span class="badge badge-warning px-2 py-1">4</span>
                                    <span>Bằng khen UBND tỉnh / thành phố / Bộ / Ngành</span>
                                </h4>
                                <span class="small text-muted">Khen thưởng cấp tỉnh/Bộ</span>
                            </div>
                            <div class="row align-items-center">
                                <div class="col-12 col-md-4 mb-3">
                                    <div class="custom-control custom-checkbox pt-2">
                                        <input type="checkbox" name="bang_khen_bo_nganh_tinh" value="1" id="bkbntCheck" class="custom-control-input"
                                               @checked(old('bang_khen_bo_nganh_tinh', $annualRecord->bang_khen_bo_nganh_tinh))>
                                        <label for="bkbntCheck" class="custom-control-label font-weight-bold cursor-pointer">
                                            Đã nhận Bằng khen UBND
                                        </label>
                                    </div>
                                    <small class="text-muted d-block mt-1">Ghi nhận quyết định tặng thưởng</small>
                                </div>
                                <div class="col-12 col-md-4 mb-3">
                                    <label class="small font-weight-bold text-muted">Số quyết định Bằng khen UBND:</label>
                                    <input type="text" name="so_quyet_dinh_bk_ubnd" value="{{ old('so_quyet_dinh_bk_ubnd', $annualRecord->so_quyet_dinh_bk_ubnd) }}"
                                           placeholder="Số QĐ tặng Bằng khen UBND..." class="form-control">
                                </div>
                                <div class="col-12 col-md-4 mb-3">
                                    <label class="small font-weight-bold text-muted">Tệp quyết định đính kèm:</label>
                                    @if ($annualRecord->file_bk_ubnd)
                                        <div class="file-current-box">
                                            <a href="{{ Storage::url($annualRecord->file_bk_ubnd) }}" target="_blank" class="small font-weight-bold text-primary text-truncate">
                                                <i class="fas fa-file-pdf text-danger mr-1"></i> {{ basename($annualRecord->file_bk_ubnd) }}
                                            </a>
                                            <div class="custom-control custom-checkbox text-nowrap">
                                                <input type="checkbox" name="xoa_file_bk_ubnd" value="1" id="xoaFileBkUbnd" class="custom-control-input">
                                                <label for="xoaFileBkUbnd" class="custom-control-label small text-danger cursor-pointer">Xoá</label>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="custom-file">
                                        <input type="file" name="file_bk_ubnd" class="custom-file-input" id="fileBkUbnd"
                                               accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.zip,.rar"
                                               onchange="this.nextElementSibling.innerText = this.files[0] ? this.files[0].name : 'Chọn file thay thế...'">
                                        <label class="custom-file-label text-truncate" for="fileBkUbnd">
                                            {{ $annualRecord->file_bk_ubnd ? 'Thay thế file...' : 'Chọn file...' }}
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 5. BẰNG KHEN THỦ TƯỚNG CHÍNH PHỦ --}}
                        <div class="emulation-section">
                            <div class="emulation-header">
                                <h4 class="emulation-title">
                                    <span class="badge badge-danger px-2 py-1">5</span>
                                    <span>Bằng khen Thủ tướng Chính phủ</span>
                                </h4>
                                <span class="small text-muted">Khen thưởng cấp Nhà nước</span>
                            </div>
                            <div class="row align-items-center">
                                <div class="col-12 col-md-4 mb-3">
                                    <div class="custom-control custom-checkbox pt-2">
                                        <input type="checkbox" name="bang_khen_chinh_phu" value="1" id="bkcpCheck" class="custom-control-input"
                                               @checked(old('bang_khen_chinh_phu', $annualRecord->bang_khen_chinh_phu))>
                                        <label for="bkcpCheck" class="custom-control-label font-weight-bold cursor-pointer">
                                            Đã nhận Bằng khen Thủ tướng
                                        </label>
                                    </div>
                                    <small class="text-muted d-block mt-1">Ghi nhận quyết định khen thưởng của TTCP</small>
                                </div>
                                <div class="col-12 col-md-4 mb-3">
                                    <label class="small font-weight-bold text-muted">Số quyết định Bằng khen Thủ tướng:</label>
                                    <input type="text" name="so_quyet_dinh_bk_ttcp" value="{{ old('so_quyet_dinh_bk_ttcp', $annualRecord->so_quyet_dinh_bk_ttcp) }}"
                                           placeholder="Số QĐ tặng Bằng khen TTCP..." class="form-control">
                                </div>
                                <div class="col-12 col-md-4 mb-3">
                                    <label class="small font-weight-bold text-muted">Tệp quyết định đính kèm:</label>
                                    @if ($annualRecord->file_bk_ttcp)
                                        <div class="file-current-box">
                                            <a href="{{ Storage::url($annualRecord->file_bk_ttcp) }}" target="_blank" class="small font-weight-bold text-primary text-truncate">
                                                <i class="fas fa-file-pdf text-danger mr-1"></i> {{ basename($annualRecord->file_bk_ttcp) }}
                                            </a>
                                            <div class="custom-control custom-checkbox text-nowrap">
                                                <input type="checkbox" name="xoa_file_bk_ttcp" value="1" id="xoaFileBkTtcp" class="custom-control-input">
                                                <label for="xoaFileBkTtcp" class="custom-control-label small text-danger cursor-pointer">Xoá</label>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="custom-file">
                                        <input type="file" name="file_bk_ttcp" class="custom-file-input" id="fileBkTtcp"
                                               accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.zip,.rar"
                                               onchange="this.nextElementSibling.innerText = this.files[0] ? this.files[0].name : 'Chọn file thay thế...'">
                                        <label class="custom-file-label text-truncate" for="fileBkTtcp">
                                            {{ $annualRecord->file_bk_ttcp ? 'Thay thế file...' : 'Chọn file...' }}
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Ghi chú bổ sung --}}
                        <div class="card bg-light border mb-4">
                            <div class="card-body py-3">
                                <div class="form-group mb-0">
                                    <label class="small font-weight-bold text-muted">Ghi chú bổ sung (nếu có):</label>
                                    <input type="text" name="ghi_chu" value="{{ old('ghi_chu', $annualRecord->ghi_chu) }}" placeholder="Nhập ghi chú thêm..." class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4 font-weight-bold">
                                <i class="fas fa-save mr-1"></i> Lưu thay đổi
                            </button>
                            <a href="{{ route('admin.annual-records.index') }}" class="btn btn-outline-secondary">
                                Huỷ
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-adminlte-layout>
