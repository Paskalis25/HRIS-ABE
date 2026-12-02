<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $jobRequisition->title }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 bg-white shadow-sm sm:rounded-lg p-6">
            <p><strong>Department:</strong> {{ $jobRequisition->department?->name }}</p>
            <p><strong>Position:</strong> {{ $jobRequisition->position?->title }}</p>
            <p><strong>Status:</strong> {{ $jobRequisition->status }}</p>
            <p><strong>Headcount:</strong> {{ $jobRequisition->headcount }}</p>
            <p><strong>Hiring Manager:</strong> {{ $jobRequisition->hiringManager?->full_name }}</p>
            <p><strong>Description:</strong> {{ $jobRequisition->description }}</p>
            <p><strong>Requirements:</strong> {{ $jobRequisition->requirements }}</p>
        </div>
    </div>
</x-app-layout>
