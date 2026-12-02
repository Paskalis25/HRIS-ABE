<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $performanceCycle->name }}</h2></x-slot>
    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status')) <div class="text-green-600">{{ session('status') }}</div> @endif
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p><strong>Periode:</strong> {{ $performanceCycle->start_date->format('Y-m-d') }} s/d {{ $performanceCycle->end_date->format('Y-m-d') }}</p>
                <p><strong>Status:</strong> {{ $performanceCycle->status }}</p>
            </div>
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold">Tujuan</h3>
                <ul class="divide-y">
                    @foreach ($performanceCycle->goals as $goal)
                        <li class="py-2">{{ $goal->employee?->full_name }} — {{ $goal->title }} — {{ $goal->status }}</li>
                    @endforeach
                </ul>
                <form method="POST" action="{{ route('performance.goals.store', $performanceCycle) }}" class="mt-3 grid grid-cols-3 gap-2">
                    @csrf
                    <select name="employee_id" class="border-gray-300 rounded">
                        @foreach ($employees as $e)<option value="{{ $e->id }}">{{ $e->full_name }}</option>@endforeach
                    </select>
                    <input name="title" placeholder="Judul tujuan" class="border-gray-300 rounded" required>
                    <button class="bg-blue-600 text-white rounded">Tambah</button>
                </form>
            </div>
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold">Umpan Balik</h3>
                <ul class="divide-y">
                    @foreach ($performanceCycle->feedback as $item)
                        <li class="py-2">{{ $item->type }} — {{ $item->employee?->full_name }} — {{ \Str::limit($item->content, 80) }}</li>
                    @endforeach
                </ul>
                <form method="POST" action="{{ route('performance.feedback.store', $performanceCycle) }}" class="mt-3 space-y-2">
                    @csrf
                    <select name="employee_id" class="border-gray-300 rounded">
                        @foreach ($employees as $e)<option value="{{ $e->id }}">{{ $e->full_name }}</option>@endforeach
                    </select>
                    <select name="type" class="border-gray-300 rounded"><option value="self">self</option><option value="peer">peer</option><option value="manager">manager</option></select>
                    <textarea name="content" placeholder="Umpan balik" class="w-full border-gray-300 rounded"></textarea>
                    <button class="bg-blue-600 text-white px-4 py-2 rounded">Kirim</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
