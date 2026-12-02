<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Skill Baru</h2></x-slot>
    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('skills.store') }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-3">
                @csrf
                <input name="name" placeholder="Nama" class="w-full border-gray-300 rounded" required>
                <input name="code" placeholder="Kode" class="w-full border-gray-300 rounded" required>
                <input name="category" placeholder="Kategori" class="w-full border-gray-300 rounded">
                <textarea name="description" placeholder="Deskripsi" class="w-full border-gray-300 rounded"></textarea>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
            </form>
        </div>
    </div>
</x-app-layout>
