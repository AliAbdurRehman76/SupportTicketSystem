@extends('layouts.app')

@section('content')

<h2 class="mb-4">Ticket Assignments</h2>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<a href="{{ route('ticket-assignments.create') }}" class="btn btn-primary mb-3">
    Assign Ticket
</a>

<table class="table table-bordered table-striped">

<thead class="table-dark">
<tr>
    <th>ID</th>
    <th>Ticket</th>
    <th>Staff</th>
    <th>Assigned Date</th>
    <th width="220">Action</th>
</tr>
</thead>

<tbody>

@forelse($assignments as $assignment)

<tr>

<td>{{ $assignment->assignment_id }}</td>

<td>{{ $assignment->ticket->title ?? '' }}</td>

<td>{{ $assignment->staff->name ?? '' }}</td>

<td>{{ $assignment->assigned_date }}</td>

<td>

<a href="{{ route('ticket-assignments.edit',$assignment->assignment_id) }}"
class="btn btn-warning btn-sm">

Edit

</a>

<form
action="{{ route('ticket-assignments.destroy',$assignment->assignment_id) }}"
method="POST"
style="display:inline;">

@csrf
@method('DELETE')

<button
class="btn btn-danger btn-sm"
onclick="return confirm('Delete Assignment?')">

Delete

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="5" class="text-center">

No Assignments Found

</td>

</tr>

@endforelse

</tbody>

</table>

@endsection