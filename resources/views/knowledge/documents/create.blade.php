<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Dokumen Baru</h2></x-slot>
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('knowledge-documents.store') }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-3">
                @csrf
                <input name="title" placeholder="Judul" value="{{ old('title') }}" class="w-full border-gray-300 rounded" required>
                <textarea name="content" placeholder="Isi dokumen" class="w-full border-gray-300 rounded" rows="10" required>{{ old('content') }}</textarea>
                <div class="grid grid-cols-2 gap-3">
                    <input name="version" value="{{ old('version', '1.0') }}" class="border-gray-300 rounded" required>
                    <input name="category" placeholder="Kategori" value="{{ old('category') }}" class="border-gray-300 rounded">
                    <select name="status" class="border-gray-300 rounded">
                        @foreach (['draft', 'active', 'archived'] as $s)<option value="{{ $s }}">{{ $s }}</option>@endforeach
                    </select>
                    <select name="access_level" class="border-gray-300 rounded">
                        @foreach (['public', 'internal', 'confidential', 'highly_sensitive'] as $l)<option value="{{ $l }}">{{ $l }}</option>@endforeach
                    </select>
                </div>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
            </form>
        </div>
    </div>
</x-app-layout>
