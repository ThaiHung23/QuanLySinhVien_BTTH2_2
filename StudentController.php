<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::query();

        // tìm kiếm
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // sắp xếp
        $query->orderBy('name', 'asc');

        $students = $query->paginate(5);

        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        // validation
        $request->validate([
            'name' => 'required',
            'major' => 'required',
            'email' => 'required|email|unique:students'
        ]);

        Student::create($request->all());

        return redirect()->route('students.index');
    }

    public function edit($id)
{
    $student = Student::findOrFail($id);
    return view('students.edit', compact('student'));
}

public function update(Request $request, $id)
{
    $student = Student::findOrFail($id);

    $request->validate([
        'name' => 'required',
        'major' => 'required',
        'email' => 'required|email|unique:students,email,' . $id
    ]);

    $student->update($request->all());

    return redirect()->route('students.index')
        ->with('success', 'Cập nhật thành công!');
}
public function destroy($id)
{
    Student::destroy($id);

    return redirect()->route('students.index')
        ->with('success', 'Xóa thành công!');
}
}