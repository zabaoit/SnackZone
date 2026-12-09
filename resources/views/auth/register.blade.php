@extends('layouts.shop', ['title' => 'Đăng ký'])
@section('content')
<div class="container auth-wrap">
  <div class="auth-card">
    <h1>Tạo tài khoản</h1>
    <p class="text-muted mb-0">Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập</a></p>
    <form class="form-grid" action="{{ route('register') }}" method="post" novalidate>
      @csrf
      <div>
        <label class="form-label" for="full_name">Họ và tên</label>
        <input class="form-control @error('full_name') is-invalid @enderror" id="full_name" name="full_name" value="{{ old('full_name') }}" autocomplete="name" required autofocus>
        @error('full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div>
        <label class="form-label" for="email">Email</label>
        <input class="form-control @error('email') is-invalid @enderror" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div>
        <label class="form-label" for="phone">Số điện thoại <span class="text-muted fw-normal">(không bắt buộc)</span></label>
        <input class="form-control mono @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" type="tel" inputmode="numeric" maxlength="12" pattern="0[35789][0-9]{8}" data-phone autocomplete="tel" placeholder="0901234567" aria-describedby="phone-error">
        <div class="invalid-feedback" id="phone-error">@error('phone'){{ $message }}@enderror</div>
      </div>
      <div>
        <label class="form-label" for="password">Mật khẩu</label>
        <div class="pw-field">
          <input class="form-control @error('password') is-invalid @enderror" id="password" type="password" name="password" autocomplete="new-password" aria-describedby="pw-hint" required>
          <button type="button" class="btn btn-ghost" data-toggle-password aria-label="Hiện mật khẩu" aria-pressed="false"><i class="bi bi-eye"></i></button>
        </div>
        <div class="form-text" id="pw-hint">Ít nhất 8 ký tự, gồm cả chữ và số.</div>
        @error('password')<div class="field-error">{{ $message }}</div>@enderror
      </div>
      <div>
        <label class="form-label" for="password_confirmation">Nhập lại mật khẩu</label>
        <input class="form-control" id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
      </div>
      <button class="btn btn-primary btn-lg w-100" type="submit">Tạo tài khoản</button>
    </form>
  </div>
</div>
@endsection
