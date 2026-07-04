@extends('layouts.app')

@section('content')

<h2>Edit Staff</h2>

<form action="{{ route('staff.update',$staff->staff_id) }}" method="POST">

@csrf
@method('PUT')

<div class="mb-3">

<label>Name</label>

<input
type="text"
name="name"
class="form-control"
value="{{ $staff->name }}"
required>

</div>

<div class="mb-3">

<label>Role</label>

<input
type="text"
name="role"
class="form-control"
value="{{ $staff->role }}"
required>

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
value="{{ $staff->email }}"
required>

</div>

<div class="mb-3">

<label>Department</label>

<select
name="department_id"
class="form-control"
required>

@foreach($departments as $department)

<option
value="{{ $department->department_id }}"
{{ $staff->department_id == $department->department_id ? 'selected' : '' }}>

{{ $department->department_name }}

</option>

@endforeach

</select>

</div>

<button class="btn btn-primary">

Update Staff

</button>

<a href="{{ route('staff.index') }}"
class="btn btn-secondary">

Back

</a>

</form>

@endsection