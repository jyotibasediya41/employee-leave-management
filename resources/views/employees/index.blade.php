@extends('layout.app')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Employees</h3>
    <a href="{{ route('employees.create') }}" class="btn btn-success">Add Employee</a>
</div>
<table class="table table-bordered bg-white">
    <thead>
        <tr>
            <th>Name</th><th>Email</th><th>Department</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($employees as $emp)
        <tr>
            <td>{{ $emp->name }}</td>
            <td>{{ $emp->email }}</td>
            <td>{{ $emp->department }}</td>
            <td>
                <a href="{{ route('employees.edit', $emp->id) }}" class="btn btn-sm btn-info text-white">Edit</a>
                <form action="{{ route('employees.destroy', $emp->id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection