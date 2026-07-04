@extends('layouts.app')

@section('content')

<h2>Add Ticket</h2>

<form action="{{ route('tickets.store') }}" method="POST">

@csrf

<div class="mb-3">
<label>Title</label>

<input type="text"
name="title"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="description"
class="form-control"
rows="4"
required></textarea>

</div>

<div class="mb-3">

<label>Issue Type</label>

<select name="issue_type"
class="form-control">

<option>Academic</option>
<option>Fees</option>
<option>Transport</option>
<option>General</option>

</select>

</div>

<div class="mb-3">

<label>Priority</label>

<select
name="priority"
class="form-control">

<option>Low</option>
<option>Medium</option>
<option>High</option>

</select>

</div>

<div class="mb-3">

<label>Status</label>

<select
name="status"
class="form-control">

<option>Open</option>
<option>In Progress</option>
<option>On Hold</option>
<option>Resolved</option>
<option>Closed</option>

</select>

</div>

<div class="mb-3">

<label>Parent</label>

<select
name="parent_id"
class="form-control">

@foreach($parents as $parent)

<option value="{{ $parent->parent_id }}">

{{ $parent->name }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Student</label>

<select
name="student_id"
class="form-control">

@foreach($students as $student)

<option value="{{ $student->student_id }}">

{{ $student->name }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Department</label>

<select
name="department_id"
class="form-control">

@foreach($departments as $department)

<option value="{{ $department->department_id }}">

{{ $department->department_name }}

</option>

@endforeach

</select>

</div>

<button class="btn btn-success">

Save Ticket

</button>

<a href="{{ route('tickets.index') }}"
class="btn btn-secondary">

Back

</a>

</form>

@endsection