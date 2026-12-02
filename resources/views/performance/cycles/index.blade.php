<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Siklus Kinerja</h2></x-slot>
    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @can('performance.manage_cycle')
                <a href="{{ route('performance.cycles.create') }}" class="mb-4 inline-block bg-blue-600 text-white px-4 py-2 rounded">Siklus Baru</a>
            @endcan
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <ul class="divide-y">
                    @foreach ($cycles as $cycle)
                        <li class="py-2">
                            <a href="{{ route('performance.cycles.show', $cycle) }}" class="text-blue-600">{{ $cycle->name }}</a>
                            — {{ $cycle->start_date->format('Y-m-d') }} s/d {{ $cycle->end_date->format('Y-m-d') }} — {{ $cycle->status }}
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="mt-4">{{ $cycles->links() }}</div>
        </div>
    </div>
</x-app-layout>
