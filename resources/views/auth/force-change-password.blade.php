<x-adminlte-guest title="Đổi mật khẩu lần đầu">
    <div class="alert alert-info py-2 px-3 small mb-3" style="border-radius: 10px;">
        <i class="fas fa-shield-alt mr-1"></i>
        Đây là lần đăng nhập đầu tiên với mật khẩu mặc định. Vui lòng tạo mật khẩu mới để bảo vệ tài khoản của bạn.
    </div>

    <form method="POST" action="{{ route('password.force-change.update') }}">
        @csrf
        @method('PUT')

        <div class="form-group mb-3">
            <label for="password" class="small font-weight-bold text-muted text-uppercase">Mật khẩu mới</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-light border-right-0 text-muted" style="border-radius: 10px 0 0 10px;">
                        <i class="fas fa-lock"></i>
                    </span>
                </div>
                <input id="password" type="password" name="password"
                       class="form-control border-left-0 @error('password') is-invalid @enderror"
                       style="border-radius: 0 10px 10px 0;"
                       placeholder="Nhập mật khẩu mới" required autofocus autocomplete="new-password">
            </div>
            @error('password') 
                <span class="invalid-feedback d-block small mt-1 font-weight-bold">{{ $message }}</span> 
            @enderror
        </div>

        <div class="form-group mb-4">
            <label for="password_confirmation" class="small font-weight-bold text-muted text-uppercase">Xác nhận mật khẩu</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-light border-right-0 text-muted" style="border-radius: 10px 0 0 10px;">
                        <i class="fas fa-check-double"></i>
                    </span>
                </div>
                <input id="password_confirmation" type="password" name="password_confirmation"
                       class="form-control border-left-0"
                       style="border-radius: 0 10px 10px 0;"
                       placeholder="Nhập lại mật khẩu mới" required autocomplete="new-password">
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block py-2 font-weight-bold" style="border-radius: 10px;">
            <span>Lưu mật khẩu và Tiếp tục</span>
            <i class="fas fa-arrow-right ml-2"></i>
        </button>
    </form>
</x-adminlte-guest>
