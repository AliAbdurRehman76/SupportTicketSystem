@extends('layouts.app')

@section('content')

<h2>Edit Ticket</h2>

<form action="{{ route('tickets.update',$ticket->ticket_id) }}" method="POST">

@csrf
@method('PUT')

<div class="mb-3">

<label>Title</label>

<input
type="text"
name="title"
class="form-control"
value="{{ $ticket->title }}"
required>

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="description"
class="form-control"
rows="4"
required>{{ $ticket->description }}</textarea>

</div>

<div class="mb-3">

<label>Issue Type</label>

<select name="issue_type" class="form-control">

@foreach(['Academic','Fees','Transport','General'] as $type)

<option value="{{ $type }}"
{{ $ticket->issue_type==$type?'selected':'' }}>

{{ $type }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Priority</label>

<select name="priority" class="form-control">

@foreach(['Low','Medium','High'] as $priority)

<option value="{{ $priority }}"
{{ $ticket->priority==$priority?'selected':'' }}>

{{ $priority }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Status</label>

<select name="status" class="form-control">

@foreach(['Open','In Progress','On Hold','Resolved','Closed'] as $status)

<option value="{{ $status }}"
{{ $ticket->status==$status?'selected':'' }}>

{{ $status }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Parent</label>

<select name="parent_id" class="form-control">

@foreach($parents as $parent)

<option
value="{{ $parent->parent_id }}"
{{ $ticket->parent_id==$parent->parent_id?'selected':'' }}>

{{ $parent->name }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Student</label>

<select name="student_id" class="form-control">

@foreach($students as $student)

<option
value="{{ $student->student_id }}"
{{ $ticket->student_id==$student->student_id?'selected':'' }}>

{{ $student->name }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Department</label>

<select name="department_id" class="form-control">

@foreach($departments as $department)

<option
value="{{ $department->department_id }}"
{{ $ticket->department_id==$department->department_id?'selected':'' }}>

{{ $department->department_name }}

</option>

@endforeach

</select>

</div>

<button class="btn btn-primary">

Update Ticket

</button>

<a href="{{ route('tickets.index') }}"
class="btn btn-secondary">

Back

</a>

</form>

@endsection