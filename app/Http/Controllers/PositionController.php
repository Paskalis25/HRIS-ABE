<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Position;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function __construct() {}

    public function index()
    {
        $positions = Position::with('department')->orderBy('title')->paginate(15);

        return view('positions.index', compact('positions'));
    }

    public function create()
    {
        $departments = Department::orderBy('name')->get();

        return view('positions.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'department_id' => ['nullable', 'exists:departments,id'],
            'title' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50', 'unique:positions,code'],
            'level' => ['nullable', 'string', 'max:50'],
        ]);
        Position::create($data);

        return redirect()->route('positions.index')->with('status', 'Position created.');
    }

    public function show(Position $position)
    {
        $position->load('department', 'employees');

        return view('positions.show', compact('position'));
    }

    public function edit(Position $position)
    {
        $departments = Department::orderBy('name')->get();

        return view('positions.edit', compact('position', 'departments'));
    }

    public function update(Request $request, Position $position)
    {
        $data = $request->validate([
            'department_id' => ['nullable', 'exists:departments,id'],
            'title' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50', 'unique:positions,code,'.$position->id],
            'level' => ['nullable', 'string', 'max:50'],
        ]);
        $position->update($data);

        return redirect()->route('positions.index')->with('status', 'Position updated.');
    }

    public function destroy(Position $position)
    {
        $position->delete();

        return redirect()->route('positions.index')->with('status', 'Position deleted.');
    }
}
