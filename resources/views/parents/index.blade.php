@extends('layouts.app')

@section('content')

<h2 class="mb-4">Parent List</h2>

@if(session('success'))

<div class="alert alert-success">

{{ session('success') }}

</div>

@endif

<a href="{{ route('parents.create') }}" class="btn btn-primary mb-3">

Add Parent

</a>

<table class="table table-bordered">

<thead class="table-dark">

<tr>

<th>ID</th>

<th>Name</th>

<th>Email</th>

<th>Phone</th>

<th>Address</th>

<th width="220">Action</th>

</tr>

</thead>

<tbody>

@foreach($parents as $parent)

<tr>

<td>{{ $parent->parent_id }}</td>

<td>{{ $parent->name }}</td>

<td>{{ $parent->email }}</td>

<td>{{ $parent->phone }}</td>

<td>{{ $parent->address }}</td>

<td>

<a href="{{ route('parents.edit',$parent->parent_id) }}" class="btn btn-warning">

Edit

</a>

<form action="{{ route('parents.destroy',$parent->parent_id) }}" method="POST" style="display:inline;">

@csrf

@method('DELETE')

<button class="btn btn-danger">

Delete

</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

@endsection