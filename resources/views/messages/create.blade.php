@extends('layouts.app')

@section('content')

<h2>Add Message</h2>

<form action="{{ route('messages.store') }}" method="POST">

@csrf

<div class="mb-3">

<label>Ticket</label>

<select name="ticket_id" class="form-control" required>

<option value="">Select Ticket</option>

@foreach($tickets as $ticket)

<option value="{{ $ticket->ticket_id }}">

{{ $ticket->title }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Sender Type</label>

<select name="sender_type" class="form-control" required>

<option value="">Select Sender</option>

<option value="Parent">Parent</option>

<option value="Staff">Staff</option>

</select>

</div>

<div class="mb-3">

<label>Message</label>

<textarea
name="message_text"
class="form-control"
rows="5"
required></textarea>

</div>

<button class="btn btn-success">

Save Message

</button>

<a href="{{ route('messages.index') }}"
class="btn btn-secondary">

Back

</a>

</form>

@endsection