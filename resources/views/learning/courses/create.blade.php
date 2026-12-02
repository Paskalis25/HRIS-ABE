<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Kursus Baru</h2></x-slot>
    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('learning-courses.store') }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-3">
                @csrf
                <input name="title" placeholder="Judul" class="w-full border-gray-300 rounded" required>
                <input name="code" placeholder="Kode" class="w-full border-gray-300 rounded" required>
                <input name="provider" placeholder="Provider" class="w-full border-gray-300 rounded">
                <input name="category" placeholder="Kategori" class="w-full border-gray-300 rounded">
                <input name="duration_hours" type="number" value="0" class="w-full border-gray-300 rounded" required>
                <textarea name="description" placeholder="Deskripsi" class="w-full border-gray-300 rounded"></textarea>
                <select name="status" class="w-full border-gray-300 rounded"><option value="active">active</option><option value="archived">archived</option></select>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
            </form>
        </div>
    </div>
</x-app-layout>
