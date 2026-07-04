<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\ParentModel;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('parent')->get();

        return view('students.index', compact('students'));
    }

    public function create()
    {
        $parents = ParentModel::all();

        return view('students.create', compact('parents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'class' => 'required',
            'section' => 'required',
            'roll_no' => 'required',
            'parent_id' => 'required'
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')
            ->with('success', 'Student Added Successfully');
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $parents = ParentModel::all();

        return view('students.edit', compact('student', 'parents'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'class' => 'required',
            'section' => 'required',
            'roll_no' => 'required',
            'parent_id' => 'required'
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')
            ->with('success', 'Student Updated Successfully');
    }

    public function destroy($id)
    {
        Student::destroy($id);

        return redirect()->route('students.index')
            ->with('success', 'Student Deleted Successfully');
    }
}