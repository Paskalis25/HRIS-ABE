<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $employee->full_name }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 bg-white shadow-sm sm:rounded-lg p-6">
            <p><strong>Number:</strong> {{ $employee->employee_number }}</p>
            <p><strong>Email:</strong> {{ $employee->email }}</p>
            <p><strong>Phone:</strong> {{ $employee->phone }}</p>
            <p><strong>Department:</strong> {{ $employee->department?->name }}</p>
            <p><strong>Position:</strong> {{ $employee->position?->title }}</p>
            <p><strong>Manager:</strong> {{ $employee->manager?->full_name }}</p>
            <p><strong>Status:</strong> {{ $employee->employment_status }}</p>
            <p><strong>Hire Date:</strong> {{ optional($employee->hire_date)->format('Y-m-d') }}</p>
            <h3 class="mt-4 font-semibold">Direct Reports</h3>
            <ul class="list-disc pl-5">
                @foreach ($employee->directReports as $r)
                    <li>{{ $r->full_name }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</x-app-layout>
