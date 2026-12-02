<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;

class EmployeeController extends Controller
{
    public function __construct() {}

    public function index()
    {
        $employees = Employee::with(['department', 'position', 'manager'])->orderBy('last_name')->paginate(15);

        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $departments = Department::orderBy('name')->get();
        $positions = Position::orderBy('title')->get();
        $managers = Employee::orderBy('last_name')->get();

        return view('employees.create', compact('departments', 'positions', 'managers'));
    }

    public function store(StoreEmployeeRequest $request)
    {
        Employee::create($request->validated());

        return redirect()->route('employees.index')->with('status', 'Employee created.');
    }

    public function show(Employee $employee)
    {
        $employee->load(['department', 'position', 'manager', 'directReports', 'employmentRecords']);

        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $departments = Department::orderBy('name')->get();
        $positions = Position::orderBy('title')->get();
        $managers = Employee::where('id', '!=', $employee->id)->orderBy('last_name')->get();

        return view('employees.edit', compact('employee', 'departments', 'positions', 'managers'));
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee)
    {
        $employee->update($request->validated());

        return redirect()->route('employees.index')->with('status', 'Employee updated.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index')->with('status', 'Employee deleted.');
    }
}
