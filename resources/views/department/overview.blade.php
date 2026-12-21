<x-adminlte-layout title="Xem toàn khoa — {{ $selectedKhoa ?: 'Tổng quan' }}">
    <style>
        .dept-hero {
            background: linear-gradient(135deg, #0f766e 0%, #115e59 100%);
            border-radius: var(--radius-lg);
            padding: 1.5rem 1.75rem;
            color: #ffffff;
            margin-bottom: 1.5rem;
            box-shadow: 0 10px 20px rgba(15, 118, 110, 0.2);
        }
        .stat-card-mini {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            box-shadow: var(--shadow-card);
            height: 100%;
        }
        .stat-icon-mini {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #ffffff;
            flex-shrink: 0;
        }
        @media print {
            .main-sidebar, .main-header, .main-footer, .btn, .card-outline .card-body form, .nav-tabs {
                display: none !important;
            }
            .content-wrapper {
                margin-left: 0 !important;
                padding: 0 !important;
            }
        }
    </style>

    {{-- Hero Banner --}}
    <div class="dept-hero d-flex flex-column flex-md-row justify-content-between align-items-md-center">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge badge-light text-teal font-weight-bold px-2 py-1">
                    <i class="fas fa-sitemap mr-1"></i> Khoa / Phòng ban
                </span>
                @if ($currentDept && $currentDept->ma_khoa_phong)
                    <span class="badge badge-outline-light text-white border border-light">
                        Mã: {{ $currentDept->ma_khoa_phong }}
                    </span>
                @endif
            </div>
            <h3 class="font-weight-bold mb-1 text-white">
                {{ $selectedKhoa ?: 'Chưa phân bổ Khoa / Phòng' }}
            </h3>
            <p class="mb-0 text-white-50 small">
                Danh sách cán bộ viên chức và kết quả thi đua khen thưởng năm {{ $nam }}.
            </p>
        </div>
        <div class="mt-3 mt-md-0 d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-light font-weight-bold text-teal shadow-sm btn-sm" onclick="window.print()">
                <i class="fas fa-print mr-1"></i> In danh sách khoa
            </button>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.departments.index') }}" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-cog mr-1"></i> Quản lý danh mục khoa
                </a>
            @endif
        </div>
    </div>

    {{-- 5 Thẻ chỉ số nhanh --}}
    <div class="row mb-4">
        <div class="col-6 col-md-4 col-lg-2 mb-2">
            <div class="stat-card-mini">
                <div class="stat-icon-mini bg-primary">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <div class="font-weight-bold text-dark h5 mb-0">{{ $tongNhanSu }}</div>
                    <div class="small text-muted">Tổng nhân sự</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 mb-2">
            <div class="stat-card-mini">
                <div class="stat-icon-mini bg-success">
                    <i class="fas fa-user-check"></i>
                </div>
                <div>
                    <div class="font-weight-bold text-dark h5 mb-0">{{ $ldttCount }}</div>
                    <div class="small text-muted">Lao động TT {{ $nam }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 mb-2">
            <div class="stat-card-mini">
                <div class="stat-icon-mini bg-warning text-dark">
                    <i class="fas fa-medal"></i>
                </div>
                <div>
                    <div class="font-weight-bold text-dark h5 mb-0">{{ $cstdCount }}</div>
                    <div class="small text-muted">Chiến sĩ TĐ {{ $nam }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3 mb-2">
            <div class="stat-card-mini">
                <div class="stat-icon-mini bg-info">
                    <i class="fas fa-lightbulb"></i>
                </div>
                <div>
                    <div class="font-weight-bold text-dark h5 mb-0">{{ $sangKienCount }}</div>
                    <div class="small text-muted">Sáng kiến / NCKH</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4 col-lg-3 mb-2">
            <div class="stat-card-mini">
                <div class="stat-icon-mini bg-danger">
                    <i class="fas fa-award"></i>
                </div>
                <div>
                    <div class="font-weight-bold text-dark h5 mb-0">{{ $deXuatUbndCount + $deXuatTtcpCount }}</div>
                    <div class="small text-muted">Đề xuất Bằng khen</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bộ lọc Khoa, Năm và Tìm kiếm --}}
    <div class="card card-outline card-primary mb-4">
        <div class="card-body py-3">
            <form method="GET" class="row align-items-center">
                @if (auth()->user()->isAdmin())
                    <div class="col-12 col-md-4 mb-2 mb-md-0">
                        <label class="small font-weight-bold text-muted mb-1">Khoa / Phòng ban:</label>
                        <select name="khoa" class="form-control" onchange="this.form.submit()">
                            @foreach ($departments as $dept)
                                <option value="{{ $dept->ten_khoa_phong }}" @selected($selectedKhoa === $dept->ten_khoa_phong)>
                                    {{ $dept->ten_khoa_phong }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <input type="hidden" name="khoa" value="{{ $selectedKhoa }}">
                @endif

                <div class="col-6 col-md-3 mb-2 mb-md-0">
                    <label class="small font-weight-bold text-muted mb-1">Năm thi đua:</label>
                    <select name="nam" class="form-control" onchange="this.form.submit()">
                        @foreach ($cacNam as $n)
                            <option value="{{ $n }}" @selected($nam == $n)>Năm {{ $n }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-3 mb-2 mb-md-0">
                    <label class="small font-weight-bold text-muted mb-1">Tìm kiếm nhân sự:</label>
                    <div class="input-group">
                        <input type="text" name="q" value="{{ $tuKhoa }}" placeholder="Tên, mã NV, chức danh..." class="form-control">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-2 d-flex align-items-end pt-md-4">
                    @if ($tuKhoa || (request('nam') && request('nam') != now()->year))
                        <a href="{{ route('department.overview', ['khoa' => $selectedKhoa]) }}" class="btn btn-outline-secondary btn-block">
                            <i class="fas fa-undo mr-1"></i> Xoá lọc
                        </a>
                    @else
                        <button type="submit" class="btn btn-outline-primary btn-block">
                            <i class="fas fa-sync-alt mr-1"></i> Cập nhật
                        </button>
                    @endif
                </div>
            </form>
        </div>
    </div>

    @if (! $selectedKhoa)
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            Bạn chưa được phân bổ vào Khoa/Phòng nào trong hồ sơ nhân sự. Vui lòng liên hệ Quản trị viên để được cập nhật.
        </div>
    @else
        {{-- Tabs: 1. Danh sách nhân sự toàn khoa | 2. Bảng tổng hợp thi đua năm --}}
        <div class="card card-primary card-outline card-outline-tabs">
            <div class="card-header p-0 border-bottom-0">
                <ul class="nav nav-tabs" id="deptTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active font-weight-bold" id="tab-nhansu-tab" data-toggle="pill" href="#tab-nhansu" role="tab" aria-controls="tab-nhansu" aria-selected="true">
                            <i class="fas fa-users mr-1"></i> Danh sách cán bộ nhân viên ({{ $employees->count() }})
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link font-weight-bold" id="tab-thidua-tab" data-toggle="pill" href="#tab-thidua" role="tab" aria-controls="tab-thidua" aria-selected="false">
                            <i class="fas fa-award mr-1"></i> Bảng tổng hợp thi đua năm {{ $nam }}
                        </a>
                    </li>
                </ul>
            </div>

            <div class="card-body p-0">
                <div class="tab-content" id="deptTabContent">
                    {{-- Tab 1: Danh sách nhân sự toàn khoa --}}
                    <div class="tab-pane fade show active" id="tab-nhansu" role="tabpanel" aria-labelledby="tab-nhansu-tab">
                        <div class="table-scroll-hint px-3 pt-2">
                            <i class="fas fa-arrows-alt-h mr-1"></i> Vuốt ngang để xem đủ thông tin nhân sự
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="text-center" style="width: 50px;">STT</th>
                                        <th>Họ và tên</th>
                                        <th>Mã NV / CCCD</th>
                                        <th>Chức vụ</th>
                                        <th>Chức danh / Vị trí</th>
                                        <th>Ngày sinh</th>
                                        <th>Điện thoại</th>
                                        <th>Ngày vào làm</th>
                                        <th class="text-center">Tài khoản</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($employees as $index => $emp)
                                        <tr>
                                            <td class="text-center text-muted font-weight-bold">{{ $index + 1 }}</td>
                                            <td>
                                                <div class="font-weight-bold text-dark">
                                                    {{ $emp->ho_ten }}
                                                    @if (auth()->user()->employee_id === $emp->id)
                                                        <span class="badge badge-primary ml-1">Tôi</span>
                                                    @endif
                                                </div>
                                                @if ($emp->user?->isAdmin())
                                                    <span class="badge badge-purple" style="background-color: #6f42c1; color: #fff; font-size: 10px;">Quản lý</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge badge-light border">{{ $emp->ma_nhan_vien }}</span>
                                            </td>
                                            <td>
                                                <span class="font-weight-500">{{ $emp->chuc_vu ?: '—' }}</span>
                                            </td>
                                            <td>
                                                <div>{{ $emp->chuc_danh ?: '—' }}</div>
                                                @if ($emp->vi_tri_viec_lam)
                                                    <div class="small text-muted">{{ $emp->vi_tri_viec_lam }}</div>
                                                @endif
                                            </td>
                                            <td>{{ $emp->ngay_sinh ? $emp->ngay_sinh->format('d/m/Y') : '—' }}</td>
                                            <td>{{ $emp->so_dien_thoai ?: '—' }}</td>
                                            <td>{{ $emp->ngay_vao_lam ? $emp->ngay_vao_lam->format('d/m/Y') : '—' }}</td>
                                            <td class="text-center">
                                                @if ($emp->user)
                                                    <span class="badge badge-success"><i class="fas fa-check mr-1"></i> Đã cấp</span>
                                                @else
                                                    <span class="badge badge-secondary">Chưa cấp</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center text-muted py-4">
                                                Không có cán bộ nhân viên nào trong khoa phù hợp với từ khóa tìm kiếm.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Tab 2: Tổng hợp Thi đua - Khen thưởng năm --}}
                    <div class="tab-pane fade" id="tab-thidua" role="tabpanel" aria-labelledby="tab-thidua-tab">
                        <div class="table-scroll-hint px-3 pt-2">
                            <i class="fas fa-arrows-alt-h mr-1"></i> Vuốt ngang để xem đủ cột danh hiệu thi đua
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="text-center" style="width: 50px;">STT</th>
                                        <th>Cán bộ / Nhân viên</th>
                                        <th class="text-center">Năm</th>
                                        <th>Xếp loại chất lượng</th>
                                        <th class="text-center">Sáng kiến</th>
                                        <th class="text-center">Lao động TT</th>
                                        <th class="text-center">Giấy khen</th>
                                        <th class="text-center">Chiến sĩ TĐ</th>
                                        <th class="text-center">BK UBND</th>
                                        <th class="text-center">BK Thủ tướng</th>
                                        <th>Quyết định / Ghi chú</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($employees as $index => $emp)
                                        @php
                                            $record = $emp->annualRecords->first();
                                            $coDeXuat = $record && ($record->de_xuat_bang_khen || $record->de_xuat_bkttcp);
                                        @endphp
                                        <tr class="{{ $coDeXuat ? 'table-warning' : '' }}">
                                            <td class="text-center text-muted font-weight-bold">{{ $index + 1 }}</td>
                                            <td>
                                                <div class="font-weight-bold text-dark">{{ $emp->ho_ten }}</div>
                                                <div class="small text-muted">{{ $emp->chuc_danh ?: $emp->chuc_vu }}</div>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge badge-light border">{{ $nam }}</span>
                                            </td>
                                            @php
                                                $qTdcs = $record ? ($record->so_quyet_dinh_thi_dua_co_so ?: ($record->so_quyet_dinh_cstd ?: $record->so_quyet_dinh_ldtt)) : null;
                                                $xlTooltip = ($record && $record->xep_loai) ? ('Xếp loại: ' . $record->xep_loai->label() . ($record->so_quyet_dinh_xep_loai ? ' (Số QĐ: ' . $record->so_quyet_dinh_xep_loai . ')' : '')) : '';
                                                $skTooltip = ($record && $record->so_sang_kien > 0) ? ('Sáng kiến: ' . $record->so_sang_kien . ' đề tài' . ($record->so_quyet_dinh_sang_kien ? ' (Số QĐ: ' . $record->so_quyet_dinh_sang_kien . ')' : '')) : '';
                                                $ldttTooltip = 'Lao động tiên tiến' . ($qTdcs ? ' (Số QĐ: ' . $qTdcs . ')' : '');
                                                $gkTooltip = 'Giấy khen đơn vị' . ($qTdcs ? ' (Số QĐ: ' . $qTdcs . ')' : '');
                                                $cstdTooltip = 'Chiến sĩ thi đua cơ sở' . ($qTdcs ? ' (Số QĐ: ' . $qTdcs . ')' : '');
                                                $bkUbndTooltip = 'Bằng khen UBND tỉnh / Bộ / Ngành' . (($record && $record->so_quyet_dinh_bk_ubnd) ? ' (Số QĐ: ' . $record->so_quyet_dinh_bk_ubnd . ')' : '');
                                                $bkTtcpTooltip = 'Bằng khen Thủ tướng Chính phủ' . (($record && $record->so_quyet_dinh_bk_ttcp) ? ' (Số QĐ: ' . $record->so_quyet_dinh_bk_ttcp . ')' : '');
                                            @endphp
                                            <td>
                                                @if ($record && $record->xep_loai)
                                                    <span class="badge {{ $record->xep_loai->value === 'hoan_thanh_xuat_sac' ? 'badge-success' : 'badge-primary' }}"
                                                          data-toggle="tooltip" data-placement="top" title="{{ $xlTooltip }}" style="cursor: pointer;">
                                                        {{ $record->xep_loai->label() }}
                                                    </span>
                                                @else
                                                    <span class="text-muted small">Chưa xếp loại</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if ($record && $record->so_sang_kien > 0)
                                                    <span class="badge badge-info" data-toggle="tooltip" data-placement="top" title="{{ $skTooltip }}" style="cursor: pointer;">
                                                        {{ $record->so_sang_kien }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">0</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                {!! ($record && $record->lao_dong_tien_tien) ? '<span data-toggle="tooltip" data-placement="top" title="' . $ldttTooltip . '" style="cursor:pointer;"><i class="fas fa-check-circle text-success"></i></span>' : '<span class="text-muted">—</span>' !!}
                                            </td>
                                            <td class="text-center">
                                                {!! ($record && $record->giay_khen) ? '<span data-toggle="tooltip" data-placement="top" title="' . $gkTooltip . '" style="cursor:pointer;"><i class="fas fa-check-circle text-success"></i></span>' : '<span class="text-muted">—</span>' !!}
                                            </td>
                                            <td class="text-center">
                                                {!! ($record && $record->chien_si_thi_dua) ? '<span data-toggle="tooltip" data-placement="top" title="' . $cstdTooltip . '" style="cursor:pointer;"><i class="fas fa-check-circle text-warning font-weight-bold"></i></span>' : '<span class="text-muted">—</span>' !!}
                                            </td>
                                            <td class="text-center">
                                                @if ($record && $record->de_xuat_bang_khen)
                                                    <span class="badge badge-success" data-toggle="tooltip" title="Đủ điều kiện đề xuất Bằng khen UBND">Đủ ĐK</span>
                                                @elseif ($record && $record->bang_khen_bo_nganh_tinh)
                                                    <span class="badge badge-info" data-toggle="tooltip" title="{{ $bkUbndTooltip }}" style="cursor:pointer;">Đã đạt</span>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if ($record && $record->de_xuat_bkttcp)
                                                    <span class="badge badge-success" data-toggle="tooltip" title="Đủ điều kiện đề xuất Bằng khen TTCP">Đủ ĐK</span>
                                                @elseif ($record && $record->bang_khen_chinh_phu)
                                                    <span class="badge badge-info" data-toggle="tooltip" title="{{ $bkTtcpTooltip }}" style="cursor:pointer;">Đã đạt</span>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                            <td class="small">
                                                @php $anyQd = false; @endphp
                                                @if ($record)
                                                    @if ($record->so_quyet_dinh_xep_loai || $record->file_xep_loai)
                                                        @php $anyQd = true; @endphp
                                                        <div class="mb-1">
                                                            <strong>XL:</strong> {{ $record->so_quyet_dinh_xep_loai }}
                                                            @if ($record->file_xep_loai)
                                                                <a href="{{ Storage::url($record->file_xep_loai) }}" target="_blank" class="badge badge-light border text-primary" title="Xem QĐ xếp loại"><i class="fas fa-file-pdf text-danger"></i></a>
                                                            @endif
                                                        </div>
                                                    @endif
                                                    @if ($record->so_quyet_dinh_sang_kien || $record->file_sang_kien)
                                                        @php $anyQd = true; @endphp
                                                        <div class="mb-1">
                                                            <strong>SK:</strong> {{ $record->so_quyet_dinh_sang_kien }}
                                                            @if ($record->file_sang_kien)
                                                                <a href="{{ Storage::url($record->file_sang_kien) }}" target="_blank" class="badge badge-light border text-info" title="Xem QĐ Sáng kiến"><i class="fas fa-file-pdf text-danger"></i></a>
                                                            @endif
                                                        </div>
                                                    @endif
                                                    @php
                                                        $qdThiDua = $record->so_quyet_dinh_thi_dua_co_so ?: ($record->so_quyet_dinh_cstd ?: $record->so_quyet_dinh_ldtt);
                                                        $fileThiDua = $record->file_thi_dua_co_so ?: ($record->file_cstd ?: $record->file_ldtt);
                                                    @endphp
                                                    @if ($qdThiDua || $fileThiDua)
                                                        @php $anyQd = true; @endphp
                                                        <div class="mb-1">
                                                            <strong>TĐCS:</strong> {{ $qdThiDua }}
                                                            @if ($fileThiDua)
                                                                <a href="{{ Storage::url($fileThiDua) }}" target="_blank" class="badge badge-light border text-success" title="Xem QĐ Thi đua cơ sở"><i class="fas fa-file-pdf text-danger"></i></a>
                                                            @endif
                                                        </div>
                                                    @endif
                                                    @if ($record->so_quyet_dinh_bk_ubnd || $record->file_bk_ubnd)
                                                        @php $anyQd = true; @endphp
                                                        <div class="mb-1">
                                                            <strong>BK UBND:</strong> {{ $record->so_quyet_dinh_bk_ubnd }}
                                                            @if ($record->file_bk_ubnd)
                                                                <a href="{{ Storage::url($record->file_bk_ubnd) }}" target="_blank" class="badge badge-light border text-info" title="Xem QĐ BK UBND"><i class="fas fa-file-pdf text-danger"></i></a>
                                                            @endif
                                                        </div>
                                                    @endif
                                                    @if ($record->so_quyet_dinh_bk_ttcp || $record->file_bk_ttcp)
                                                        @php $anyQd = true; @endphp
                                                        <div class="mb-1">
                                                            <strong>BK TTCP:</strong> {{ $record->so_quyet_dinh_bk_ttcp }}
                                                            @if ($record->file_bk_ttcp)
                                                                <a href="{{ Storage::url($record->file_bk_ttcp) }}" target="_blank" class="badge badge-light border text-danger" title="Xem QĐ BK TTCP"><i class="fas fa-file-pdf text-danger"></i></a>
                                                            @endif
                                                        </div>
                                                    @endif
                                                    @if ($record->so_quyet_dinh || $record->file_dinh_kem)
                                                        @php $anyQd = true; @endphp
                                                        <div class="mb-1">
                                                            <strong>QĐ:</strong> {{ $record->so_quyet_dinh }}
                                                            @if ($record->file_dinh_kem)
                                                                <a href="{{ Storage::url($record->file_dinh_kem) }}" target="_blank" class="badge badge-light border text-primary" title="Xem đính kèm"><i class="fas fa-file-pdf text-danger"></i></a>
                                                            @endif
                                                        </div>
                                                    @endif
                                                    @if ($record->ghi_chu)
                                                        <div class="text-muted">{{ $record->ghi_chu }}</div>
                                                    @endif
                                                @endif
                                                @if (! $anyQd && (! $record || ! $record->ghi_chu))
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="11" class="text-center text-muted py-4">
                                                Chưa có dữ liệu thi đua trong năm {{ $nam }} cho khoa này.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</x-adminlte-layout>
