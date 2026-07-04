<?php

namespace App\Http\Controllers;

use App\Models\TicketAssignment;
use App\Models\Ticket;
use App\Models\Staff;
use Illuminate\Http\Request;

class TicketAssignmentController extends Controller
{
    public function index()
    {
        $assignments = TicketAssignment::with(['ticket','staff'])->get();

        return view('ticket_assignments.index', compact('assignments'));
    }

    public function create()
    {
        $tickets = Ticket::all();
        $staff = Staff::all();

        return view('ticket_assignments.create', compact('tickets','staff'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ticket_id' => 'required',
            'staff_id' => 'required',
            'assigned_date' => 'required'
        ]);

        TicketAssignment::create($request->all());

        return redirect()->route('ticket-assignments.index')
            ->with('success','Assignment Created Successfully');
    }

    public function edit($id)
    {
        $assignment = TicketAssignment::findOrFail($id);

        $tickets = Ticket::all();
        $staff = Staff::all();

        return view('ticket_assignments.edit',
            compact('assignment','tickets','staff'));
    }

    public function update(Request $request,$id)
    {
        $assignment = TicketAssignment::findOrFail($id);

        $assignment->update($request->all());

        return redirect()->route('ticket-assignments.index')
            ->with('success','Assignment Updated Successfully');
    }

    public function destroy($id)
    {
        TicketAssignment::destroy($id);

        return redirect()->route('ticket-assignments.index')
            ->with('success','Assignment Deleted Successfully');
    }
}