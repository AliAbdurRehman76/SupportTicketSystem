@extends('layouts.app')

@section('content')

<div class="container">

<h2 class="mb-4">Recent Tickets Report</h2>

<table class="table table-striped table-hover table-bordered">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Title</th>
<th>Status</th>
<th>Priority</th>
<th>Created At</th>

</tr>

</thead>

<tbody>

@foreach($tickets as $ticket)

<tr>

<td>{{ $ticket->ticket_id }}</td>

<td>{{ $ticket->title }}</td>

<td>{{ $ticket->status }}</td>

<td>{{ $ticket->priority }}</td>

<td>{{ $ticket->created_at }}</td>

</tr>

@endforeach

</tbody>

</table>

<button type="button" class="btn btn-primary shadow-sm" onclick="window.print();">
    🖨 Print Report
</button>

</div>

@endsection