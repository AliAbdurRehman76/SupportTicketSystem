@extends('layouts.app')

@section('content')

<h2 class="mb-4">Student List</h2>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<a href="{{ route('students.create') }}" class="btn btn-primary mb-3">
    Add Student
</a>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Class</th>
            <th>Section</th>
            <th>Roll No</th>
            <th>Parent</th>
            <th width="220">Action</th>
        </tr>
    </thead>

    <tbody>

    @forelse($students as $student)

        <tr>

            <td>{{ $student->student_id }}</td>

            <td>{{ $student->name }}</td>

            <td>{{ $student->class }}</td>

            <td>{{ $student->section }}</td>

            <td>{{ $student->roll_no }}</td>

            <td>{{ $student->parent->name ?? 'No Parent' }}</td>

            <td>

                <a href="{{ route('students.edit',$student->student_id) }}"
                    class="btn btn-warning btn-sm">

                    Edit

                </a>

                <form
                    action="{{ route('students.destroy',$student->student_id) }}"
                    method="POST"
                    style="display:inline;">

                    @csrf
                    @method('DELETE')

                    <button
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Delete Student?')">

                        Delete

                    </button>

                </form>

            </td>

        </tr>

    @empty

        <tr>

            <td colspan="7" class="text-center">

                No Students Found

            </td>

        </tr>

    @endforelse

    </tbody>

</table>

@endsection