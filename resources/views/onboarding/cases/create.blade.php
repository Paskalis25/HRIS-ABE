<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">New Onboarding Case</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('onboarding-cases.store') }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium">Employee</label>
                    <select name="employee_id" class="mt-1 w-full border-gray-300 rounded" required>
                        @foreach ($employees as $e)
                            <option value="{{ $e->id }}">{{ $e->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium">Status</label>
                    <select name="status" class="mt-1 w-full border-gray-300 rounded" required>
                        @foreach (['in_progress','completed','cancelled'] as $s)
                            <option value="{{ $s }}">{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium">Start Date</label>
                        <input type="date" name="start_date" value="{{ old('start_date') }}" class="mt-1 w-full border-gray-300 rounded">
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Target Completion</label>
                        <input type="date" name="target_completion_date" value="{{ old('target_completion_date') }}" class="mt-1 w-full border-gray-300 rounded">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium">Notes</label>
                    <textarea name="notes" class="mt-1 w-full border-gray-300 rounded">{{ old('notes') }}</textarea>
                </div>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
            </form>
        </div>
    </div>
</x-app-layout>
