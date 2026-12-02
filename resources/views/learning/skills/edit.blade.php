<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Skill</h2></x-slot>
    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('skills.update', $skill) }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-3">
                @csrf @method('PUT')
                <input name="name" value="{{ $skill->name }}" class="w-full border-gray-300 rounded" required>
                <input name="code" value="{{ $skill->code }}" class="w-full border-gray-300 rounded" required>
                <input name="category" value="{{ $skill->category }}" class="w-full border-gray-300 rounded">
                <textarea name="description" class="w-full border-gray-300 rounded">{{ $skill->description }}</textarea>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
            </form>
        </div>
    </div>
</x-app-layout>
