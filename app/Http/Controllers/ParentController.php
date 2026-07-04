<?php

namespace App\Http\Controllers;

use App\Models\ParentModel;
use Illuminate\Http\Request;

class ParentController extends Controller
{
    // Display all parents
    public function index()
    {
        $parents = ParentModel::all();
        return view('parents.index', compact('parents'));
    }

    // Show create form
    public function create()
    {
        return view('parents.create');
    }

    // Store parent
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|unique:parents,email',
            'phone' => 'required|max:20',
            'address' => 'required'
        ]);

        ParentModel::create($request->all());

        return redirect()->route('parents.index')
            ->with('success', 'Parent Added Successfully');
    }

    // Show edit form
    public function edit($id)
    {
        $parent = ParentModel::findOrFail($id);

        return view('parents.edit', compact('parent'));
    }

    // Update parent
    public function update(Request $request, $id)
    {
        $parent = ParentModel::findOrFail($id);

        $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|unique:parents,email,' . $id . ',parent_id',
            'phone' => 'required|max:20',
            'address' => 'required'
        ]);

        $parent->update($request->all());

        return redirect()->route('parents.index')
            ->with('success', 'Parent Updated Successfully');
    }

    // Delete parent
    public function destroy($id)
    {
        ParentModel::destroy($id);

        return redirect()->route('parents.index')
            ->with('success', 'Parent Deleted Successfully');
    }
}