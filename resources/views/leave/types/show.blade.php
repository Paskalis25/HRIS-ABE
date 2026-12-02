<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $leaveType->name }}</h2></x-slot>
    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 bg-white shadow-sm sm:rounded-lg p-6">
            <p><strong>Kode:</strong> {{ $leaveType->code }}</p>
            <p><strong>Hari default:</strong> {{ $leaveType->default_days }}</p>
            <p><strong>Berbayar:</strong> {{ $leaveType->is_paid ? 'Ya' : 'Tidak' }}</p>
            <p><strong>Perlu approval:</strong> {{ $leaveType->requires_approval ? 'Ya' : 'Tidak' }}</p>
            <p><strong>Deskripsi:</strong> {{ $leaveType->description }}</p>
        </div>
    </div>
</x-app-layout>
