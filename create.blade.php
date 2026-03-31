@extends('layout')

@section('content')

<h2 class="mb-4">Thêm sinh viên</h2>

@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $e)
            <li>{{ $e }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ route('students.store') }}" class="card p-4 shadow-sm bg-white">
    @csrf

    <div class="mb-3">
        <label>Tên</label>
        <input type="text" name="name" value="{{ old('name') }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Ngành</label>
        <input type="text" name="major" value="{{ old('major') }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" class="form-control">
    </div>

    <button class="btn btn-success">Lưu</button>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Quay lại</a>
</form>

@endsection