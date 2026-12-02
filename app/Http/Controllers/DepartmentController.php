<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;
use App\Models\Department;

class DepartmentController extends Controller
{
    public function __construct() {}

    public function index()
    {
        $departments = Department::with('parent')->orderBy('name')->paginate(15);

        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        $parents = Department::orderBy('name')->get();

        return view('departments.create', compact('parents'));
    }

    public function store(StoreDepartmentRequest $request)
    {
        Department::create($request->validated());

        return redirect()->route('departments.index')->with('status', 'Department created.');
    }

    public function show(Department $department)
    {
        $department->load('parent', 'children', 'positions', 'employees');

        return view('departments.show', compact('department'));
    }

    public function edit(Department $department)
    {
        $parents = Department::where('id', '!=', $department->id)->orderBy('name')->get();

        return view('departments.edit', compact('department', 'parents'));
    }

    public function update(UpdateDepartmentRequest $request, Department $department)
    {
        $department->update($request->validated());

        return redirect()->route('departments.index')->with('status', 'Department updated.');
    }

    public function destroy(Department $department)
    {
        $department->delete();

        return redirect()->route('departments.index')->with('status', 'Department deleted.');
    }
}
