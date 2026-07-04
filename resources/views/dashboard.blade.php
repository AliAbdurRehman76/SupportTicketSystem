@extends('layouts.app')

@section('content')

<div class="container">

<h1 class="mb-4 text-center">
Support Ticket System Dashboard
</h1>

<div class="row">

<div class="col-md-3 mb-4">
<div class="card bg-primary text-white">
<div class="card-body">
<h5>Total Parents</h5>
<h2>{{ $parents }}</h2>
</div>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="card bg-success text-white">
<div class="card-body">
<h5>Total Students</h5>
<h2>{{ $students }}</h2>
</div>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="card bg-warning text-dark">
<div class="card-body">
<h5>Total Departments</h5>
<h2>{{ $departments }}</h2>
</div>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="card bg-info text-white">
<div class="card-body">
<h5>Total Staff</h5>
<h2>{{ $staff }}</h2>
</div>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="card bg-danger text-white">
<div class="card-body">
<h5>Total Tickets</h5>
<h2>{{ $tickets }}</h2>
</div>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="card bg-secondary text-white">
<div class="card-body">
<h5>Assignments</h5>
<h2>{{ $assignments }}</h2>
</div>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="card bg-dark text-white">
<div class="card-body">
<h5>Messages</h5>
<h2>{{ $messages }}</h2>
</div>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="card bg-success text-white">
<div class="card-body">
<h5>Status History</h5>
<h2>{{ $history }}</h2>
</div>
</div>
</div>

<div class="col-md-6 mb-4">
<div class="card border-success">
<div class="card-body">
<h4>Open Tickets</h4>
<h2>{{ $openTickets }}</h2>
</div>
</div>
</div>

<div class="col-md-6 mb-4">
<div class="card border-danger">
<div class="card-body">
<h4>Closed Tickets</h4>
<h2>{{ $closedTickets }}</h2>
</div>
</div>
</div>

</div>

<hr>

<h3 class="mt-4 mb-3">Quick Navigation</h3>

<div class="row">

<div class="col-md-3 mb-3">
<a href="{{ route('parents.index') }}" class="btn btn-primary w-100">
Parents
</a>
</div>

<div class="col-md-3 mb-3">
<a href="{{ route('students.index') }}" class="btn btn-success w-100">
Students
</a>
</div>

<div class="col-md-3 mb-3">
<a href="{{ route('departments.index') }}" class="btn btn-warning w-100">
Departments
</a>
</div>

<div class="col-md-3 mb-3">
<a href="{{ route('staff.index') }}" class="btn btn-info w-100">
Staff
</a>
</div>

<div class="col-md-3 mb-3">
<a href="{{ route('tickets.index') }}" class="btn btn-danger w-100">
Tickets
</a>
</div>

<div class="col-md-3 mb-3">
<a href="{{ route('ticket-assignments.index') }}" class="btn btn-secondary w-100">
Assignments
</a>
</div>

<div class="col-md-3 mb-3">
<a href="{{ route('messages.index') }}" class="btn btn-dark w-100">
Messages
</a>
</div>

<div class="col-md-3 mb-3">
<a href="{{ route('status-histories.index') }}" class="btn btn-success w-100">
Status History
</a>
</div>

</div>

<hr>

<h3 class="mt-5 mb-3">
Recent Tickets
</h3>

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>ID</th>

<th>Title</th>

<th>Priority</th>

<th>Status</th>

<th>Department</th>

<th>Created Date</th>

</tr>

</thead>

<tbody>

@forelse($recentTickets as $ticket)

<tr>

<td>{{ $ticket->ticket_id }}</td>

<td>{{ $ticket->title }}</td>

<td>{{ $ticket->priority }}</td>

<td>{{ $ticket->status }}</td>

<td>{{ $ticket->department->department_name ?? 'N/A' }}</td>

<td>{{ $ticket->created_at }}</td>

</tr>

@empty

<tr>

<td colspan="6" class="text-center">

No Recent Tickets Found

</td>

</tr>

@endforelse

</tbody>

</table>

@endsection