@props(['title' => 'Hồ sơ cá nhân'])
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="theme-color" content="#1e40af">
    <title>{{ $title }} — Hồ sơ cá nhân</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="{{ asset('css/modern-ui.css') }}">
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    {{-- Navbar --}}
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button" aria-label="Menu">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto align-items-center">
            <li class="nav-item mr-2">
                <a href="{{ route('notifications.index') }}" class="nav-link position-relative" title="Thông báo">
                    <i class="far fa-bell fa-lg"></i>
                </a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link p-0" data-toggle="dropdown" href="#" role="button">
                    <div class="user-nav-pill">
                        <span class="user-avatar-circle">
                            {{ mb_strtoupper(mb_substr(auth()->user()?->name ?? 'U', 0, 1)) }}
                        </span>
                        <span class="user-name font-weight-bold text-dark small">{{ auth()->user()?->name ?? 'Người dùng' }}</span>
                        <i class="fas fa-chevron-down text-muted small ml-1"></i>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-right shadow-lg border-0" style="border-radius: 12px; min-width: 220px;">
                    <div class="px-3 py-2 border-bottom">
                        <div class="font-weight-bold text-dark">{{ auth()->user()?->name ?? 'Người dùng' }}</div>
                        <div class="small mt-1">
                            <span class="badge {{ auth()->user()?->isAdmin() ? 'badge-danger' : 'badge-primary' }}">
                                {{ auth()->user()?->roleLabel() ?? 'Nhân viên' }}
                            </span>
                        </div>
                    </div>
                    <a href="{{ route('employee.profile') }}" class="dropdown-item py-2">
                        <i class="fas fa-id-card mr-2 text-info"></i> Thông tin cá nhân của tôi
                    </a>
                    <a href="{{ route('employee.annual-records.index') }}" class="dropdown-item py-2">
                        <i class="fas fa-award mr-2 text-warning"></i> Thành tích của tôi
                    </a>
                    <a href="{{ route('profile.edit') }}" class="dropdown-item py-2">
                        <i class="fas fa-user-cog mr-2 text-primary"></i> Cài đặt tài khoản
                    </a>
                    <div class="dropdown-divider my-1"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item py-2 text-danger">
                            <i class="fas fa-sign-out-alt mr-2"></i> Đăng xuất
                        </button>
                    </form>
                </div>
            </li>
        </ul>
    </nav>

    {{-- Sidebar --}}
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="{{ url('/') }}" class="brand-link">
            <div class="brand-logo-icon">
                <i class="fas fa-hospital-user"></i>
            </div>
            <span class="brand-text">Hồ sơ cá nhân</span>
        </a>

        <div class="sidebar px-2">
            <nav class="mt-3">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                    @if (auth()->user()?->isAdmin())
                        <li class="nav-header text-uppercase text-muted font-weight-bold px-3 pt-2 pb-1" style="font-size: 11px; letter-spacing: 0.05em;">
                            Quản trị & Điều hành
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-chart-pie"></i>
                                <p>Tổng quan hệ thống</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.employees.index') }}" class="nav-link {{ request()->routeIs('admin.employees.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-users"></i>
                                <p>Quản lý người dùng</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.departments.index') }}" class="nav-link {{ request()->routeIs('admin.departments.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-sitemap"></i>
                                <p>Khoa / Phòng</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.annual-records.index') }}" class="nav-link {{ request()->routeIs('admin.annual-records.index', 'admin.annual-records.create', 'admin.annual-records.edit') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-award"></i>
                                <p>Thi đua – Khen thưởng</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.annual-records.tracking') }}" class="nav-link {{ request()->routeIs('admin.annual-records.tracking') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-medal"></i>
                                <p>Theo dõi đề xuất</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('department.overview') }}" class="nav-link {{ request()->routeIs('department.overview') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-hospital-user"></i>
                                <p>Xem toàn khoa</p>
                            </a>
                        </li>
                    @endif

                    <li class="nav-header text-uppercase text-muted font-weight-bold px-3 pt-3 pb-1" style="font-size: 11px; letter-spacing: 0.05em;">
                        Dành cho cá nhân
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('employee.profile') }}" class="nav-link {{ request()->routeIs('employee.profile*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-id-card"></i>
                            <p>Thông tin cá nhân</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('employee.annual-records.index') }}" class="nav-link {{ request()->routeIs('employee.annual-records.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-award"></i>
                            <p>Thành tích của tôi</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('department.overview') }}" class="nav-link {{ request()->routeIs('department.overview') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-hospital-user"></i>
                            <p>Xem toàn khoa</p>
                        </a>
                    </li>

                    <li class="nav-header text-uppercase text-muted font-weight-bold px-3 pt-3 pb-1" style="font-size: 11px; letter-spacing: 0.05em;">
                        Hệ thống
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('notifications.index') }}" class="nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-bell"></i>
                            <p>Thông báo</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user-cog"></i>
                            <p>Hồ sơ tài khoản</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    {{-- Content --}}
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <h1 class="m-0">{{ $title }}</h1>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                @if (session('status'))
                    <div class="alert alert-success d-flex align-items-center mb-3">
                        <i class="fas fa-check-circle fa-lg mr-2"></i>
                        <div>{{ session('status') }}</div>
                    </div>
                @endif

                @if (isset($errors) && $errors->has('file'))
                    <div class="alert alert-danger d-flex align-items-center mb-3">
                        <i class="fas fa-exclamation-triangle fa-lg mr-2"></i>
                        <div>{{ $errors->first('file') }}</div>
                    </div>
                @endif

                {{ $slot }}
            </div>
        </section>
    </div>

    <footer class="main-footer d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <strong>Hồ sơ cá nhân</strong> — Hệ thống Quản lý & Thi đua Khen thưởng
        </div>
        <div class="text-muted small">
            Phiên bản nâng cao 2.0
        </div>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
    $(function () {
        $('[data-toggle="tooltip"]').tooltip({
            boundary: 'window',
            trigger: 'hover'
        });
    });
</script>
@stack('scripts')
</body>
</html>
