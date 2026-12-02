<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Dokumen</h2></x-slot>
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('knowledge-documents.update', $hrKnowledgeDocument) }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-3">
                @csrf @method('PUT')
                <input name="title" value="{{ old('title', $hrKnowledgeDocument->title) }}" class="w-full border-gray-300 rounded" required>
                <textarea name="content" class="w-full border-gray-300 rounded" rows="10" required>{{ old('content', $hrKnowledgeDocument->content) }}</textarea>
                <div class="grid grid-cols-2 gap-3">
                    <input name="version" value="{{ old('version', $hrKnowledgeDocument->version) }}" class="border-gray-300 rounded" required>
                    <input name="category" value="{{ old('category', $hrKnowledgeDocument->category) }}" class="border-gray-300 rounded">
                    <select name="status" class="border-gray-300 rounded">
                        @foreach (['draft', 'active', 'archived'] as $s)<option value="{{ $s }}" @selected($hrKnowledgeDocument->status === $s)>{{ $s }}</option>@endforeach
                    </select>
                    <select name="access_level" class="border-gray-300 rounded">
                        @foreach (['public', 'internal', 'confidential', 'highly_sensitive'] as $l)<option value="{{ $l }}" @selected($hrKnowledgeDocument->access_level === $l)>{{ $l }}</option>@endforeach
                    </select>
                </div>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
            </form>
        </div>
    </div>
</x-app-layout>
