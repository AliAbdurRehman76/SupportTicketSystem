@extends('layouts.app')

@section('content')

<h2 class="mb-4">Messages</h2>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<a href="{{ route('messages.create') }}" class="btn btn-primary mb-3">
    Add Message
</a>

<table class="table table-bordered table-striped">

<thead class="table-dark">
<tr>
    <th>ID</th>
    <th>Ticket</th>
    <th>Sender</th>
    <th>Message</th>
    <th>Sent Time</th>
    <th width="220">Action</th>
</tr>
</thead>

<tbody>

@forelse($messages as $message)

<tr>

<td>{{ $message->message_id }}</td>

<td>{{ $message->ticket->title ?? '' }}</td>

<td>{{ $message->sender_type }}</td>

<td>{{ $message->message_text }}</td>

<td>{{ $message->sent_time }}</td>

<td>

<a href="{{ route('messages.edit',$message->message_id) }}"
class="btn btn-warning btn-sm">

Edit

</a>

<form
action="{{ route('messages.destroy',$message->message_id) }}"
method="POST"
style="display:inline;">

@csrf
@method('DELETE')

<button
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this message?')">

Delete

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="6" class="text-center">

No Messages Found

</td>

</tr>

@endforelse

</tbody>

</table>

@endsection