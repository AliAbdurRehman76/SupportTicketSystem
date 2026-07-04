@extends('layouts.app')

@section('content')

<h2>Add Student</h2>

<form action="{{ route('students.store') }}" method="POST">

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
<label>Class</label>

<input
type="text"
name="class"
class="form-control"
required>

</div>

<div class="mb-3">
<label>Section</label>

<input
type="text"
name="section"
class="form-control"
required>

</div>

<div class="mb-3">
<label>Roll No</label>

<input
type="text"
name="roll_no"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Parent</label>

<select
name="parent_id"
class="form-control"
required>

<option value="">Select Parent</option>

@foreach($parents as $parent)

<option value="{{ $parent->parent_id }}">

{{ $parent->name }}

</option>

@endforeach

</select>

</div>

<button class="btn btn-success">

Save Student

</button>

<a href="{{ route('students.index') }}"
class="btn btn-secondary">

Back

</a>

</form>

@endsection