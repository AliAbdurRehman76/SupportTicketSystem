<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\Department;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index()
    {
        $staff = Staff::with('department')->get();

        return view('staff.index', compact('staff'));
    }

    public function create()
    {
        $departments = Department::all();

        return view('staff.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'role' => 'required|max:100',
            'email' => 'required|email|unique:staff,email',
            'department_id' => 'required'
        ]);

        Staff::create($request->all());

        return redirect()->route('staff.index')
            ->with('success', 'Staff Added Successfully');
    }

    public function edit($id)
    {
        $staff = Staff::findOrFail($id);
        $departments = Department::all();

        return view('staff.edit', compact('staff', 'departments'));
    }

    public function update(Request $request, $id)
    {
        $staff = Staff::findOrFail($id);

        $request->validate([
            'name' => 'required|max:100',
            'role' => 'required|max:100',
            'email' => 'required|email|unique:staff,email,' . $id . ',staff_id',
            'department_id' => 'required'
        ]);

        $staff->update($request->all());

        return redirect()->route('staff.index')
            ->with('success', 'Staff Updated Successfully');
    }

    public function destroy($id)
    {
        Staff::destroy($id);

        return redirect()->route('staff.index')
            ->with('success', 'Staff Deleted Successfully');
    }
}