<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Employee</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('employees.update', $employee) }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                @csrf @method('PUT')
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium">Employee Number</label>
                        <input name="employee_number" value="{{ old('employee_number', $employee->employee_number) }}" class="mt-1 w-full border-gray-300 rounded" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Status</label>
                        <select name="employment_status" class="mt-1 w-full border-gray-300 rounded" required>
                            @foreach (['active','inactive','terminated'] as $s)
                                <option value="{{ $s }}" @selected(old('employment_status', $employee->employment_status) == $s)>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">First Name</label>
                        <input name="first_name" value="{{ old('first_name', $employee->first_name) }}" class="mt-1 w-full border-gray-300 rounded" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Last Name</label>
                        <input name="last_name" value="{{ old('last_name', $employee->last_name) }}" class="mt-1 w-full border-gray-300 rounded" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Email</label>
                        <input name="email" value="{{ old('email', $employee->email) }}" class="mt-1 w-full border-gray-300 rounded">
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Phone</label>
                        <input name="phone" value="{{ old('phone', $employee->phone) }}" class="mt-1 w-full border-gray-300 rounded">
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Department</label>
                        <select name="department_id" class="mt-1 w-full border-gray-300 rounded">
                            <option value="">-- none --</option>
                            @foreach ($departments as $d)
                                <option value="{{ $d->id }}" @selected(old('department_id', $employee->department_id) == $d->id)>{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Position</label>
                        <select name="position_id" class="mt-1 w-full border-gray-300 rounded">
                            <option value="">-- none --</option>
                            @foreach ($positions as $p)
                                <option value="{{ $p->id }}" @selected(old('position_id', $employee->position_id) == $p->id)>{{ $p->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Manager</label>
                        <select name="manager_id" class="mt-1 w-full border-gray-300 rounded">
                            <option value="">-- none --</option>
                            @foreach ($managers as $m)
                                <option value="{{ $m->id }}" @selected(old('manager_id', $employee->manager_id) == $m->id)>{{ $m->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Hire Date</label>
                        <input type="date" name="hire_date" value="{{ old('hire_date', optional($employee->hire_date)->format('Y-m-d')) }}" class="mt-1 w-full border-gray-300 rounded">
                    </div>
                </div>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
            </form>
        </div>
    </div>
</x-app-layout>
