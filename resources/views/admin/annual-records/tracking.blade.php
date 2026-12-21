<x-adminlte-layout title="Theo dõi đề xuất khen thưởng">
    {{-- Hướng dẫn quy tắc thi đua --}}
    <div class="card card-outline card-info mb-3">
        <div class="card-header py-2 d-flex justify-content-between align-items-center cursor-pointer" data-toggle="collapse" data-target="#collapseGuide">
            <h3 class="card-title text-info font-weight-bold small mb-0">
                <i class="fas fa-info-circle mr-1"></i> Quy tắc xét duyệt Bằng khen UBND & Bằng khen Chính phủ
            </h3>
            <div class="card-tools">
                <button type="button" class="btn btn-tool text-info"><i class="fas fa-chevron-down"></i></button>
            </div>
        </div>
        <div class="collapse show" id="collapseGuide">
            <div class="card-body py-2 px-3 small text-muted">
                <ul class="mb-0 pl-3">
                    <li class="mb-1">
                        <strong>Bằng khen UBND thành phố:</strong> Xét 2 năm liên tiếp (năm {{ $namTruoc }} và năm {{ $namNay }}), cần cả 2 năm đều đạt CSTĐ hoặc xếp loại Hoàn thành xuất sắc nhiệm vụ.
                    </li>
                    <li>
                        <strong>Bằng khen Thủ tướng Chính phủ:</strong> Sau năm nhận Bằng khen UBND, trong 5 năm tiếp theo tính đến hiện tại ({{ $namNay }}), chỉ cần tích luỹ đủ <strong>3 năm đạt Chiến sĩ thi đua</strong> thì được đề xuất (kể cả năm {{ $namNay }} chưa có kết quả xếp loại).
                    </li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Bộ lọc dùng chung --}}
    <div class="card card-outline card-primary mb-3">
        <div class="card-body py-3">
            <form method="GET" class="row align-items-center">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <div class="col-12 col-md-3 mb-2 mb-md-0">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white border-right-0 text-muted"><i class="fas fa-search"></i></span>
                        </div>
                        <input type="text" name="q" value="{{ $tuKhoa }}" placeholder="Tìm tên hoặc CCCD/mã..."
                               class="form-control border-left-0">
                    </div>
                </div>
                <div class="col-6 col-md-2 mb-2 mb-md-0">
                    <select name="nam" class="form-control">
                        @foreach ($cacNam as $n)
                            <option value="{{ $n }}" @selected($namNay == $n)>Năm xét: {{ $n }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-4 mb-2 mb-md-0">
                    <select name="khoa_phong" class="form-control">
                        <option value="">-- Tất cả khoa/phòng --</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->ten_khoa_phong }}" @selected($khoaPhong === $department->ten_khoa_phong)>
                                {{ $department->ten_khoa_phong }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="fas fa-filter mr-1"></i> Lọc
                    </button>
                    @if ($tuKhoa || $khoaPhong || (request('nam') && request('nam') != now()->year))
                        <a href="{{ route('admin.annual-records.tracking', ['tab' => $tab]) }}" class="btn btn-outline-secondary" title="Xoá lọc">
                            <i class="fas fa-undo"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- 2 nút tab chuyển đổi (Segmented Tabs) --}}
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('admin.annual-records.tracking', ['tab' => 'sap', 'nam' => $namNay, 'q' => $tuKhoa, 'khoa_phong' => $khoaPhong]) }}"
           class="btn {{ $tab === 'sap' ? 'btn-danger shadow-sm font-weight-bold' : 'btn-outline-danger' }} mr-2 py-2 px-3">
            <i class="fas fa-hourglass-half mr-1"></i> Sắp đủ điều kiện
            <span class="badge {{ $tab === 'sap' ? 'badge-light text-danger' : 'badge-danger' }} ml-1 font-weight-bold">
                {{ $sapDatDanhHieu->count() + $danhSachTTCP->count() }}
            </span>
        </a>
        <a href="{{ route('admin.annual-records.tracking', ['tab' => 'du', 'nam' => $namNay, 'q' => $tuKhoa, 'khoa_phong' => $khoaPhong]) }}"
           class="btn {{ $tab === 'du' ? 'btn-success shadow-sm font-weight-bold' : 'btn-outline-success' }} py-2 px-3">
            <i class="fas fa-check-circle mr-1"></i> Đã đủ điều kiện đề xuất
            <span class="badge {{ $tab === 'du' ? 'badge-light text-success' : 'badge-success' }} ml-1 font-weight-bold">
                {{ $daDuDieuKien->count() + $daDuDieuKienTTCP->count() }}
            </span>
        </a>
    </div>

    <div class="table-scroll-hint px-2 pt-1 mb-2">
        <i class="fas fa-arrows-alt-h mr-1"></i> Vuốt ngang bảng để xem đầy đủ cột thông tin
    </div>

    @if ($tab === 'sap')
        {{-- Bằng khen Chính phủ: Hiển thị cả Đủ điều kiện đề xuất năm nay và Sắp đủ điều kiện --}}
        <div class="card card-warning card-outline mb-4">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                <h3 class="card-title font-weight-bold mb-1 mb-md-0">
                    <i class="fas fa-medal text-warning mr-1"></i>
                    Theo dõi đề xuất Bằng khen Chính phủ năm {{ $namNay }}
                    @if ($daDuDieuKienTTCP->isNotEmpty())
                        <span class="badge badge-success ml-2" title="Đã đủ điều kiện đề xuất">{{ $daDuDieuKienTTCP->count() }} đủ ĐK</span>
                    @endif
                    @if ($sapDatTTCP->isNotEmpty())
                        <span class="badge badge-warning ml-1" title="Sắp đủ điều kiện">{{ $sapDatTTCP->count() }} sắp đủ ĐK</span>
                    @endif
                </h3>
                <div class="card-tools text-muted small">
                    Tự động tính từ năm nhận BK UBND đến năm {{ $namNay }}
                </div>
            </div>
            <div class="card-body p-0 table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nhân viên</th>
                            <th>Khoa/phòng</th>
                            <th class="text-center">Năm nhận BK UBND</th>
                            <th class="text-center">Các năm đạt CSTĐ (tính đến nay)</th>
                            <th>Tiến độ & Kết quả đề xuất</th>
                            <th class="text-center" style="width: 100px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($danhSachTTCP as $item)
                            @if ($item->ttcp_status['du_dieu_kien'])
                                <tr class="table-success">
                                    <td>
                                        <div class="font-weight-bold text-dark">{{ $item->employee->ho_ten }}</div>
                                        <div class="small text-muted font-weight-normal">{{ $item->employee->ma_nhan_vien }}</div>
                                    </td>
                                    <td>{{ $item->employee->khoa_phong }}</td>
                                    <td class="text-center">
                                        <span class="badge badge-info">{{ $item->ttcp_status['bk_ubnd_nam'] }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="font-weight-bold text-success">{{ implode(', ', $item->ttcp_status['cac_nam_cstd']) }}</span>
                                        <span class="badge badge-success ml-1">{{ $item->ttcp_status['so_nam_cstd'] }}/3 năm</span>
                                    </td>
                                    <td>
                                        <span class="badge badge-success px-2 py-1">
                                            <i class="fas fa-check-circle mr-1"></i> Đủ điều kiện đề xuất năm {{ $namNay }}
                                        </span>
                                        <div class="small text-muted mt-1">
                                            Đã có <strong>{{ $item->ttcp_status['so_nam_cstd'] }}/3 năm CSTĐ</strong> (năm {{ implode(', ', $item->ttcp_status['cac_nam_cstd']) }}) sau năm nhận BK UBND ({{ $item->ttcp_status['bk_ubnd_nam'] }}).
                                            Năm {{ $namNay }} đủ điều kiện đề xuất tặng Bằng khen Chính phủ.
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        @if ($item->record)
                                            <a href="{{ route('admin.annual-records.edit', $item->record) }}" class="btn btn-outline-secondary btn-sm" title="Xem dữ liệu">
                                                <i class="fas fa-eye mr-1"></i> Xem
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @else
                                <tr class="table-warning">
                                    <td>
                                        <div class="font-weight-bold text-dark">{{ $item->employee->ho_ten }}</div>
                                        <div class="small text-muted font-weight-normal">{{ $item->employee->ma_nhan_vien }}</div>
                                    </td>
                                    <td>{{ $item->employee->khoa_phong }}</td>
                                    <td class="text-center">
                                        <span class="badge badge-info">{{ $item->ttcp_status['bk_ubnd_nam'] }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="font-weight-bold text-primary">{{ implode(', ', $item->ttcp_status['cac_nam_cstd']) }}</span>
                                        <span class="badge badge-warning ml-1">
                                            {{ $item->ttcp_status['so_nam_cstd'] }}/3 năm
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-warning px-2 py-1">
                                            <i class="fas fa-clock mr-1"></i> Sắp đủ điều kiện
                                        </span>
                                        <div class="small text-muted mt-1">
                                            Đã có <strong>{{ $item->ttcp_status['so_nam_cstd'] }}/3 năm CSTĐ</strong> tính đến hiện tại (năm {{ implode(', ', $item->ttcp_status['cac_nam_cstd']) }}).
                                            Chỉ cần đạt thêm <strong>1 năm Chiến sĩ thi đua</strong> nữa để đủ điều kiện đề xuất Bằng khen Chính phủ.
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        @if ($item->record)
                                            <a href="{{ route('admin.annual-records.edit', $item->record) }}" class="btn btn-outline-secondary btn-sm" title="Xem dữ liệu">
                                                <i class="fas fa-eye mr-1"></i> Xem
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Chưa có trường hợp nào.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Sắp đủ điều kiện Bằng khen UBND --}}
        <div class="card card-danger card-outline">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                <h3 class="card-title font-weight-bold mb-1 mb-md-0">
                    <i class="fas fa-award text-danger mr-1"></i>
                    Sắp đủ điều kiện Bằng khen UBND — cần năm {{ $namNay }} đạt Chiến sĩ thi đua
                    <span class="badge badge-danger ml-2">{{ $sapDatDanhHieu->count() }}</span>
                </h3>
            </div>
            <div class="card-body p-0 table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nhân viên</th>
                            <th>Khoa/phòng</th>
                            <th>Xếp loại {{ $namTruoc }}</th>
                            <th class="text-center">Số sáng kiến {{ $namTruoc }}</th>
                            <th>Ghi chú điều kiện</th>
                            <th class="text-center" style="width: 100px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sapDatDanhHieu as $record)
                            <tr class="table-danger">
                                <td>
                                    <div class="font-weight-bold text-dark">{{ $record->employee->ho_ten }}</div>
                                    <div class="small text-muted font-weight-normal">{{ $record->employee->ma_nhan_vien }}</div>
                                </td>
                                <td>{{ $record->employee->khoa_phong }}</td>
                                <td>{{ $record->xep_loai?->label() }}</td>
                                <td class="text-center font-weight-bold">{{ $record->so_sang_kien }}</td>
                                <td class="small text-muted">
                                    Năm {{ $namNay }} cần đạt Chiến sĩ thi đua (có sáng kiến hoặc xếp loại xuất sắc)
                                    để đủ điều kiện đề xuất Bằng khen UBND năm {{ $namNay }}.
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.annual-records.edit', $record) }}" class="btn btn-outline-secondary btn-sm" title="Xem bản ghi">
                                        <i class="fas fa-eye mr-1"></i> Xem
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Không có trường hợp nào phù hợp.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        {{-- Đã đủ điều kiện Bằng khen Chính phủ --}}
        <div class="card card-success card-outline mb-4">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                <h3 class="card-title font-weight-bold mb-1 mb-md-0">
                    <i class="fas fa-medal text-success mr-1"></i>
                    Đã đủ điều kiện đề xuất Bằng khen Chính phủ
                    <span class="badge badge-success ml-2">{{ $daDuDieuKienTTCP->count() }}</span>
                </h3>
                <div class="card-tools text-muted small">
                    Đã tích luỹ từ 3 năm CSTĐ tính đến hiện tại sau khi nhận Bằng khen UBND thành phố
                </div>
            </div>
            <div class="card-body p-0 table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nhân viên</th>
                            <th>Khoa/phòng</th>
                            <th class="text-center">Năm nhận BK UBND</th>
                            <th class="text-center">Các năm đạt CSTĐ</th>
                            <th class="text-center">Kết quả đề xuất</th>
                            <th class="text-center" style="width: 100px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daDuDieuKienTTCP as $item)
                            <tr class="table-success">
                                <td>
                                    <div class="font-weight-bold text-dark">{{ $item->employee->ho_ten }}</div>
                                    <div class="small text-muted font-weight-normal">{{ $item->employee->ma_nhan_vien }}</div>
                                </td>
                                <td>{{ $item->employee->khoa_phong }}</td>
                                <td class="text-center">
                                    <span class="badge badge-info">{{ $item->ttcp_status['bk_ubnd_nam'] }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="font-weight-bold text-success">{{ implode(', ', $item->ttcp_status['cac_nam_cstd']) }}</span>
                                    <span class="badge badge-success ml-1">{{ $item->ttcp_status['so_nam_cstd'] }}/3 năm</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-success px-2 py-1">
                                        <i class="fas fa-check-circle mr-1"></i> Đề xuất Bằng khen Chính phủ
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if ($item->record)
                                        <a href="{{ route('admin.annual-records.edit', $item->record) }}" class="btn btn-outline-secondary btn-sm" title="Xem dữ liệu">
                                            <i class="fas fa-eye mr-1"></i> Xem
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Chưa có trường hợp nào đủ điều kiện đề xuất Bằng khen Chính phủ.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Đã đủ điều kiện Bằng khen UBND --}}
        <div class="card card-success card-outline">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                <h3 class="card-title font-weight-bold mb-1 mb-md-0">
                    <i class="fas fa-award text-success mr-1"></i>
                    Đã đủ điều kiện đề xuất Bằng khen UBND năm {{ $namNay }}
                    <span class="badge badge-success ml-2">{{ $daDuDieuKien->count() }}</span>
                </h3>
            </div>
            <div class="card-body p-0 table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nhân viên</th>
                            <th>Khoa/phòng</th>
                            <th>Xếp loại {{ $namNay }}</th>
                            <th class="text-center">Năm trước ({{ $namTruoc }})</th>
                            <th class="text-center">CSTĐ {{ $namTruoc }}</th>
                            <th class="text-center">Năm nay ({{ $namNay }})</th>
                            <th class="text-center">CSTĐ {{ $namNay }}</th>
                            <th class="text-center">Kết quả</th>
                            <th class="text-center" style="width: 100px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daDuDieuKien as $record)
                            @php $banGhiNamTruoc = $record->employee->annualRecords->firstWhere('nam', $namTruoc); @endphp
                            <tr class="table-success">
                                <td>
                                    <div class="font-weight-bold text-dark">{{ $record->employee->ho_ten }}</div>
                                    <div class="small text-muted font-weight-normal">{{ $record->employee->ma_nhan_vien }}</div>
                                </td>
                                <td>{{ $record->employee->khoa_phong }}</td>
                                <td>{{ $record->xep_loai?->label() }}</td>
                                <td class="text-center">{{ $namTruoc }}</td>
                                <td class="text-center">{!! $banGhiNamTruoc?->chien_si_thi_dua ? '<i class="fas fa-check-circle text-success"></i>' : '<span class="text-muted">—</span>' !!}</td>
                                <td class="text-center">{{ $namNay }}</td>
                                <td class="text-center">{!! $record->chien_si_thi_dua ? '<i class="fas fa-check-circle text-success"></i>' : '<span class="text-muted">—</span>' !!}</td>
                                <td class="text-center"><span class="badge badge-success">Bằng khen UBND</span></td>
                                <td class="text-center">
                                    <a href="{{ route('admin.annual-records.edit', $record) }}" class="btn btn-outline-secondary btn-sm" title="Xem chi tiết">
                                        <i class="fas fa-eye mr-1"></i> Xem
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">Không có trường hợp nào phù hợp.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</x-adminlte-layout>
