<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $benefitPolicy->name }}</h2></x-slot>
    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 bg-white shadow-sm sm:rounded-lg p-6">
            <p><strong>Deskripsi:</strong> {{ $benefitPolicy->description }}</p>
            <p><strong>Aturan kelayakan:</strong> {{ $benefitPolicy->eligibility_rules }}</p>
            <p><strong>Status:</strong> {{ $benefitPolicy->is_active ? 'Aktif' : 'Nonaktif' }}</p>
        </div>
    </div>
</x-app-layout>
