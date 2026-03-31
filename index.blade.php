@extends('layout')

@section('content')

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="d-flex justify-content-between mb-3">
    <h2>Danh sách sinh viên</h2>
    <a href="{{ route('students.create') }}" class="btn btn-primary">+ Thêm</a>
</div>

<form method="GET" class="mb-3 d-flex">
    <input type="text" name="search" class="form-control me-2" placeholder="Tìm tên...">
    <button class="btn btn-outline-secondary">Tìm</button>
</form>

<table class="table table-bordered table-hover bg-white">
    <thead class="table-dark">
        <tr>
            <th>Tên</th>
            <th>Ngành</th>
            <th>Email</th>
            <th width="150">Hành động</th>
        </tr>
    </thead>

    <tbody>
        @foreach($students as $s)
        <tr>
            <td>{{ $s->name }}</td>
            <td>{{ $s->major }}</td>
            <td>{{ $s->email }}</td>
            <td>
                <a href="{{ route('students.edit', $s->id) }}" class="btn btn-warning btn-sm">Sửa</a>

                <form action="{{ route('students.destroy', $s->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Xóa?')" class="btn btn-danger btn-sm">Xóa</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="d-flex justify-content-center">
    {{ $students->links() }}
</div>

@endsection