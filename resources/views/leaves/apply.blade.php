@extends('layout.app')
@section('content')
<div class="card mx-auto" style="max-width: 500px;">
    <div class="card-header bg-primary text-white">Apply for Leave</div>
    <div class="card-body">
        <form action="{{ route('leaves.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Select Employee</label>
                <select name="employee_id" class="form-control">
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="row">
                <div class="col-6 mb-3">
                    <label>From Date</label>
                    <input type="date" name="from_date" class="form-control" required>
                </div>
                <div class="col-6 mb-3">
                    <label>To Date</label>
                    <input type="date" name="to_date" class="form-control" required>
                </div>
            </div>
            <div class="mb-3">
                <label>Reason</label>
                <textarea name="reason" class="form-control" rows="3" required></textarea>
            </div>
            <button class="btn btn-primary w-100">Submit Application</button>
        </form>
    </div>
</div>
@endsection