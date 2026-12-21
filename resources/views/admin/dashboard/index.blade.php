<x-adminlte-layout title="Tổng quan hệ thống">
    <style>
        .stat-card {
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            background: #ffffff;
            padding: 1.15rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            box-shadow: var(--shadow-card);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            height: 100%;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: #ffffff;
            flex-shrink: 0;
        }
        .icon-blue { background: linear-gradient(135deg, #2563eb, #1d4ed8); box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25); }
        .icon-teal { background: linear-gradient(135deg, #0d9488, #0f766e); box-shadow: 0 4px 12px rgba(13, 148, 136, 0.25); }
        .icon-purple { background: linear-gradient(135deg, #7c3aed, #6d28d9); box-shadow: 0 4px 12px rgba(124, 58, 237, 0.25); }
        .icon-amber { background: linear-gradient(135deg, #f59e0b, #d97706); box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25); }
        .icon-green { background: linear-gradient(135deg, #10b981, #059669); box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25); }
        .icon-rose { background: linear-gradient(135deg, #f43f5e, #e11d48); box-shadow: 0 4px 12px rgba(244, 63, 94, 0.25); }

        .stat-value {
            font-size: 1.55rem;
            font-weight: 700;
            line-height: 1.2;
            color: #0f172a;
        }
        .stat-label {
            font-size: 0.825rem;
            font-weight: 500;
            color: #64748b;
        }
        
        .welcome-hero {
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
            border-radius: var(--radius-lg);
            padding: 1.5rem 1.75rem;
            color: #ffffff;
            margin-bottom: 1.5rem;
            box-shadow: 0 10px 20px rgba(30, 64, 175, 0.2);
        }
        .chart-box {
            position: relative;
            min-height: 280px;
        }
    </style>

    {{-- Welcome Hero --}}
    <div class="welcome-hero d-flex flex-column flex-md-row justify-content-between align-items-md-center">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge badge-light text-primary font-weight-bold px-2 py-1">
                    <i class="fas fa-shield-alt mr-1"></i> {{ auth()->user()->roleLabel() }}
                </span>
                <span class="badge badge-outline-light text-white border border-light">
                    Năm thống kê: {{ $namNay }}
                </span>
            </div>
            <h3 class="font-weight-bold mb-1 text-white">Xin chào, {{ auth()->user()->name }}! 👋</h3>
            <p class="mb-0 text-white-50 small">
                Bảng điều khiển tổng quan hồ sơ nhân sự và phân tích thi đua khen thưởng.
            </p>
        </div>
        <div class="mt-3 mt-md-0 d-flex flex-wrap gap-2">
            <a href="{{ route('department.overview') }}" class="btn btn-outline-light btn-sm">
                <i class="fas fa-hospital-user mr-1"></i> Xem toàn khoa
            </a>
            <a href="{{ route('employee.profile') }}" class="btn btn-outline-light btn-sm">
                <i class="fas fa-id-card mr-1"></i> Hồ sơ của tôi
            </a>
            <a href="{{ route('employee.annual-records.index') }}" class="btn btn-outline-light btn-sm">
                <i class="fas fa-award mr-1"></i> Thành tích của tôi
            </a>
            <a href="{{ route('admin.annual-records.tracking', ['nam' => $namNay]) }}" class="btn btn-light font-weight-bold text-primary shadow-sm btn-sm">
                <i class="fas fa-medal text-warning mr-1"></i> Theo dõi đề xuất
            </a>
        </div>
    </div>

    {{-- Thanh Bộ lọc nhanh trên Dashboard --}}
    <div class="card card-outline card-primary mb-4 shadow-sm">
        <div class="card-body py-3">
            <form method="GET" class="row align-items-center">
                <div class="col-12 col-md-4 mb-2 mb-md-0">
                    <div class="d-flex align-items-center">
                        <span class="mr-2 text-muted font-weight-500 small text-nowrap"><i class="fas fa-calendar-alt text-primary mr-1"></i> Năm xem:</span>
                        <select name="nam" class="form-control" onchange="this.form.submit()">
                            @foreach ($cacNam as $n)
                                <option value="{{ $n }}" @selected($namNay == $n)>Năm {{ $n }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-12 col-md-5 mb-2 mb-md-0">
                    <div class="d-flex align-items-center">
                        <span class="mr-2 text-muted font-weight-500 small text-nowrap"><i class="fas fa-sitemap text-teal mr-1"></i> Khoa/Phòng:</span>
                        <select name="khoa_phong" class="form-control" onchange="this.form.submit()">
                            <option value="">-- Toàn bộ bệnh viện / trường --</option>
                            @foreach ($departments as $dept)
                                <option value="{{ $dept->ten_khoa_phong }}" @selected($khoaPhong === $dept->ten_khoa_phong)>
                                    {{ $dept->ten_khoa_phong }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-12 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                        <i class="fas fa-sync-alt mr-1"></i> Cập nhật số liệu
                    </button>
                    @if ($khoaPhong || (request('nam') && request('nam') != now()->year))
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm" title="Mặc định">
                            <i class="fas fa-undo"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- 6 Stat Metric Cards --}}
    <div class="row mb-4">
        <div class="col-6 col-lg-2 mb-3">
            <div class="stat-card">
                <div class="stat-icon icon-blue">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <div class="stat-value">{{ number_format($tongNhanVien) }}</div>
                    <div class="stat-label">Nhân sự {{ $khoaPhong ? 'khoa' : 'toàn viện' }}</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-2 mb-3">
            <div class="stat-card">
                <div class="stat-icon icon-teal">
                    <i class="fas fa-sitemap"></i>
                </div>
                <div>
                    <div class="stat-value">{{ number_format($tongKhoaPhong) }}</div>
                    <div class="stat-label">Khoa / Phòng</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-2 mb-3">
            <div class="stat-card">
                <div class="stat-icon icon-green">
                    <i class="fas fa-user-check"></i>
                </div>
                <div>
                    <div class="stat-value">{{ number_format($ldttNamCount) }}</div>
                    <div class="stat-label">Lao động TT {{ $namNay }}</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-2 mb-3">
            <div class="stat-card">
                <div class="stat-icon icon-amber">
                    <i class="fas fa-medal"></i>
                </div>
                <div>
                    <div class="stat-value">{{ number_format($cstdNamCount) }}</div>
                    <div class="stat-label">Chiến sĩ TĐ {{ $namNay }}</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-2 mb-3">
            <div class="stat-card">
                <div class="stat-icon icon-purple">
                    <i class="fas fa-award"></i>
                </div>
                <div>
                    <div class="stat-value">{{ number_format($deXuatBkubndCount) }}</div>
                    <div class="stat-label">Đề xuất BK UBND</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-2 mb-3">
            <div class="stat-card">
                <div class="stat-icon icon-rose">
                    <i class="fas fa-star"></i>
                </div>
                <div>
                    <div class="stat-value">{{ number_format($deXuatBkttcpCount) }}</div>
                    <div class="stat-label">Đề xuất BK TTCP</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Hàng Biểu đồ Analytics (Chart.js) --}}
    <div class="row mb-4">
        {{-- Biểu đồ 1: Xu hướng thi đua 5 năm --}}
        <div class="col-12 col-lg-8 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title font-weight-bold text-dark mb-0">
                        <i class="fas fa-chart-line text-primary mr-2"></i>
                        Xu hướng Danh hiệu Thi đua qua các năm
                    </h5>
                    <span class="badge badge-light border text-muted">5 năm gần nhất</span>
                </div>
                <div class="card-body">
                    <div class="chart-box">
                        <canvas id="chartTrend" height="110"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Biểu đồ 2: Cơ cấu xếp loại chất lượng năm --}}
        <div class="col-12 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title font-weight-bold text-dark mb-0">
                        <i class="fas fa-chart-pie text-teal mr-2"></i>
                        Xếp loại chất lượng {{ $namNay }}
                    </h5>
                    <span class="badge badge-light border text-muted">{{ $tongHoSoThiDuaNam }} bản ghi</span>
                </div>
                <div class="card-body d-flex flex-column justify-content-center">
                    <div class="chart-box" style="min-height: 220px;">
                        <canvas id="chartRating"></canvas>
                    </div>
                    <div class="mt-3 small text-muted text-center">
                        Tỷ lệ hoàn thành xuất sắc và hoàn thành tốt nhiệm vụ năm {{ $namNay }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Hàng thứ 2: Top Khoa / Phòng & Danh sách đề xuất khen thưởng tiêu biểu --}}
    <div class="row mb-4">
        {{-- Biểu đồ 3: Top Khoa/Phòng có nhiều CSTĐ nhất --}}
        <div class="col-12 col-lg-6 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title font-weight-bold text-dark mb-0">
                        <i class="fas fa-trophy text-warning mr-2"></i>
                        Top Khoa / Phòng có nhiều CSTĐ nhất ({{ $namNay }})
                    </h5>
                    <a href="{{ route('department.overview') }}" class="btn btn-xs btn-outline-primary">
                        Xem toàn khoa
                    </a>
                </div>
                <div class="card-body">
                    @if (empty($topDepts))
                        <div class="text-center text-muted py-5">
                            <i class="fas fa-info-circle fa-2x mb-2 text-muted"></i>
                            <div>Chưa có dữ liệu Chiến sĩ thi đua năm {{ $namNay }}.</div>
                        </div>
                    @else
                        <div class="chart-box">
                            <canvas id="chartTopDept" height="150"></canvas>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Bảng đề xuất khen thưởng tiêu biểu năm nay --}}
        <div class="col-12 col-lg-6 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title font-weight-bold text-dark mb-0">
                        <i class="fas fa-medal text-danger mr-2"></i>
                        Đủ điều kiện đề xuất khen thưởng ({{ $namNay }})
                    </h5>
                    <a href="{{ route('admin.annual-records.tracking', ['nam' => $namNay, 'tab' => 'du']) }}" class="btn btn-xs btn-primary">
                        Xem chi tiết ({{ $danhSachTieuBieu->count() }})
                    </a>
                </div>
                <div class="card-body p-0 table-responsive" style="max-height: 340px;">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Họ và tên</th>
                                <th>Khoa / Phòng</th>
                                <th>Danh hiệu đề xuất</th>
                                <th>Chi tiết</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($danhSachTieuBieu->take(8) as $item)
                                <tr>
                                    <td>
                                        <div class="font-weight-bold text-dark">{{ $item['employee']->ho_ten }}</div>
                                        <div class="small text-muted">{{ $item['employee']->ma_nhan_vien }}</div>
                                    </td>
                                    <td>{{ $item['employee']->khoa_phong }}</td>
                                    <td>
                                        <span class="badge {{ $item['badge'] }} px-2 py-1">
                                            {{ $item['loai'] }}
                                        </span>
                                    </td>
                                    <td class="small text-muted">
                                        {{ $item['chi_tiet'] }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        Chưa có cá nhân nào đủ điều kiện đề xuất khen thưởng trong năm {{ $namNay }}.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Functional Modules --}}
    <div class="row">
        {{-- Quản lý Thi đua --}}
        <div class="col-12 col-md-6 col-lg-3 mb-3">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex align-items-center mb-3">
                        <div class="stat-icon icon-amber mr-3" style="width: 44px; height: 44px; font-size: 18px;">
                            <i class="fas fa-award"></i>
                        </div>
                        <div>
                            <h6 class="font-weight-bold mb-0">Thi đua – Khen thưởng</h6>
                            <span class="badge badge-warning">Lọc theo năm/khoa</span>
                        </div>
                    </div>
                    <p class="text-muted small flex-grow-1">
                        Quản lý xếp loại thi đua, tính danh hiệu CSTĐ, Lao động tiên tiến và các Bằng khen qua các năm.
                    </p>
                    <div class="d-flex gap-2 pt-2">
                        <a href="{{ route('admin.annual-records.index') }}" class="btn btn-primary btn-sm flex-grow-1">
                            <i class="fas fa-list mr-1"></i> Danh sách
                        </a>
                        <a href="{{ route('admin.annual-records.tracking') }}" class="btn btn-outline-secondary btn-sm flex-grow-1">
                            <i class="fas fa-medal mr-1"></i> Theo dõi
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Xem toàn khoa --}}
        <div class="col-12 col-md-6 col-lg-3 mb-3">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex align-items-center mb-3">
                        <div class="stat-icon icon-teal mr-3" style="width: 44px; height: 44px; font-size: 18px;">
                            <i class="fas fa-hospital-user"></i>
                        </div>
                        <div>
                            <h6 class="font-weight-bold mb-0">Xem toàn khoa</h6>
                            <span class="badge badge-info">Tổng hợp khoa</span>
                        </div>
                    </div>
                    <p class="text-muted small flex-grow-1">
                        Tra cứu toàn bộ cán bộ viên chức và kết quả thi đua khen thưởng của từng Khoa/Phòng ban.
                    </p>
                    <div class="d-flex gap-2 pt-2">
                        <a href="{{ route('department.overview') }}" class="btn btn-teal text-white btn-sm btn-block" style="background-color: #0f766e;">
                            <i class="fas fa-eye mr-1"></i> Mở xem toàn khoa
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quản lý Nhân sự --}}
        <div class="col-12 col-md-6 col-lg-3 mb-3">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex align-items-center mb-3">
                        <div class="stat-icon icon-blue mr-3" style="width: 44px; height: 44px; font-size: 18px;">
                            <i class="fas fa-users"></i>
                        </div>
                        <div>
                            <h6 class="font-weight-bold mb-0">Hồ sơ người dùng</h6>
                            <span class="badge badge-primary">Phân quyền</span>
                        </div>
                    </div>
                    <p class="text-muted small flex-grow-1">
                        Quản lý hồ sơ cán bộ viên chức, cấp tài khoản CCCD, import Excel và phân quyền quản trị.
                    </p>
                    <div class="d-flex gap-2 pt-2">
                        <a href="{{ route('admin.employees.index') }}" class="btn btn-primary btn-sm flex-grow-1">
                            <i class="fas fa-users mr-1"></i> Danh sách
                        </a>
                        <a href="{{ route('admin.employees.create') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-plus mr-1"></i> Thêm
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Danh mục Khoa/phòng --}}
        <div class="col-12 col-md-6 col-lg-3 mb-3">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex align-items-center mb-3">
                        <div class="stat-icon icon-purple mr-3" style="width: 44px; height: 44px; font-size: 18px;">
                            <i class="fas fa-sitemap"></i>
                        </div>
                        <div>
                            <h6 class="font-weight-bold mb-0">Khoa / Phòng ban</h6>
                            <span class="badge badge-purple" style="background-color: #6f42c1; color: #fff;">Cơ cấu tổ chức</span>
                        </div>
                    </div>
                    <p class="text-muted small flex-grow-1">
                        Danh mục đơn vị trực thuộc, phòng ban phục vụ phân nhóm cán bộ và xuất báo cáo khen thưởng.
                    </p>
                    <div class="d-flex gap-2 pt-2">
                        <a href="{{ route('admin.departments.index') }}" class="btn btn-primary btn-sm flex-grow-1">
                            <i class="fas fa-building mr-1"></i> Danh mục
                        </a>
                        <a href="{{ route('admin.departments.create') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-plus mr-1"></i> Thêm
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Biểu đồ 1: Xu hướng thi đua
            const ctxTrend = document.getElementById('chartTrend');
            if (ctxTrend) {
                new Chart(ctxTrend, {
                    type: 'bar',
                    data: {
                        labels: {!! json_encode($chartYears) !!},
                        datasets: [
                            {
                                label: 'Lao động tiên tiến',
                                data: {!! json_encode($chartLdtt) !!},
                                backgroundColor: 'rgba(16, 185, 129, 0.8)',
                                borderColor: '#10b981',
                                borderWidth: 1,
                                borderRadius: 4,
                            },
                            {
                                label: 'Chiến sĩ thi đua',
                                data: {!! json_encode($chartCstd) !!},
                                backgroundColor: 'rgba(245, 158, 11, 0.8)',
                                borderColor: '#f59e0b',
                                borderWidth: 1,
                                borderRadius: 4,
                            },
                            {
                                label: 'Giấy khen',
                                data: {!! json_encode($chartGiayKhen) !!},
                                backgroundColor: 'rgba(59, 130, 246, 0.8)',
                                borderColor: '#3b82f6',
                                borderWidth: 1,
                                borderRadius: 4,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    boxWidth: 12,
                                    font: { size: 12 }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0 }
                            }
                        }
                    }
                });
            }

            // Biểu đồ 2: Cơ cấu xếp loại chất lượng
            const ctxRating = document.getElementById('chartRating');
            if (ctxRating) {
                new Chart(ctxRating, {
                    type: 'doughnut',
                    data: {
                        labels: [
                            'Hoàn thành xuất sắc',
                            'Hoàn thành tốt',
                            'Hoàn thành NV',
                            'Không hoàn thành'
                        ],
                        datasets: [{
                            data: [
                                {{ $xepLoaiCounts['hoan_thanh_xuat_sac'] }},
                                {{ $xepLoaiCounts['hoan_thanh_tot'] }},
                                {{ $xepLoaiCounts['hoan_thanh'] }},
                                {{ $xepLoaiCounts['khong_hoan_thanh'] }}
                            ],
                            backgroundColor: [
                                '#10b981', // green
                                '#3b82f6', // blue
                                '#f59e0b', // amber
                                '#ef4444'  // red
                            ],
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    boxWidth: 12,
                                    font: { size: 11 }
                                }
                            }
                        },
                        cutout: '65%'
                    }
                });
            }

            // Biểu đồ 3: Top Khoa/Phòng có nhiều CSTĐ nhất
            const ctxTopDept = document.getElementById('chartTopDept');
            if (ctxTopDept) {
                new Chart(ctxTopDept, {
                    type: 'bar',
                    data: {
                        labels: {!! json_encode(array_keys($topDepts)) !!},
                        datasets: [{
                            label: 'Số lượng CSTĐ',
                            data: {!! json_encode(array_values($topDepts)) !!},
                            backgroundColor: 'rgba(245, 158, 11, 0.85)',
                            borderColor: '#d97706',
                            borderWidth: 1,
                            borderRadius: 4
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                ticks: { precision: 0 }
                            }
                        }
                    }
                });
            }
        });
    </script>
    @endpush
</x-adminlte-layout>
