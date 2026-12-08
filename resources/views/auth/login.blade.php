@extends('layouts.shop', ['title' => 'Đăng nhập'])
@section('content')
<div class="container auth-wrap">
  <div class="auth-card">
    <h1>Đăng nhập</h1>
    <p class="text-muted mb-0">Chưa có tài khoản? <a href="{{ route('register') }}">Đăng ký thành viên</a></p>
    <form class="form-grid" action="{{ route('login') }}" method="post" novalidate>
      @csrf
      <div>
        <label class="form-label" for="email">Email</label>
        <input class="form-control @error('email') is-invalid @enderror" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div>
        <label class="form-label" for="password">Mật khẩu</label>
        <div class="pw-field">
          <input class="form-control @error('password') is-invalid @enderror" id="password" type="password" name="password" autocomplete="current-password" required>
          <button type="button" class="btn btn-ghost" data-toggle-password aria-label="Hiện mật khẩu" aria-pressed="false"><i class="bi bi-eye"></i></button>
        </div>
        @error('password')<div class="field-error">{{ $message }}</div>@enderror
      </div>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
        <label class="form-check-label" for="remember">Ghi nhớ đăng nhập trên máy này</label>
      </div>
      <button class="btn btn-primary btn-lg w-100" type="submit">Đăng nhập</button>
    </form>
  </div>
</div>
@endsection
