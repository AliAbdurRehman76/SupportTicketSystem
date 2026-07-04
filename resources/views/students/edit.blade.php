@extends('layouts.app')

@section('content')

<h2>Edit Student</h2>

<form action="{{ route('students.update',$student->student_id) }}" method="POST">

@csrf
@method('PUT')

<div class="mb-3">
<label>Name</label>

<input
type="text"
name="name"
class="form-control"
value="{{ $student->name }}"
required>

</div>

<div class="mb-3">
<label>Class</label>

<input
type="text"
name="class"
class="form-control"
value="{{ $student->class }}"
required>

</div>

<div class="mb-3">
<label>Section</label>

<input
type="text"
name="section"
class="form-control"
value="{{ $student->section }}"
required>

</div>

<div class="mb-3">
<label>Roll No</label>

<input
type="text"
name="roll_no"
class="form-control"
value="{{ $student->roll_no }}"
required>

</div>

<div class="mb-3">

<label>Parent</label>

<select
name="parent_id"
class="form-control"
required>

@foreach($parents as $parent)

<option
value="{{ $parent->parent_id }}"
{{ $student->parent_id == $parent->parent_id ? 'selected' : '' }}>

{{ $parent->name }}

</option>

@endforeach

</select>

</div>

<button class="btn btn-primary">

Update Student

</button>

<a href="{{ route('students.index') }}"
class="btn btn-secondary">

Back

</a>

</form>

@endsection