@extends('layouts.app')

@section('content')

<h2 class="mb-4">Status History</h2>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<a href="{{ route('status-histories.create') }}" class="btn btn-primary mb-3">
    Add Status History
</a>

<table class="table table-bordered table-striped">

<thead class="table-dark">
<tr>
    <th>ID</th>
    <th>Ticket</th>
    <th>Old Status</th>
    <th>New Status</th>
    <th>Changed Date</th>
    <th width="220">Action</th>
</tr>
</thead>

<tbody>

@forelse($histories as $history)

<tr>

<td>{{ $history->history_id }}</td>

<td>{{ $history->ticket->title ?? '' }}</td>

<td>{{ $history->old_status }}</td>

<td>{{ $history->new_status }}</td>

<td>{{ $history->changed_date }}</td>

<td>

<a href="{{ route('status-histories.edit',$history->history_id) }}"
class="btn btn-warning btn-sm">

Edit

</a>

<form
action="{{ route('status-histories.destroy',$history->history_id) }}"
method="POST"
style="display:inline;">

@csrf
@method('DELETE')

<button
class="btn btn-danger btn-sm"
onclick="return confirm('Delete Status History?')">

Delete

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="6" class="text-center">

No Status History Found

</td>

</tr>

@endforelse

</tbody>

</table>

@endsection