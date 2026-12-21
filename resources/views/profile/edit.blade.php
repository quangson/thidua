<x-adminlte-layout title="Hồ sơ tài khoản">
    <div class="row">
        {{-- Thông tin tài khoản --}}
        <div class="col-12 col-lg-6 mb-4">
            <div class="card card-outline card-primary h-100">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-user-circle text-primary mr-1"></i> Thông tin tài khoản
                    </h3>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-4">
                        Cập nhật thông tin cơ bản cho tài khoản của bạn.
                    </p>

                    @if (session('status') === 'profile-updated')
                        <div class="alert alert-success py-2 px-3 small mb-3">
                            <i class="fas fa-check-circle mr-1"></i> Đã cập nhật thông tin thành công!
                        </div>
                    @endif

                    <form method="post" action="{{ route('profile.update') }}">
                        @csrf
                        @method('patch')

                        <div class="form-group mb-3">
                            <label for="name" class="font-weight-bold text-muted small text-uppercase">Họ và tên</label>
                            <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
                            @error('name')
                                <span class="invalid-feedback d-block small">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="email" class="font-weight-bold text-muted small text-uppercase">Email</label>
                            <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $user->email) }}" required autocomplete="email">
                            @error('email')
                                <span class="invalid-feedback d-block small">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-muted small text-uppercase">Số CCCD (Tên đăng nhập)</label>
                            <input type="text" class="form-control bg-light" value="{{ $user->cccd ?? 'Chưa cập nhật' }}" readonly disabled>
                            <small class="text-muted">Số CCCD được dùng làm mã định danh và tên đăng nhập.</small>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold text-muted small text-uppercase">Vai trò</label>
                            <div>
                                <span class="badge {{ $user->isAdmin() ? 'badge-danger' : 'badge-primary' }} px-3 py-1 font-weight-bold">
                                    {{ $user->isAdmin() ? 'Quản trị viên' : 'Nhân viên' }}
                                </span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Lưu thông tin
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Đổi mật khẩu --}}
        <div class="col-12 col-lg-6 mb-4">
            <div class="card card-outline card-warning h-100">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-key text-warning mr-1"></i> Đổi mật khẩu
                    </h3>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-4">
                        Để bảo vệ tài khoản, hãy sử dụng mật khẩu mạnh kết hợp chữ hoa, chữ thường và số.
                    </p>

                    @if (session('status') === 'password-updated')
                        <div class="alert alert-success py-2 px-3 small mb-3">
                            <i class="fas fa-check-circle mr-1"></i> Mật khẩu đã được thay đổi thành công!
                        </div>
                    @endif

                    <form method="post" action="{{ route('password.update') }}">
                        @csrf
                        @method('put')

                        <div class="form-group mb-3">
                            <label for="current_password" class="font-weight-bold text-muted small text-uppercase">Mật khẩu hiện tại</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light border-right-0 text-muted"><i class="fas fa-lock"></i></span>
                                </div>
                                <input id="current_password" name="current_password" type="password"
                                       class="form-control border-left-0 @error('current_password', 'updatePassword') is-invalid @enderror"
                                       autocomplete="current-password" placeholder="Nhập mật khẩu hiện tại">
                            </div>
                            @error('current_password', 'updatePassword')
                                <span class="invalid-feedback d-block small mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="password" class="font-weight-bold text-muted small text-uppercase">Mật khẩu mới</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light border-right-0 text-muted"><i class="fas fa-key"></i></span>
                                </div>
                                <input id="password" name="password" type="password"
                                       class="form-control border-left-0 @error('password', 'updatePassword') is-invalid @enderror"
                                       autocomplete="new-password" placeholder="Nhập mật khẩu mới">
                            </div>
                            @error('password', 'updatePassword')
                                <span class="invalid-feedback d-block small mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-4">
                            <label for="password_confirmation" class="font-weight-bold text-muted small text-uppercase">Xác nhận mật khẩu mới</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light border-right-0 text-muted"><i class="fas fa-check-double"></i></span>
                                </div>
                                <input id="password_confirmation" name="password_confirmation" type="password"
                                       class="form-control border-left-0"
                                       autocomplete="new-password" placeholder="Nhập lại mật khẩu mới">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-warning font-weight-bold">
                            <i class="fas fa-shield-alt mr-1"></i> Cập nhật mật khẩu
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-adminlte-layout>
