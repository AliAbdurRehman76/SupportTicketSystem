<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::all();
        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        return view('departments.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'department_name' => 'required|max:100',
            'email' => 'required|email'
        ]);

        Department::create($request->all());

        return redirect()->route('departments.index')
            ->with('success', 'Department Added Successfully');
    }

    public function edit($id)
    {
        $department = Department::findOrFail($id);
        return view('departments.edit', compact('department'));
    }

    public function update(Request $request, $id)
    {
        $department = Department::findOrFail($id);

        $request->validate([
            'department_name' => 'required|max:100',
            'email' => 'required|email'
        ]);

        $department->update($request->all());

        return redirect()->route('departments.index')
            ->with('success', 'Department Updated Successfully');
    }

    public function destroy($id)
    {
        Department::destroy($id);

        return redirect()->route('departments.index')
            ->with('success', 'Department Deleted Successfully');
    }
}