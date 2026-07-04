@extends('layouts.app')

@section('content')

<h2>Edit Ticket Assignment</h2>

<form action="{{ route('ticket-assignments.update',$assignment->assignment_id) }}" method="POST">

@csrf
@method('PUT')

<div class="mb-3">

<label>Ticket</label>

<select
name="ticket_id"
class="form-control"
required>

@foreach($tickets as $ticket)

<option
value="{{ $ticket->ticket_id }}"
{{ $assignment->ticket_id == $ticket->ticket_id ? 'selected' : '' }}>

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

@foreach($staff as $employee)

<option
value="{{ $employee->staff_id }}"
{{ $assignment->staff_id == $employee->staff_id ? 'selected' : '' }}>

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
value="{{ $assignment->assigned_date }}"
required>

</div>

<button class="btn btn-primary">

Update Assignment

</button>

<a href="{{ route('ticket-assignments.index') }}"
class="btn btn-secondary">

Back

</a>

</form>

@endsection