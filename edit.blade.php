@extends('layout')

@section('content')

<h2 class="mb-4">Sửa sinh viên</h2>

@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $e)
            <li>{{ $e }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ route('students.update', $student->id) }}" class="card p-4 shadow-sm bg-white">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Tên</label>
        <input type="text" name="name" value="{{ $student->name }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Ngành</label>
        <input type="text" name="major" value="{{ $student->major }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" value="{{ $student->email }}" class="form-control">
    </div>

    <button class="btn btn-primary">Cập nhật</button>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Quay lại</a>
</form>

@endsection