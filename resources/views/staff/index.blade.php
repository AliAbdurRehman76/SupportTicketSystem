@extends('layouts.app')

@section('content')

<h2 class="mb-4">Staff List</h2>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<a href="{{ route('staff.create') }}" class="btn btn-primary mb-3">
    Add Staff
</a>

<table class="table table-bordered table-striped">

    <thead class="table-dark">

    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Role</th>
        <th>Email</th>
        <th>Department</th>
        <th width="220">Action</th>
    </tr>

    </thead>

    <tbody>

    @forelse($staff as $employee)

    <tr>

        <td>{{ $employee->staff_id }}</td>

        <td>{{ $employee->name }}</td>

        <td>{{ $employee->role }}</td>

        <td>{{ $employee->email }}</td>

        <td>{{ $employee->department->department_name ?? 'N/A' }}</td>

        <td>

            <a href="{{ route('staff.edit',$employee->staff_id) }}"
                class="btn btn-warning btn-sm">

                Edit

            </a>

            <form
                action="{{ route('staff.destroy',$employee->staff_id) }}"
                method="POST"
                style="display:inline;">

                @csrf
                @method('DELETE')

                <button
                    class="btn btn-danger btn-sm"
                    onclick="return confirm('Delete Staff Member?')">

                    Delete

                </button>

            </form>

        </td>

    </tr>

    @empty

    <tr>

        <td colspan="6" class="text-center">

            No Staff Found

        </td>

    </tr>

    @endforelse

    </tbody>

</table>

@endsection