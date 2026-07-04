@extends('layouts.app')

@section('content')

<h2>Add Staff</h2>

<form action="{{ route('staff.store') }}" method="POST">

@csrf

<div class="mb-3">

<label>Name</label>

<input
type="text"
name="name"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Role</label>

<input
type="text"
name="role"
class="form-control"
placeholder="Officer / Manager"
required>

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Department</label>

<select
name="department_id"
class="form-control"
required>

<option value="">Select Department</option>

@foreach($departments as $department)

<option value="{{ $department->department_id }}">

{{ $department->department_name }}

</option>

@endforeach

</select>

</div>

<button class="btn btn-success">

Save Staff

</button>

<a href="{{ route('staff.index') }}"
class="btn btn-secondary">

Back

</a>

</form>

@endsection