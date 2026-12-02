<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Kebijakan Benefit</h2></x-slot>
    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('benefit-policies.update', $benefitPolicy) }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-3">
                @csrf @method('PUT')
                <input name="name" value="{{ old('name', $benefitPolicy->name) }}" class="w-full border-gray-300 rounded" required>
                <textarea name="description" class="w-full border-gray-300 rounded">{{ old('description', $benefitPolicy->description) }}</textarea>
                <textarea name="eligibility_rules" class="w-full border-gray-300 rounded">{{ old('eligibility_rules', $benefitPolicy->eligibility_rules) }}</textarea>
                <label class="block text-sm"><input type="checkbox" name="is_active" value="1" @checked($benefitPolicy->is_active)> Aktif</label>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
            </form>
        </div>
    </div>
</x-app-layout>
