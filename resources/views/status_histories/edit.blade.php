@extends('layouts.app')

@section('content')

<h2>Edit Status History</h2>

<form action="{{ route('status-histories.update',$history->history_id) }}" method="POST">

@csrf
@method('PUT')

<div class="mb-3">

<label>Ticket</label>

<select name="ticket_id" class="form-control" required>

@foreach($tickets as $ticket)

<option
value="{{ $ticket->ticket_id }}"
{{ $history->ticket_id == $ticket->ticket_id ? 'selected' : '' }}>

{{ $ticket->title }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Old Status</label>

<select name="old_status" class="form-control">

<option value="Open" {{ $history->old_status=='Open' ? 'selected':'' }}>Open</option>

<option value="In Progress" {{ $history->old_status=='In Progress' ? 'selected':'' }}>In Progress</option>

<option value="Resolved" {{ $history->old_status=='Resolved' ? 'selected':'' }}>Resolved</option>

<option value="Closed" {{ $history->old_status=='Closed' ? 'selected':'' }}>Closed</option>

</select>

</div>

<div class="mb-3">

<label>New Status</label>

<select name="new_status" class="form-control">

<option value="Open" {{ $history->new_status=='Open' ? 'selected':'' }}>Open</option>

<option value="In Progress" {{ $history->new_status=='In Progress' ? 'selected':'' }}>In Progress</option>

<option value="Resolved" {{ $history->new_status=='Resolved' ? 'selected':'' }}>Resolved</option>

<option value="Closed" {{ $history->new_status=='Closed' ? 'selected':'' }}>Closed</option>

</select>

</div>

<button class="btn btn-primary">

Update Status History

</button>

<a href="{{ route('status-histories.index') }}"
class="btn btn-secondary">

Back

</a>

</form>

@endsection