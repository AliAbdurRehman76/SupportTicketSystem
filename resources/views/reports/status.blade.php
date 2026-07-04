@extends('layouts.app')

@section('content')

<div class="container">

<h2 class="mb-4">Ticket Status Report</h2>

<table class="table table-striped table-hover table-bordered">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Title</th>
<th>Status</th>
<th>Priority</th>

</tr>

</thead>

<tbody>

@foreach($tickets as $ticket)

<tr>

<td>{{ $ticket->ticket_id }}</td>

<td>{{ $ticket->title }}</td>

<td>{{ $ticket->status }}</td>

<td>{{ $ticket->priority }}</td>

</tr>

@endforeach

</tbody>

</table>

<button type="button" class="btn btn-primary" id="printBtn">
    🖨 Print Report
</button>

<script>
document.getElementById("printBtn").addEventListener("click", function () {
    window.print();
});
</script>
Print Report

</button>

</div>

@endsection