@extends('layouts.app')

@section('content')

<h2>Assign Ticket</h2>

<form action="{{ route('ticket-assignments.store') }}" method="POST">

@csrf

<div class="mb-3">

<label>Ticket</label>

<select
name="ticket_id"
class="form-control"
required>

<option value="">Select Ticket</option>

@foreach($tickets as $ticket)

<option value="{{ $ticket->ticket_id }}">

{{ $ticket->title }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Staff</label>

<select
name="staff_id"
class="form-control"
required>

<option value="">Select Staff</option>

@foreach($staff as $employee)

<option value="{{ $employee->staff_id }}">

{{ $employee->name }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Assigned Date</label>

<input
type="date"
name="assigned_date"
class="form-control"
required>

</div>

<button class="btn btn-success">

Save Assignment

</button>

<a href="{{ route('ticket-assignments.index') }}"
class="btn btn-secondary">

Back

</a>

</form>

@endsection