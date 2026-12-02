<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Draf Review Baru</h2></x-slot>
    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('performance.reviews.store', $performanceCycle) }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-3">
                @csrf
                <select name="employee_id" class="w-full border-gray-300 rounded">
                    @foreach ($employees as $e)<option value="{{ $e->id }}">{{ $e->full_name }}</option>@endforeach
                </select>
                <select name="manager_id" class="w-full border-gray-300 rounded">
                    <option value="">-- tanpa manajer --</option>
                    @foreach ($employees as $e)<option value="{{ $e->id }}">{{ $e->full_name }}</option>@endforeach
                </select>
                <textarea name="draft_content" class="w-full border-gray-300 rounded" rows="8" required></textarea>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan Draf</button>
            </form>
        </div>
    </div>
</x-app-layout>
