@extends('user_layout')

@section('about')
<div class="container" style="max-width: 600px; margin: 50px auto;">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h2>Thông Tin Sinh Viên</h2>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label class="fw-bold text-muted">Họ và Tên:</label>
                <p class="fs-5">{{ $name }}</p>
            </div>
            <hr>
            <div class="mb-3">
                <label class="fw-bold text-muted">Mã Số Sinh Viên:</label>
                <p class="fs-5">{{ $studentId }}</p>
            </div>
            <hr>
            <div class="mb-3">
                <label class="fw-bold text-muted">Lớp:</label>
                <p class="fs-5">{{ $class }}</p>
            </div>
            <hr>
            <div class="mb-3">
                <label class="fw-bold text-muted">Trường:</label>
                <p class="fs-5">{{ $university }}</p>
            </div>
        </div>
    </div>

    <div class="mt-4 text-center">
        <a href="/" class="btn btn-secondary">Quay lại</a>
    </div>
</div>

<style>
    .card {
        border: none;
        border-radius: 10px;
    }
    .card-header {
        border-radius: 10px 10px 0 0;
    }
</style>
@endsection
