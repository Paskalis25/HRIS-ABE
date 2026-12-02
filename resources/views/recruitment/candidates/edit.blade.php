<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Candidate</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('candidates.update', $candidate) }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                @csrf @method('PUT')
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium">First Name</label>
                        <input name="first_name" value="{{ old('first_name', $candidate->first_name) }}" class="mt-1 w-full border-gray-300 rounded" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Last Name</label>
                        <input name="last_name" value="{{ old('last_name', $candidate->last_name) }}" class="mt-1 w-full border-gray-300 rounded" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Email</label>
                        <input type="email" name="email" value="{{ old('email', $candidate->email) }}" class="mt-1 w-full border-gray-300 rounded">
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Phone</label>
                        <input name="phone" value="{{ old('phone', $candidate->phone) }}" class="mt-1 w-full border-gray-300 rounded">
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Source</label>
                        <input name="source" value="{{ old('source', $candidate->source) }}" class="mt-1 w-full border-gray-300 rounded">
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Current Company</label>
                        <input name="current_company" value="{{ old('current_company', $candidate->current_company) }}" class="mt-1 w-full border-gray-300 rounded">
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Current Title</label>
                        <input name="current_title" value="{{ old('current_title', $candidate->current_title) }}" class="mt-1 w-full border-gray-300 rounded">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium">Summary</label>
                    <textarea name="summary" class="mt-1 w-full border-gray-300 rounded">{{ old('summary', $candidate->summary) }}</textarea>
                </div>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
            </form>
        </div>
    </div>
</x-app-layout>
