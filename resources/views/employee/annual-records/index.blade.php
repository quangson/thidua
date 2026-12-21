<x-adminlte-layout title="Thành tích thi đua của tôi">
    @if ($employee)
        <div class="card card-outline card-primary mb-4">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                <div>
                    <h3 class="card-title font-weight-bold text-dark mb-1 mb-md-0">
                        <i class="fas fa-medal text-warning mr-1"></i> Lịch sử thi đua & Danh hiệu khen thưởng của tôi
                    </h3>
                </div>
                <div class="card-tools text-muted small">
                    <span class="font-weight-bold text-dark">{{ $employee->ho_ten }}</span> · {{ $employee->khoa_phong }}
                    @if (auth()->user()->isAdmin())
                        <span class="badge badge-danger ml-1">{{ auth()->user()->roleLabel() }}</span>
                    @endif
                </div>
            </div>

            <div class="table-scroll-hint px-3 pt-2">
                <i class="fas fa-arrows-alt-h mr-1"></i> Vuốt ngang để xem đủ danh hiệu theo từng năm
            </div>

            <div class="card-body p-0 table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 90px;">Năm</th>
                            <th>Xếp loại</th>
                            <th class="text-center">LĐTT</th>
                            <th class="text-center">Giấy khen</th>
                            <th class="text-center">CSTĐ</th>
                            <th class="text-center">BK UBND</th>
                            <th class="text-center">BK Bộ / Ngành</th>
                            <th class="text-center">BK Chính phủ</th>
                            <th>Quyết định & Minh chứng</th>
                            <th>Ghi chú & Hướng dẫn phấn đấu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $namHienTai = now()->year; @endphp
                        @forelse ($records as $record)
                            @php
                                $coDeXuat = $record->de_xuat_bang_khen || $record->de_xuat_bkttcp;
                            @endphp
                            <tr class="{{ $coDeXuat ? 'table-warning' : '' }}">
                                <td class="text-center font-weight-bold">
                                    <span class="badge badge-light border">{{ $record->nam }}</span>
                                </td>
                                @php
                                    $qTdcs = $record->so_quyet_dinh_thi_dua_co_so ?: ($record->so_quyet_dinh_cstd ?: $record->so_quyet_dinh_ldtt);
                                    $xlTooltip = $record->xep_loai ? ('Xếp loại: ' . $record->xep_loai->label() . ($record->so_quyet_dinh_xep_loai ? ' (Số QĐ: ' . $record->so_quyet_dinh_xep_loai . ')' : '')) : '';
                                    $ldttTooltip = 'Danh hiệu Lao động tiên tiến' . ($qTdcs ? ' (Số QĐ: ' . $qTdcs . ')' : '');
                                    $gkTooltip = 'Giấy khen đơn vị' . ($qTdcs ? ' (Số QĐ: ' . $qTdcs . ')' : '');
                                    $cstdTooltip = 'Chiến sĩ thi đua cơ sở' . ($qTdcs ? ' (Số QĐ: ' . $qTdcs . ')' : '');
                                    $bkUbndTooltip = 'Bằng khen UBND tỉnh / Bộ / Ngành' . ($record->so_quyet_dinh_bk_ubnd ? ' (Số QĐ: ' . $record->so_quyet_dinh_bk_ubnd . ')' : '');
                                    $bkTtcpTooltip = 'Bằng khen Thủ tướng Chính phủ' . ($record->so_quyet_dinh_bk_ttcp ? ' (Số QĐ: ' . $record->so_quyet_dinh_bk_ttcp . ')' : '');
                                @endphp
                                <td>
                                    @if ($record->xep_loai)
                                        <span class="badge {{ $record->xep_loai->value === 'hoan_thanh_xuat_sac' ? 'badge-success' : 'badge-primary' }}"
                                              data-toggle="tooltip" data-placement="top" title="{{ $xlTooltip }}" style="cursor: pointer;">
                                            {{ $record->xep_loai->label() }}
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($record->lao_dong_tien_tien)
                                        <span data-toggle="tooltip" data-placement="top" title="{{ $ldttTooltip }}" style="cursor: pointer;">
                                            <i class="fas fa-check-circle text-success fa-lg"></i>
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($record->giay_khen)
                                        <span data-toggle="tooltip" data-placement="top" title="{{ $gkTooltip }}" style="cursor: pointer;">
                                            <i class="fas fa-check-circle text-success fa-lg"></i>
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($record->chien_si_thi_dua)
                                        <span data-toggle="tooltip" data-placement="top" title="{{ $cstdTooltip }}" style="cursor: pointer;">
                                            <i class="fas fa-check-circle text-success fa-lg"></i>
                                        </span>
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
                                    @if ($record->bang_khen_bo_nganh_tinh)
                                        <span data-toggle="tooltip" data-placement="top" title="{{ $bkUbndTooltip }}" style="cursor: pointer;">
                                            <i class="fas fa-award text-primary fa-lg"></i>
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($record->bang_khen_chinh_phu)
                                        <span data-toggle="tooltip" data-placement="top" title="{{ $bkTtcpTooltip }}" style="cursor: pointer;">
                                            <i class="fas fa-medal text-warning fa-lg"></i>
                                        </span>
                                    @elseif ($record->de_xuat_bkttcp)
                                        <span class="badge badge-danger px-2 py-1" data-toggle="tooltip" data-placement="top" title="Đủ điều kiện đề xuất Bằng khen Thủ tướng Chính phủ">
                                            <i class="fas fa-star mr-1"></i> ĐỀ XUẤT
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $attachedFiles = [];
                                        if ($record->file_xep_loai) {
                                            $attachedFiles[] = [
                                                'title' => 'QĐ Xếp loại' . ($record->so_quyet_dinh_xep_loai ? ': ' . $record->so_quyet_dinh_xep_loai : ''),
                                                'url' => Storage::url($record->file_xep_loai),
                                                'icon' => 'fa-file-pdf text-danger',
                                            ];
                                        }
                                        if ($record->file_sang_kien) {
                                            $attachedFiles[] = [
                                                'title' => 'QĐ Sáng kiến' . ($record->so_quyet_dinh_sang_kien ? ': ' . $record->so_quyet_dinh_sang_kien : ''),
                                                'url' => Storage::url($record->file_sang_kien),
                                                'icon' => 'fa-lightbulb text-warning',
                                            ];
                                        }
                                        $fTdcs = $record->file_thi_dua_co_so ?: ($record->file_cstd ?: $record->file_ldtt);
                                        if ($fTdcs) {
                                            $attachedFiles[] = [
                                                'title' => 'QĐ Thi đua cơ sở' . ($qTdcs ? ': ' . $qTdcs : ''),
                                                'url' => Storage::url($fTdcs),
                                                'icon' => 'fa-file-alt text-success',
                                            ];
                                        }
                                        if ($record->file_bk_ubnd) {
                                            $attachedFiles[] = [
                                                'title' => 'QĐ BK UBND' . ($record->so_quyet_dinh_bk_ubnd ? ': ' . $record->so_quyet_dinh_bk_ubnd : ''),
                                                'url' => Storage::url($record->file_bk_ubnd),
                                                'icon' => 'fa-award text-primary',
                                            ];
                                        }
                                        if ($record->file_bk_ttcp) {
                                            $attachedFiles[] = [
                                                'title' => 'QĐ BK Thủ tướng' . ($record->so_quyet_dinh_bk_ttcp ? ': ' . $record->so_quyet_dinh_bk_ttcp : ''),
                                                'url' => Storage::url($record->file_bk_ttcp),
                                                'icon' => 'fa-medal text-warning',
                                            ];
                                        }
                                        if ($record->file_dinh_kem) {
                                            $attachedFiles[] = [
                                                'title' => 'Tệp đính kèm' . ($record->so_quyet_dinh ? ': ' . $record->so_quyet_dinh : ''),
                                                'url' => Storage::url($record->file_dinh_kem),
                                                'icon' => 'fa-paperclip text-secondary',
                                            ];
                                        }
                                    @endphp

                                    @if (count($attachedFiles) > 0)
                                        <div class="d-flex flex-column">
                                            @foreach ($attachedFiles as $f)
                                                <a href="{{ $f['url'] }}" target="_blank"
                                                   class="btn btn-xs btn-light border d-inline-flex align-items-center justify-content-between text-left mb-1 py-1 px-2 shadow-sm text-truncate"
                                                   style="max-width: 240px; border-radius: 6px;"
                                                   title="Bấm để xem / tải: {{ $f['title'] }}">
                                                    <span class="text-truncate mr-2 font-weight-500 text-dark small">
                                                        <i class="fas {{ $f['icon'] }} mr-1"></i> {{ $f['title'] }}
                                                    </span>
                                                    <i class="fas fa-external-link-alt text-primary" style="font-size: 10px;"></i>
                                                </a>
                                            @endforeach
                                        </div>
                                    @else
                                        @php
                                            $hasAnyQdText = $record->so_quyet_dinh_xep_loai || $record->so_quyet_dinh_sang_kien || $qTdcs || $record->so_quyet_dinh_bk_ubnd || $record->so_quyet_dinh_bk_ttcp || $record->so_quyet_dinh;
                                        @endphp
                                        @if ($hasAnyQdText)
                                            <span class="small text-muted font-italic" data-toggle="tooltip" title="Đã có số quyết định trên các danh hiệu nhưng chưa đính kèm tệp">
                                                <i class="fas fa-info-circle mr-1 text-secondary"></i> Chưa đính kèm file
                                            </span>
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    @endif
                                </td>
                                <td class="small text-muted" style="max-width: 300px;">
                                    @if ($record->nam >= $namHienTai - 1)
                                        {{ $record->ghi_chu ?: '—' }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-5">
                                    <i class="fas fa-award fa-3x mb-2 text-muted" style="opacity: 0.5;"></i>
                                    <div>Chưa có dữ liệu thi đua nào được ghi nhận cho tài khoản của bạn.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        {{-- Tài khoản Quản lý chưa gắn hồ sơ nhân viên --}}
        <div class="card card-outline card-info mb-4">
            <div class="card-header">
                <h3 class="card-title font-weight-bold text-dark">
                    <i class="fas fa-medal text-warning mr-1"></i> Thành tích thi đua cá nhân
                </h3>
            </div>
            <div class="card-body py-4">
                <div class="text-center py-4">
                    <i class="fas fa-user-shield fa-3x text-info mb-3"></i>
                    <h5 class="font-weight-bold">Tài khoản Quản trị viên hệ thống dùng chung</h5>
                    <p class="text-muted small mx-auto" style="max-width: 500px;">
                        Tài khoản này chưa gắn với một hồ sơ nhân viên cụ thể nên chưa có lịch sử thi đua cá nhân riêng.
                    </p>
                    <div class="d-flex justify-content-center gap-2 mt-3">
                        <a href="{{ route('employee.profile') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-link mr-1"></i> Liên kết với hồ sơ nhân viên của tôi
                        </a>
                        <a href="{{ route('admin.annual-records.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-award mr-1"></i> Quản lý Thi đua – Khen thưởng toàn viện
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</x-adminlte-layout>
