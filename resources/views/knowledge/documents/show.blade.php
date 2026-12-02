<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $hrKnowledgeDocument->title }}</h2></x-slot>
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 bg-white shadow-sm sm:rounded-lg p-6">
            <p><strong>Versi:</strong> {{ $hrKnowledgeDocument->version }}</p>
            <p><strong>Status:</strong> {{ $hrKnowledgeDocument->status }}</p>
            <p><strong>Akses:</strong> {{ $hrKnowledgeDocument->access_level }}</p>
            <p><strong>Kategori:</strong> {{ $hrKnowledgeDocument->category }}</p>
            <div class="mt-4 whitespace-pre-line">{{ $hrKnowledgeDocument->content }}</div>
            <h3 class="mt-4 font-semibold">Chunks: {{ $hrKnowledgeDocument->chunks->count() }}</h3>
        </div>
    </div>
</x-app-layout>
