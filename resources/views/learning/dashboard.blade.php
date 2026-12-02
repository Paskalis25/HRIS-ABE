<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Learning & Development</h2></x-slot>
    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status')) <div class="text-green-600">{{ session('status') }}</div> @endif
            @can('learning.manage')
                <form method="POST" action="{{ route('learning.recommendations.generate') }}" class="bg-white shadow-sm sm:rounded-lg p-4 flex gap-2">
                    @csrf
                    <input name="employee_id" placeholder="Employee ID" type="number" class="border-gray-300 rounded" required>
                    <button class="bg-blue-600 text-white px-4 py-2 rounded">Buat Rekomendasi</button>
                </form>
            @endcan
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold">Rekomendasi</h3>
                <ul class="divide-y">
                    @foreach ($employeeRecommendations as $rec)
                        <li class="py-2">{{ $rec->course?->title }} — {{ $rec->reason }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold">Penugasan</h3>
                @foreach ($employeeAssignments as $assignment)
                    <div class="py-2 border-b">
                        {{ $assignment->course?->title }} — {{ $assignment->progress?->progress_percent ?? 0 }}%
                        <form method="POST" action="{{ route('learning.progress.update', $assignment) }}" class="inline flex gap-2">
                            @csrf @method('PATCH')
                            <input name="progress_percent" type="number" min="0" max="100" value="{{ $assignment->progress?->progress_percent ?? 0 }}" class="border-gray-300 rounded w-20">
                            <button class="text-blue-600">Update</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
