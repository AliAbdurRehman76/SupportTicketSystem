@extends('layouts.app')

@section('content')

<h2>Add Department</h2>

<form action="{{ route('departments.store') }}" method="POST">

    @csrf

    <div class="mb-3">

        <label>Department Name</label>

        <input
            type="text"
            name="department_name"
            class="form-control"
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

    <button class="btn btn-success">

        Save Department

    </button>

    <a href="{{ route('departments.index') }}"
       class="btn btn-secondary">

        Back

    </a>

</form>

@endsection