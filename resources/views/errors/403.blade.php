@extends('layouts.shop', ['title' => 'Không có quyền'])
@section('content')
<div class="container py-5"><div class="state"><i class="bi bi-shield-lock" aria-hidden="true"></i><h1 class="h2">Bạn không có quyền vào trang này</h1><p>{{ $exception->getMessage() ?: 'Hãy đăng nhập bằng tài khoản phù hợp.' }}</p><a class="btn btn-primary" href="{{ route('home') }}">Về trang chủ</a></div></div>
@endsection
