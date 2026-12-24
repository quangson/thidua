<x-adminlte-layout title="Quản lý Thi đua – Khen thưởng">
    {{-- Header Action Buttons --}}
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <a href="{{ route('admin.annual-records.tracking') }}" class="btn btn-outline-primary mb-2">
            <i class="fas fa-medal text-warning mr-1"></i> Theo dõi đề xuất khen thưởng
        </a>
        <div class="d-flex flex-wrap gap-2">
            @if ($cacNam->isNotEmpty())
                <button type="button" class="btn btn-outline-danger mb-2" data-toggle="modal" data-target="#deleteByYearModal">
                    <i class="fas fa-trash-alt mr-1"></i> Xoá theo năm
                </button>
            @endif
            <button type="button" class="btn btn-outline-secondary mb-2" data-toggle="collapse" data-target="#importExcelCard" aria-expanded="false">
                <i class="fas fa-file-excel text-success mr-1"></i> Import Excel
            </button>
            <a href="{{ route('admin.annual-records.create') }}" class="btn btn-primary mb-2">
                <i class="fas fa-plus mr-1"></i> Nhập năm mới
            </a>
        </div>
    </div>

    {{-- Import Excel Collapsible Card --}}
    <div class="collapse mb-4" id="importExcelCard">
        <div class="card card-outline card-success shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-file-excel text-success mr-1"></i> Import file theo dõi thi đua (nhiều năm)
                </h3>
                <div class="d-flex gap-2">
                    <a href="{{ asset('templates/MAU_FILE_THEO_DOI_THI_DUA_CHUAN.xlsx') }}" download class="btn btn-sm btn-success font-weight-bold">
                        <i class="fas fa-file-download mr-1"></i> Tải file mẫu Excel chuẩn
                    </a>
                </div>
            </div>
            <div class="card-body">
                <p class="text-muted small mb-3">
                    File mẫu chuẩn gồm: thông tin định danh (<code>STT</code>, <code>HỌ VÀ TÊN</code>, <code>CCCD</code>), sau đó là khối thi đua năm gồm 12 cột:
                    <code>ĐGXL</code>, <code>Số QĐ XL</code>, <code>Số lượng SK</code>, <code>Số QĐ SK</code>, <code>LĐTT</code>, <code>GK</code>, <code>CSTĐ</code>, <code>Số QĐ Thi đua cơ sở</code> (dùng chung LĐTT, GK, CSTĐ), <code>BK UBND</code>, <code>Số QĐ BK UBND</code>, <code>BK TTCP</code>, <code>Số QĐ BK TTCP</code>.
                    <br><span class="text-info"><i class="fas fa-info-circle mr-1"></i> Hệ thống vẫn hỗ trợ tương thích đầy đủ file 6 cột mẫu cũ hoặc file có nhiều năm. Nhân viên chưa có trong hệ thống sẽ tự động được tạo kèm tài khoản (mật khẩu mặc định <code>Admin@123</code>).</span>
                </p>
                <form action="{{ route('admin.annual-records.import') }}" method="POST" enctype="multipart/form-data" class="d-flex flex-wrap gap-2 align-items-center">
                    @csrf
                    <div class="custom-file flex-grow-1" style="max-width: 400px;">
                        <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="custom-file-input" id="importThiDua">
                        <label class="custom-file-label text-truncate" for="importThiDua">Chọn file Excel (.xlsx, .xls)...</label>
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-upload mr-1"></i> Bắt đầu nạp file
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Filter Bar & Table --}}
    {{-- Filter Bar & Table --}}
    <div class="card card-outline card-primary">
        <div class="card-body border-bottom bg-light py-3">
            <form method="GET" class="row align-items-center">
                <div class="col-12 col-md-3 mb-2">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white text-muted border-right-0"><i class="fas fa-search"></i></span>
                        </div>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Tìm tên hoặc CCCD..."
                               class="form-control border-left-0">
                    </div>
                </div>
                <div class="col-6 col-md-2 mb-2">
                    <select name="nam" class="form-control">
                        <option value="">-- Tất cả năm --</option>
                        @foreach ($cacNam as $namTuyChon)
                            <option value="{{ $namTuyChon }}" @selected(request('nam') == $namTuyChon)>Năm {{ $namTuyChon }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3 mb-2">
                    <select name="khoa_phong" class="form-control">
                        <option value="">-- Tất cả khoa/phòng --</option>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->ten_khoa_phong }}" @selected(request('khoa_phong') === $dept->ten_khoa_phong)>
                                {{ $dept->ten_khoa_phong }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2 mb-2">
                    <div class="custom-control custom-checkbox pt-1">
                        <input type="checkbox" name="an_chua_dat" value="1" id="anChuaDat" class="custom-control-input"
                               @checked(request()->boolean('an_chua_dat'))>
                        <label for="anChuaDat" class="custom-control-label small font-weight-normal cursor-pointer">
                            Ẩn chưa đạt danh hiệu
                        </label>
                    </div>
                </div>
                <div class="col-6 col-md-2 mb-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="fas fa-filter mr-1"></i> Lọc
                    </button>
                    @if (request('q') || request('nam') || request('khoa_phong') || request('an_chua_dat'))
                        <a href="{{ route('admin.annual-records.index') }}" class="btn btn-outline-secondary" title="Xoá lọc">
                            <i class="fas fa-undo"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="table-scroll-hint px-3 pt-2">
            <i class="fas fa-arrows-alt-h mr-1"></i> Vuốt ngang để xem đủ thông tin danh hiệu
        </div>

        <div class="card-body p-0 table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nhân viên</th>
                        <th class="text-center">Năm</th>
                        <th>Xếp loại</th>
                        <th class="text-center">Sáng kiến</th>
                        <th class="text-center">LĐTT</th>
                        <th class="text-center">Giấy khen</th>
                        <th class="text-center">CSTĐ</th>
                        <th class="text-center">BK UBND</th>
                        <th class="text-center">BK Bộ/Tỉnh</th>
                        <th class="text-center">BK Chính phủ</th>
                        <th>Quyết định / Ghi chú</th>
                        <th class="text-center" style="width: 100px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($records as $record)
                        @php
                            $coDeXuat = $record->de_xuat_bang_khen || $record->de_xuat_bkttcp;
                        @endphp
                        <tr class="{{ $coDeXuat ? 'table-warning' : '' }}">
                            <td>
                                <div class="font-weight-bold text-dark">{{ $record->employee->ho_ten }}</div>
                                <div class="small text-muted font-weight-normal">
                                    <span>{{ $record->employee->ma_nhan_vien }}</span>
                                    @if ($record->employee->khoa_phong)
                                        • <span class="text-primary font-weight-500">{{ $record->employee->khoa_phong }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-center font-weight-bold">
                                <span class="badge badge-light border">{{ $record->nam }}</span>
                            </td>
                            <td>
                                @if ($record->xep_loai)
                                    @php
                                        $xlTooltip = 'Xếp loại: ' . $record->xep_loai->label();
                                        if ($record->so_quyet_dinh_xep_loai) {
                                            $xlTooltip .= ' (Số QĐ: ' . $record->so_quyet_dinh_xep_loai . ')';
                                        }
                                    @endphp
                                    <span class="badge {{ $record->xep_loai->value === 'hoan_thanh_xuat_sac' ? 'badge-success' : 'badge-primary' }}"
                                          data-toggle="tooltip" data-placement="top" title="{{ $xlTooltip }}" style="cursor: pointer;">
                                        {{ $record->xep_loai->label() }}
                                    </span>
                                    @if ($record->file_xep_loai)
                                        <a href="{{ Storage::url($record->file_xep_loai) }}" target="_blank" class="badge badge-light border text-primary ml-1" title="Tải tệp QĐ xếp loại">
                                            <i class="fas fa-paperclip"></i>
                                        </a>
                                    @endif
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if ($record->so_sang_kien > 0)
                                    @php
                                        $skTooltip = 'Sáng kiến: ' . $record->so_sang_kien . ' đề tài';
                                        if ($record->so_quyet_dinh_sang_kien) {
                                            $skTooltip .= ' (Số QĐ: ' . $record->so_quyet_dinh_sang_kien . ')';
                                        }
                                    @endphp
                                    <span class="badge badge-info" data-toggle="tooltip" data-placement="top" title="{{ $skTooltip }}" style="cursor: pointer;">
                                        {{ $record->so_sang_kien }}
                                    </span>
                                    @if ($record->file_sang_kien)
                                        <a href="{{ Storage::url($record->file_sang_kien) }}" target="_blank" class="badge badge-light border text-info ml-1" title="Tải tệp QĐ sáng kiến">
                                            <i class="fas fa-paperclip"></i>
                                        </a>
                                    @endif
                                @else
                                    <span class="text-muted">0</span>
                                @endif
                            </td>
                            @php
                                $qdThiDua = $record->so_quyet_dinh_thi_dua_co_so ?: ($record->so_quyet_dinh_cstd ?: $record->so_quyet_dinh_ldtt);
                                $fileThiDua = $record->file_thi_dua_co_so ?: ($record->file_cstd ?: $record->file_ldtt);
                                $ldttTooltip = 'Danh hiệu Lao động tiên tiến' . ($qdThiDua ? ' (Số QĐ: ' . $qdThiDua . ')' : '');
                                $gkTooltip = 'Giấy khen đơn vị' . ($qdThiDua ? ' (Số QĐ: ' . $qdThiDua . ')' : '');
                                $cstdTooltip = 'Chiến sĩ thi đua cơ sở' . ($qdThiDua ? ' (Số QĐ: ' . $qdThiDua . ')' : '');
                            @endphp
                            <td class="text-center">
                                @if ($record->lao_dong_tien_tien)
                                    <span data-toggle="tooltip" data-placement="top" title="{{ $ldttTooltip }}" style="cursor: pointer;">
                                        <i class="fas fa-check-circle text-success"></i>
                                    </span>
                                    @if ($fileThiDua && !$record->chien_si_thi_dua)
                                        <a href="{{ Storage::url($fileThiDua) }}" target="_blank" class="badge badge-light border text-success ml-1" title="Tải tệp QĐ thi đua cơ sở">
                                            <i class="fas fa-paperclip"></i>
                                        </a>
                                    @endif
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if ($record->giay_khen)
                                    <span data-toggle="tooltip" data-placement="top" title="{{ $gkTooltip }}" style="cursor: pointer;">
                                        <i class="fas fa-check-circle text-success"></i>
                                    </span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if ($record->chien_si_thi_dua)
                                    <span data-toggle="tooltip" data-placement="top" title="{{ $cstdTooltip }}" style="cursor: pointer;">
                                        <i class="fas fa-check-circle text-success"></i>
                                    </span>
                                    @if ($fileThiDua)
                                        <a href="{{ Storage::url($fileThiDua) }}" target="_blank" class="badge badge-light border text-warning ml-1" title="Tải tệp QĐ thi đua cơ sở">
                                            <i class="fas fa-paperclip"></i>
                                        </a>
                                    @endif
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if ($record->de_xuat_bang_khen)
                                    <span class="badge badge-danger px-2 py-1" data-toggle="tooltip" data-placement="top" title="Đủ điều kiện đề xuất Bằng khen UBND tỉnh / Bộ / Ngành">
                                        <i class="fas fa-star mr-1"></i> ĐỀ XUẤT
                                    </span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @php
                                    $bkUbndTooltip = 'Bằng khen UBND tỉnh / Bộ / Ngành' . ($record->so_quyet_dinh_bk_ubnd ? ' (Số QĐ: ' . $record->so_quyet_dinh_bk_ubnd . ')' : '');
                                @endphp
                                @if ($record->bang_khen_bo_nganh_tinh)
                                    <span data-toggle="tooltip" data-placement="top" title="{{ $bkUbndTooltip }}" style="cursor: pointer;">
                                        <i class="fas fa-award text-primary fa-lg"></i>
                                    </span>
                                    @if ($record->file_bk_ubnd)
                                        <a href="{{ Storage::url($record->file_bk_ubnd) }}" target="_blank" class="badge badge-light border text-info ml-1" title="Tải tệp QĐ Bằng khen UBND">
                                            <i class="fas fa-paperclip"></i>
                                        </a>
                                    @endif
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @php
                                    $bkTtcpTooltip = 'Bằng khen Thủ tướng Chính phủ' . ($record->so_quyet_dinh_bk_ttcp ? ' (Số QĐ: ' . $record->so_quyet_dinh_bk_ttcp . ')' : '');
                                @endphp
                                @if ($record->bang_khen_chinh_phu)
                                    <span data-toggle="tooltip" data-placement="top" title="{{ $bkTtcpTooltip }}" style="cursor: pointer;">
                                        <i class="fas fa-medal text-warning fa-lg"></i>
                                    </span>
                                    @if ($record->file_bk_ttcp)
                                        <a href="{{ Storage::url($record->file_bk_ttcp) }}" target="_blank" class="badge badge-light border text-danger ml-1" title="Tải tệp QĐ Bằng khen TTCP">
                                            <i class="fas fa-paperclip"></i>
                                        </a>
                                    @endif
                                @elseif ($record->de_xuat_bkttcp)
                                    <span class="badge badge-danger px-2 py-1" data-toggle="tooltip" data-placement="top" title="Đủ điều kiện đề xuất Bằng khen Thủ tướng Chính phủ">
                                        <i class="fas fa-star mr-1"></i> ĐỀ XUẤT
                                    </span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="small" style="max-width: 220px;">
                                @if ($record->so_quyet_dinh)
                                    <div class="font-weight-bold text-dark mb-1">
                                        <i class="fas fa-stamp text-primary mr-1"></i> Số: {{ $record->so_quyet_dinh }}
                                    </div>
                                @endif
                                @if ($record->file_dinh_kem)
                                    <div class="mb-1">
                                        <a href="{{ Storage::url($record->file_dinh_kem) }}" target="_blank" class="badge badge-info px-2 py-1" title="Xem tệp đính kèm">
                                            <i class="fas fa-paperclip mr-1"></i> Tệp đính kèm
                                        </a>
                                    </div>
                                @endif
                                @if ($record->ghi_chu)
                                    <div class="text-muted text-truncate" title="{{ $record->ghi_chu }}">{{ $record->ghi_chu }}</div>
                                @endif
                                @if (! $record->so_quyet_dinh && ! $record->file_dinh_kem && ! $record->ghi_chu)
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.annual-records.edit', $record) }}" class="btn btn-outline-secondary" title="Sửa bản ghi">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <form action="{{ route('admin.annual-records.destroy', $record) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Bạn có chắc chắn muốn xoá bản ghi năm {{ $record->nam }} của {{ $record->employee->ho_ten }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" title="Xoá bản ghi">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    @if ($records->isEmpty())
                        <tr>
                            <td colspan="12" class="text-center text-muted py-5">
                                <i class="fas fa-folder-open fa-3x mb-2 text-muted" style="opacity: 0.5;"></i>
                                <div>Không tìm thấy dữ liệu thi đua phù hợp với bộ lọc.</div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white d-flex justify-content-between align-items-center">
            <div class="small text-muted">
                Hiển thị {{ $records->firstItem() ?? 0 }} - {{ $records->lastItem() ?? 0 }} trong tổng số {{ $records->total() }} hồ sơ
            </div>
            <div>
                {{ $records->links() }}
            </div>
        </div>
    </div>

    {{-- Modal Xoá dữ liệu theo năm --}}
    @if ($cacNam->isNotEmpty())
        <div class="modal fade" id="deleteByYearModal" tabindex="-1" role="dialog" aria-labelledby="deleteByYearModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title font-weight-bold" id="deleteByYearModalLabel">
                            <i class="fas fa-exclamation-triangle mr-1"></i> Xoá toàn bộ dữ liệu theo năm
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Đóng">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{ route('admin.annual-records.destroy-by-year') }}" method="POST"
                          onsubmit="var y = this.querySelector('select[name=nam]').value; return y && confirm('Bạn có CHẮC CHẮN muốn xoá toàn bộ dữ liệu thi đua và tệp đính kèm của năm ' + y + ' cho tất cả nhân viên? Thao tác này không thể hoàn tác!');">
                        @csrf
                        @method('DELETE')
                        <div class="modal-body">
                            <div class="alert alert-warning small mb-3">
                                <i class="fas fa-info-circle mr-1"></i>
                                Thao tác này sẽ <strong>xoá toàn bộ bản ghi thi đua và tệp quyết định đính kèm</strong> của tất cả nhân viên thuộc năm được chọn (không ảnh hưởng đến danh sách nhân viên và các năm khác).
                            </div>
                            <div class="form-group mb-0">
                                <label for="deleteYearSelect" class="font-weight-bold">Chọn năm cần xoá:</label>
                                <select name="nam" id="deleteYearSelect" class="form-control" required>
                                    <option value="">-- Chọn năm --</option>
                                    @foreach ($cacNam as $namTuyChon)
                                        <option value="{{ $namTuyChon }}" @selected(request('nam') == $namTuyChon)>
                                            Năm {{ $namTuyChon }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Huỷ</button>
                            <button type="submit" class="btn btn-danger font-weight-bold">
                                <i class="fas fa-trash-alt mr-1"></i> Xác nhận xoá cả năm
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <script>
        document.getElementById('importThiDua')?.addEventListener('change', function (e) {
            var label = e.target.nextElementSibling;
            if (label) label.textContent = e.target.files[0]?.name || 'Chọn file...';
        });
    </script>
</x-adminlte-layout>
