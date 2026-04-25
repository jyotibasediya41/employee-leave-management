@extends('layout.app')
@section('content')
<h3>Leave Requests</h3>
<table class="table table-striped bg-white">
    <thead>
        <tr>
            <th>Employee</th><th>Dates</th><th>Reason</th><th>Status</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($leaves as $leave)
        <tr>
            <td>{{ $leave->employee->name }}</td>
            <td>{{ $leave->from_date }} to {{ $leave->to_date }}</td>
            <td>{{ $leave->reason }}</td>
            <td><span class="badge bg-{{ $leave->status == 'approved' ? 'success' : ($leave->status == 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst($leave->status) }}</span></td>
            <td>
                @if($leave->status == 'pending')
                <form action="{{ route('leaves.updateStatus', $leave->id) }}" method="POST" class="d-inline">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="approved">
                    <button class="btn btn-sm btn-success">Approve</button>
                </form>
                <form action="{{ route('leaves.updateStatus', $leave->id) }}" method="POST" class="d-inline">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="rejected">
                    <button class="btn btn-sm btn-danger">Reject</button>
                </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection