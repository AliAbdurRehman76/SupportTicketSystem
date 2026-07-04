@extends('layouts.app')

@section('content')

<h2>Add Status History</h2>

<form action="{{ route('status-histories.store') }}" method="POST">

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

<label>Old Status</label>

<select name="old_status" class="form-control" required>

<option value="">Select</option>
<option>Open</option>
<option>In Progress</option>
<option>Resolved</option>
<option>Closed</option>

</select>

</div>

<div class="mb-3">

<label>New Status</label>

<select name="new_status" class="form-control" required>

<option value="">Select</option>
<option>Open</option>
<option>In Progress</option>
<option>Resolved</option>
<option>Closed</option>

</select>

</div>

<button class="btn btn-success">

Save Status History

</button>

<a href="{{ route('status-histories.index') }}"
class="btn btn-secondary">

Back

</a>

</form>

@endsection