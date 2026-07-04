<?php

namespace App\Http\Controllers;

use App\Models\StatusHistory;
use App\Models\Ticket;
use Illuminate\Http\Request;

class StatusHistoryController extends Controller
{
    public function index()
    {
        $histories = StatusHistory::with('ticket')->get();

        return view('status_histories.index', compact('histories'));
    }

    public function create()
    {
        $tickets = Ticket::all();

        return view('status_histories.create', compact('tickets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ticket_id' => 'required',
            'old_status' => 'required',
            'new_status' => 'required'
        ]);

        StatusHistory::create([
            'ticket_id' => $request->ticket_id,
            'old_status' => $request->old_status,
            'new_status' => $request->new_status,
            'changed_date' => now()
        ]);

        return redirect()->route('status-histories.index')
            ->with('success', 'Status History Added Successfully');
    }

    public function edit($id)
    {
        $history = StatusHistory::findOrFail($id);

        $tickets = Ticket::all();

        return view('status_histories.edit',
            compact('history', 'tickets'));
    }

    public function update(Request $request, $id)
    {
        $history = StatusHistory::findOrFail($id);

        $history->update([
            'ticket_id' => $request->ticket_id,
            'old_status' => $request->old_status,
            'new_status' => $request->new_status
        ]);

        return redirect()->route('status-histories.index')
            ->with('success', 'Status History Updated Successfully');
    }

    public function destroy($id)
    {
        StatusHistory::destroy($id);

        return redirect()->route('status-histories.index')
            ->with('success', 'Status History Deleted Successfully');
    }
}