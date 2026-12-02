<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Department</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('departments.update', $department) }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-medium">Name</label>
                    <input name="name" value="{{ old('name', $department->name) }}" class="mt-1 w-full border-gray-300 rounded" required>
                </div>
                <div>
                    <label class="block text-sm font-medium">Code</label>
                    <input name="code" value="{{ old('code', $department->code) }}" class="mt-1 w-full border-gray-300 rounded">
                </div>
                <div>
                    <label class="block text-sm font-medium">Parent</label>
                    <select name="parent_id" class="mt-1 w-full border-gray-300 rounded">
                        <option value="">-- none --</option>
                        @foreach ($parents as $p)
                            <option value="{{ $p->id }}" @selected(old('parent_id', $department->parent_id) == $p->id)>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium">Description</label>
                    <textarea name="description" class="mt-1 w-full border-gray-300 rounded">{{ old('description', $department->description) }}</textarea>
                </div>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
            </form>
        </div>
    </div>
</x-app-layout>
