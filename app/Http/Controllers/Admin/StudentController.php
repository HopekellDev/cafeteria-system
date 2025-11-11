<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = User::latest()->paginate(15);
        return view('admin.students.index', compact('students'));
    }

    public function edit($id)
    {
        $student = User::findOrFail($id);
        return view('admin.students.edit', compact('student'));
    }

    public function update(Request $request, $id)
{
    $student = User::findOrFail($id);

    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $student->id,
        'matric_no' => 'nullable|string|max:255|unique:users,matric_no,' . $student->id,
        'course' => 'nullable|string|max:255',
        'level' => 'nullable|string|max:255',
    ]);

    // Explicit boolean assignment
    $data['on_campus'] = $request->has('on_campus') ? 1 : 0;
    // return $data;
    $student->update($data);

    return back()
        ->with('success', 'Student record updated successfully.');
}

    public function destroy(User $manage_student)
    {
        $manage_student->delete();
        return back()->with('success', 'Student removed.');
    }
}
