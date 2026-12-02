<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $position->title }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 bg-white shadow-sm sm:rounded-lg p-6">
            <p><strong>Code:</strong> {{ $position->code }}</p>
            <p><strong>Department:</strong> {{ $position->department?->name }}</p>
            <p><strong>Level:</strong> {{ $position->level }}</p>
            <h3 class="mt-4 font-semibold">Employees</h3>
            <ul class="list-disc pl-5">
                @foreach ($position->employees as $emp)
                    <li>{{ $emp->full_name }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</x-app-layout>
