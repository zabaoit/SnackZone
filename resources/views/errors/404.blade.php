@extends('layouts.shop', ['title' => 'Không tìm thấy trang'])
@section('content')
<div class="container py-5"><div class="state"><i class="bi bi-signpost-split" aria-hidden="true"></i><h1 class="h2">Không tìm thấy trang</h1><p>Món hoặc trang bạn tìm có thể đã ngừng bán hoặc đổi đường dẫn.</p><a class="btn btn-primary" href="{{ route('shop.index') }}">Xem các món</a></div></div>
@endsection
