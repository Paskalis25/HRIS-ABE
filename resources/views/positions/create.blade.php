<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">New Position</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('positions.store') }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium">Title</label>
                    <input name="title" value="{{ old('title') }}" class="mt-1 w-full border-gray-300 rounded" required>
                </div>
                <div>
                    <label class="block text-sm font-medium">Code</label>
                    <input name="code" value="{{ old('code') }}" class="mt-1 w-full border-gray-300 rounded">
                </div>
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
                    <label class="block text-sm font-medium">Level</label>
                    <input name="level" value="{{ old('level') }}" class="mt-1 w-full border-gray-300 rounded">
                </div>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
            </form>
        </div>
    </div>
</x-app-layout>
