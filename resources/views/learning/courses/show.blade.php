<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $learningCourse->title }}</h2></x-slot>
    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 bg-white shadow-sm sm:rounded-lg p-6">
            <p><strong>Kode:</strong> {{ $learningCourse->code }}</p>
            <p><strong>Provider:</strong> {{ $learningCourse->provider }}</p>
            <p><strong>Kategori:</strong> {{ $learningCourse->category }}</p>
            <p><strong>Durasi:</strong> {{ $learningCourse->duration_hours }} jam</p>
            <p><strong>Deskripsi:</strong> {{ $learningCourse->description }}</p>
        </div>
    </div>
</x-app-layout>
