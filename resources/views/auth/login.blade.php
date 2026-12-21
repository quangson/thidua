<x-adminlte-guest title="Đăng nhập hệ thống">
    @if (session('status'))
        <div class="alert alert-success d-flex align-items-center mb-3">
            <i class="fas fa-check-circle mr-2"></i>
            <div>{{ session('status') }}</div>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group mb-3">
            <label for="cccd" class="small font-weight-bold text-muted text-uppercase">Số CCCD (12 chữ số)</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-light border-right-0 text-muted" style="border-radius: 10px 0 0 10px;">
                        <i class="fas fa-id-card"></i>
                    </span>
                </div>
                <input id="cccd" type="text" name="cccd" value="{{ old('cccd') }}"
                       maxlength="12" inputmode="numeric" pattern="\d{12}"
                       class="form-control border-left-0 @error('cccd') is-invalid @enderror"
                       style="border-radius: 0 10px 10px 0;"
                       placeholder="Nhập 12 số CCCD" required autofocus autocomplete="username">
            </div>
            @error('cccd') 
                <span class="invalid-feedback d-block small mt-1 font-weight-bold">{{ $message }}</span> 
            @enderror
        </div>

        <div class="form-group mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <label for="password" class="small font-weight-bold text-muted text-uppercase mb-0">Mật khẩu</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="small text-primary font-weight-bold">Quên mật khẩu?</a>
                @endif
            </div>
            <div class="input-group mt-1">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-light border-right-0 text-muted" style="border-radius: 10px 0 0 10px;">
                        <i class="fas fa-lock"></i>
                    </span>
                </div>
                <input id="password" type="password" name="password"
                       class="form-control border-left-0 @error('password') is-invalid @enderror"
                       style="border-radius: 0 10px 10px 0;"
                       placeholder="Nhập mật khẩu" required autocomplete="current-password">
            </div>
            @error('password') 
                <span class="invalid-feedback d-block small mt-1 font-weight-bold">{{ $message }}</span> 
            @enderror
        </div>

        <div class="form-group mb-4">
            <div class="custom-control custom-checkbox">
                <input type="checkbox" class="custom-control-input" id="remember" name="remember">
                <label class="custom-control-label small text-secondary cursor-pointer" for="remember">
                    Ghi nhớ đăng nhập trên thiết bị này
                </label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block py-2 font-weight-bold" style="font-size: 1rem; border-radius: 10px;">
            <span>Đăng nhập</span>
            <i class="fas fa-arrow-right ml-2"></i>
        </button>
    </form>
</x-adminlte-guest>
