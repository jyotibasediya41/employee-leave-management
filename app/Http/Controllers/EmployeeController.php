<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Display Employee listing of the resource.
     */
    public function index()
    {
        $employees = Employee::all();
        return view('employees.index', compact('employees'));
  
    }

    /**
     * Show the form for creating employee a new resource.
     */
    public function create()
    {
        return view('employees.create');
    }

    /**
     * Store a newly created employee resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:employees',
            'phone' => 'required',
            'department' => 'required'
        ]);
        Employee::create($data);
        return redirect()->route('employees.index')->with('success', 'Employee added successfully!');
    
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified employee resource.
     */
    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    /**
     * Update the specified employee  resource in storage.
     */
    public function update(Request $request, Employee $employee) {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:employees,email,'.$employee->id,
            'phone' => 'required',
            'department' => 'required'
        ]);
        $employee->update($data);
        return redirect()->route('employees.index')->with('success', 'Employee updated!');
    }

    /**
     * Remove the specified employee resource from storage.
     */
    public function destroy(Employee $employee) {
        $employee->delete();
        return back()->with('success', 'Employee deleted!');
    }
}
