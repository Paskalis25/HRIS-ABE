<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $department->name }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 bg-white shadow-sm sm:rounded-lg p-6">
            <p><strong>Code:</strong> {{ $department->code }}</p>
            <p><strong>Parent:</strong> {{ $department->parent?->name }}</p>
            <p><strong>Description:</strong> {{ $department->description }}</p>
            <h3 class="mt-4 font-semibold">Positions</h3>
            <ul class="list-disc pl-5">
                @foreach ($department->positions as $pos)
                    <li>{{ $pos->title }}</li>
                @endforeach
            </ul>
            <h3 class="mt-4 font-semibold">Employees</h3>
            <ul class="list-disc pl-5">
                @foreach ($department->employees as $emp)
                    <li>{{ $emp->full_name }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</x-app-layout>
