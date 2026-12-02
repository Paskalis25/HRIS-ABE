<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $candidate->full_name }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 bg-white shadow-sm sm:rounded-lg p-6">
            <p><strong>Email:</strong> {{ $candidate->email }}</p>
            <p><strong>Phone:</strong> {{ $candidate->phone }}</p>
            <p><strong>Source:</strong> {{ $candidate->source }}</p>
            <p><strong>Current:</strong> {{ $candidate->current_title }} @ {{ $candidate->current_company }}</p>
            <p><strong>Summary:</strong> {{ $candidate->summary }}</p>
            <h3 class="mt-4 font-semibold">Applications</h3>
            <ul class="list-disc pl-5">
                @foreach ($candidate->applications as $app)
                    <li>{{ $app->posting?->title ?? 'General' }} — {{ $app->stage }} ({{ $app->status }})</li>
                @endforeach
            </ul>
        </div>
    </div>
</x-app-layout>
