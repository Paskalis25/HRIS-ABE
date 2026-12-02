<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Kebijakan Benefit Baru</h2></x-slot>
    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('benefit-policies.store') }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-3">
                @csrf
                <input name="name" placeholder="Nama" value="{{ old('name') }}" class="w-full border-gray-300 rounded" required>
                <textarea name="description" placeholder="Deskripsi" class="w-full border-gray-300 rounded">{{ old('description') }}</textarea>
                <textarea name="eligibility_rules" placeholder="Aturan kelayakan" class="w-full border-gray-300 rounded">{{ old('eligibility_rules') }}</textarea>
                <label class="block text-sm"><input type="checkbox" name="is_active" value="1" checked> Aktif</label>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
            </form>
        </div>
    </div>
</x-app-layout>
