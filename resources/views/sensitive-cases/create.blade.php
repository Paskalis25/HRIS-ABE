<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan Rahasia</h2></x-slot>
    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('sensitive-cases.store') }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-3">
                @csrf
                <input name="category" placeholder="Kategori (mis. pelecehan, konflik atasan)" class="w-full border-gray-300 rounded" required>
                <input name="subject" placeholder="Subjek" class="w-full border-gray-300 rounded" required>
                <textarea name="description" placeholder="Detail kejadian" class="w-full border-gray-300 rounded" rows="6" required></textarea>
                <label class="block text-sm"><input type="checkbox" name="anonymous" value="1"> Kirim anonim</label>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Kirim Laporan</button>
            </form>
        </div>
    </div>
</x-app-layout>
