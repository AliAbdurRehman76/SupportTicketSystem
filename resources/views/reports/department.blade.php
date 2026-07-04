@extends('layouts.app')

@section('content')

<div class="container">

<h2 class="mb-4">Department Wise Ticket Report</h2>

<table class="table table-striped table-hover table-bordered">

<thead class="table-dark">

<tr>
    <th>Department</th>
    <th>Total Tickets</th>
</tr>

</thead>

<tbody>

@foreach($departments as $department)

<tr>

<td>{{ $department->department_name }}</td>

<td>{{ $department->tickets->count() }}</td>

</tr>

@endforeach

</tbody>

</table>

<a href="#" onclick="window.print()" class="btn btn-primary shadow-sm">

Print Report

</a>

</div>

@endsection