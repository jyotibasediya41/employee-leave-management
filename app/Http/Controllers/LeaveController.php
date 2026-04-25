<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use App\Models\Employee;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    /**
     * Display Employee Applied Leave listing of the resource.
    */
    public function index() {
        $leaves = Leave::with('employee')->latest()->get();
        return view('leaves.index', compact('leaves'));
    }

    /**
     *  Employee Creating Leave Request of the resource.
    */
    public function create() {
        $employees = Employee::all();
        return view('leaves.apply', compact('employees'));
    }


    /**
     *  Employee Storeing Leave  of the resource.
    */
    public function store(Request $request) {
        $data = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'reason' => 'required'
        ]);
        Leave::create($data);
        return redirect()->route('leaves.index')->with('success', 'Leave applied!');
    }

    /**
     *  Update Employee Leave Status of the resource.
    */
    public function updateStatus(Request $request, Leave $leave) {
        $leave->update(['status' => $request->status]);
        return back()->with('success', 'Status updated to ' . $request->status);
    }
}
