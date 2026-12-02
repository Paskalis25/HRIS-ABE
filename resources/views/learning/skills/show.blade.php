<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $skill->name }}</h2></x-slot>
    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 bg-white shadow-sm sm:rounded-lg p-6">
            <p><strong>Kode:</strong> {{ $skill->code }}</p>
            <p><strong>Kategori:</strong> {{ $skill->category }}</p>
            <p><strong>Deskripsi:</strong> {{ $skill->description }}</p>
        </div>
    </div>
</x-app-layout>
