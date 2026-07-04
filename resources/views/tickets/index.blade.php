@extends('layouts.app')

@section('content')

<h2 class="mb-4">Ticket List</h2>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<a href="{{ route('tickets.create') }}" class="btn btn-primary mb-3">
    Add Ticket
</a>

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Parent</th>
    <th>Student</th>
    <th>Department</th>
    <th>Priority</th>
    <th>Status</th>
    <th width="220">Action</th>
</tr>

</thead>

<tbody>

@forelse($tickets as $ticket)

<tr>

<td>{{ $ticket->ticket_id }}</td>

<td>{{ $ticket->title }}</td>

<td>{{ $ticket->parent->name ?? '' }}</td>

<td>{{ $ticket->student->name ?? '' }}</td>

<td>{{ $ticket->department->department_name ?? '' }}</td>

<td>{{ $ticket->priority }}</td>

<td>{{ $ticket->status }}</td>

<td>

<a href="{{ route('tickets.edit',$ticket->ticket_id) }}"
class="btn btn-warning btn-sm">

Edit

</a>

<form
action="{{ route('tickets.destroy',$ticket->ticket_id) }}"
method="POST"
style="display:inline;">

@csrf
@method('DELETE')

<button
class="btn btn-danger btn-sm"
onclick="return confirm('Delete Ticket?')">

Delete

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="8" class="text-center">

No Tickets Found

</td>

</tr>

@endforelse

</tbody>

</table>

@endsection