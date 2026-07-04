<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\ParentModel;
use App\Models\Student;
use App\Models\Department;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with(['parent','student','department'])->get();

        return view('tickets.index',compact('tickets'));
    }

    public function create()
    {
        $parents = ParentModel::all();
        $students = Student::all();
        $departments = Department::all();

        return view('tickets.create',compact(
            'parents',
            'students',
            'departments'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required',
            'description'=>'required',
            'issue_type'=>'required',
            'priority'=>'required',
            'status'=>'required',
            'parent_id'=>'required',
            'student_id'=>'required',
            'department_id'=>'required'
        ]);

        Ticket::create([
            'title'=>$request->title,
            'description'=>$request->description,
            'issue_type'=>$request->issue_type,
            'priority'=>$request->priority,
            'status'=>$request->status,
            'created_date'=>now(),
            'closed_date'=>null,
            'parent_id'=>$request->parent_id,
            'student_id'=>$request->student_id,
            'department_id'=>$request->department_id
        ]);

        return redirect()->route('tickets.index')
            ->with('success','Ticket Created Successfully');
    }

    public function edit($id)
    {
        $ticket = Ticket::findOrFail($id);

        $parents = ParentModel::all();
        $students = Student::all();
        $departments = Department::all();

        return view('tickets.edit',compact(
            'ticket',
            'parents',
            'students',
            'departments'
        ));
    }

    public function update(Request $request,$id)
    {
        $ticket = Ticket::findOrFail($id);

        $ticket->update($request->all());

        return redirect()->route('tickets.index')
            ->with('success','Ticket Updated Successfully');
    }

    public function destroy($id)
    {
        Ticket::destroy($id);

        return redirect()->route('tickets.index')
            ->with('success','Ticket Deleted Successfully');
    }
}