<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Staff;
use App\Models\Ticket;
use App\Models\TicketAssignment;

class ReportController extends Controller
{
    // Department Wise Report
    public function department()
    {
        $departments = Department::with('tickets')->get();

        return view('reports.department', compact('departments'));
    }

    // Ticket Status Report
    public function status()
    {
        $tickets = Ticket::all();

        return view('reports.status', compact('tickets'));
    }

    // Staff Assignment Report
    public function staff()
    {
        $assignments = TicketAssignment::with(['staff','ticket'])->get();

        return view('reports.staff', compact('assignments'));
    }

    // Recent Tickets Report
    public function recent()
    {
        $tickets = Ticket::latest()->take(10)->get();

        return view('reports.recent', compact('tickets'));
    }
}