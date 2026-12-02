<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Jenis Cuti Baru</h2></x-slot>
    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('leave-types.store') }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-3">
                @csrf
                <input name="name" placeholder="Nama" value="{{ old('name') }}" class="w-full border-gray-300 rounded" required>
                <input name="code" placeholder="Kode" value="{{ old('code') }}" class="w-full border-gray-300 rounded" required>
                <input name="default_days" type="number" placeholder="Hari default" value="{{ old('default_days', 0) }}" class="w-full border-gray-300 rounded" required>
                <label class="block text-sm"><input type="checkbox" name="is_paid" value="1" checked> Berbayar</label>
                <label class="block text-sm"><input type="checkbox" name="requires_approval" value="1" checked> Perlu persetujuan</label>
                <textarea name="description" placeholder="Deskripsi" class="w-full border-gray-300 rounded">{{ old('description') }}</textarea>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
            </form>
        </div>
    </div>
</x-app-layout>
