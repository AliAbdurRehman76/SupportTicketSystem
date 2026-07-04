@extends('layouts.app')

@section('content')

<h2 class="mb-4">Department List</h2>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<a href="{{ route('departments.create') }}" class="btn btn-primary mb-3">
    Add Department
</a>

<table class="table table-bordered table-striped">

    <thead class="table-dark">

        <tr>
            <th>ID</th>
            <th>Department Name</th>
            <th>Email</th>
            <th width="220">Action</th>
        </tr>

    </thead>

    <tbody>

    @forelse($departments as $department)

        <tr>

            <td>{{ $department->department_id }}</td>

            <td>{{ $department->department_name }}</td>

            <td>{{ $department->email }}</td>

            <td>

                <a href="{{ route('departments.edit',$department->department_id) }}"
                    class="btn btn-warning btn-sm">

                    Edit

                </a>

                <form action="{{ route('departments.destroy',$department->department_id) }}"
                      method="POST"
                      style="display:inline;">

                    @csrf
                    @method('DELETE')

                    <button
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Delete Department?')">

                        Delete

                    </button>

                </form>

            </td>

        </tr>

    @empty

        <tr>

            <td colspan="4" class="text-center">

                No Departments Found

            </td>

        </tr>

    @endforelse

    </tbody>

</table>

@endsection