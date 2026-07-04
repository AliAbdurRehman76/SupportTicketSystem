<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Ticket;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        $messages = Message::with('ticket')->get();

        return view('messages.index', compact('messages'));
    }

    public function create()
    {
        $tickets = Ticket::all();

        return view('messages.create', compact('tickets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ticket_id' => 'required',
            'sender_type' => 'required',
            'message_text' => 'required'
        ]);

        Message::create([
            'ticket_id' => $request->ticket_id,
            'sender_type' => $request->sender_type,
            'message_text' => $request->message_text,
            'sent_time' => now()
        ]);

        return redirect()->route('messages.index')
            ->with('success', 'Message Added Successfully');
    }

    public function edit($id)
    {
        $message = Message::findOrFail($id);

        $tickets = Ticket::all();

        return view('messages.edit',
            compact('message', 'tickets'));
    }

    public function update(Request $request, $id)
    {
        $message = Message::findOrFail($id);

        $message->update([
            'ticket_id' => $request->ticket_id,
            'sender_type' => $request->sender_type,
            'message_text' => $request->message_text
        ]);

        return redirect()->route('messages.index')
            ->with('success', 'Message Updated Successfully');
    }

    public function destroy($id)
    {
        Message::destroy($id);

        return redirect()->route('messages.index')
            ->with('success', 'Message Deleted Successfully');
    }
}