<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">New Job Requisition</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('job-requisitions.store') }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium">Title</label>
                    <input name="title" value="{{ old('title') }}" class="mt-1 w-full border-gray-300 rounded" required>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium">Department</label>
                        <select name="department_id" class="mt-1 w-full border-gray-300 rounded">
                            <option value="">-- none --</option>
                            @foreach ($departments as $d)
                                <option value="{{ $d->id }}">{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Position</label>
                        <select name="position_id" class="mt-1 w-full border-gray-300 rounded">
                            <option value="">-- none --</option>
                            @foreach ($positions as $p)
                                <option value="{{ $p->id }}">{{ $p->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Hiring Manager</label>
                        <select name="hiring_manager_id" class="mt-1 w-full border-gray-300 rounded">
                            <option value="">-- none --</option>
                            @foreach ($managers as $m)
                                <option value="{{ $m->id }}">{{ $m->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Status</label>
                        <select name="status" class="mt-1 w-full border-gray-300 rounded" required>
                            @foreach (['draft','submitted','approved','rejected','closed'] as $s)
                                <option value="{{ $s }}">{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Headcount</label>
                        <input type="number" name="headcount" value="{{ old('headcount', 1) }}" class="mt-1 w-full border-gray-300 rounded" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Employment Type</label>
                        <input name="employment_type" value="{{ old('employment_type') }}" class="mt-1 w-full border-gray-300 rounded">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium">Salary Range</label>
                    <input name="salary_range" value="{{ old('salary_range') }}" class="mt-1 w-full border-gray-300 rounded">
                </div>
                <div>
                    <label class="block text-sm font-medium">Description</label>
                    <textarea name="description" class="mt-1 w-full border-gray-300 rounded">{{ old('description') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium">Requirements</label>
                    <textarea name="requirements" class="mt-1 w-full border-gray-300 rounded">{{ old('requirements') }}</textarea>
                </div>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
            </form>
        </div>
    </div>
</x-app-layout>
