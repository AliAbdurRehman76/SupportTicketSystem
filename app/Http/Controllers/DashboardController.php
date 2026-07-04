<?php

namespace App\Http\Controllers;

use App\Models\ParentModel;
use App\Models\Student;
use App\Models\Department;
use App\Models\Staff;
use App\Models\Ticket;
use App\Models\TicketAssignment;
use App\Models\Message;
use App\Models\StatusHistory;

class DashboardController extends Controller
{
    public function index()
    {
        $parents = ParentModel::count();

        $students = Student::count();

        $departments = Department::count();

        $staff = Staff::count();

        $tickets = Ticket::count();

        $assignments = TicketAssignment::count();

        $messages = Message::count();

        $history = StatusHistory::count();

        $openTickets = Ticket::where('status','Open')->count();

        $closedTickets = Ticket::where('status','Closed')->count();

        $recentTickets = Ticket::with('department')
                ->latest()
                ->take(5)
                ->get();

        return view('dashboard', compact(
            'parents',
            'students',
            'departments',
            'staff',
            'tickets',
            'assignments',
            'messages',
            'history',
            'openTickets',
            'closedTickets',
            'recentTickets'
        ));
    }
}