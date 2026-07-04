@extends('layouts.app')

@section('content')

<div class="container">

<h2 class="mb-4">Staff Assignment Report</h2>

<table class="table table-striped table-hover table-bordered">

<thead class="table-dark">

<tr>

<th>Staff</th>
<th>Ticket</th>
<th>Assigned Date</th>

</tr>

</thead>

<tbody>

@foreach($assignments as $assignment)

<tr>

<td>{{ $assignment->staff->staff_name }}</td>

<td>{{ $assignment->ticket->title }}</td>

<td>{{ $assignment->assigned_date }}</td>

</tr>

@endforeach

</tbody>

</table>

<button onclick="window.print()" class="btn btn-primary shadow-sm">

Print Report

</button>

</div>

@endsection