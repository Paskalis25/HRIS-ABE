<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $title }}</h2></x-slot>
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 bg-white shadow-sm sm:rounded-lg p-6">
            <div class="prose whitespace-pre-line">{{ $content }}</div>
            <a href="{{ route('guides.index') }}" class="mt-4 inline-block text-blue-600">Kembali ke daftar panduan</a>
        </div>
    </div>
</x-app-layout>
