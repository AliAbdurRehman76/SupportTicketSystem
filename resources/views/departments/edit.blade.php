@extends('layouts.app')

@section('content')

<h2>Edit Department</h2>

<form action="{{ route('departments.update',$department->department_id) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label>Department Name</label>

        <input
            type="text"
            name="department_name"
            class="form-control"
            value="{{ $department->department_name }}"
            required>

    </div>

    <div class="mb-3">

        <label>Email</label>

        <input
            type="email"
            name="email"
            class="form-control"
            value="{{ $department->email }}"
            required>

    </div>

    <button class="btn btn-primary">

        Update Department

    </button>

    <a href="{{ route('departments.index') }}"
       class="btn btn-secondary">

        Back

    </a>

</form>

@endsection