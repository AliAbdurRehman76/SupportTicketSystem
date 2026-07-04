@extends('layouts.app')

@section('content')

<h2>Edit Message</h2>

<form action="{{ route('messages.update',$message->message_id) }}" method="POST">

@csrf
@method('PUT')

<div class="mb-3">

<label>Ticket</label>

<select name="ticket_id" class="form-control" required>

@foreach($tickets as $ticket)

<option
value="{{ $ticket->ticket_id }}"
{{ $message->ticket_id == $ticket->ticket_id ? 'selected' : '' }}>

{{ $ticket->title }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Sender Type</label>

<select name="sender_type" class="form-control">

<option value="Parent"
{{ $message->sender_type=='Parent' ? 'selected' : '' }}>

Parent

</option>

<option value="Staff"
{{ $message->sender_type=='Staff' ? 'selected' : '' }}>

Staff

</option>

</select>

</div>

<div class="mb-3">

<label>Message</label>

<textarea
name="message_text"
class="form-control"
rows="5"
required>{{ $message->message_text }}</textarea>

</div>

<button class="btn btn-primary">

Update Message

</button>

<a href="{{ route('messages.index') }}"
class="btn btn-secondary">

Back

</a>

</form>

@endsection