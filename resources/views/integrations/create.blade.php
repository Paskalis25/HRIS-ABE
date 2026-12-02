<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Koneksi Baru</h2></x-slot>
    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('integrations.store') }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-3">
                @csrf
                <input name="name" placeholder="Nama" class="w-full border-gray-300 rounded" required>
                <input name="provider" placeholder="Provider (teams/slack/email)" class="w-full border-gray-300 rounded" required>
                <select name="status" class="w-full border-gray-300 rounded"><option value="active">active</option><option value="inactive">inactive</option></select>
                <textarea name="config" placeholder="Config (key=value per baris)" class="w-full border-gray-300 rounded"></textarea>
                <input type="password" name="credentials" placeholder="Kredensial (akan dienkripsi)" class="w-full border-gray-300 rounded">
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
            </form>
        </div>
    </div>
</x-app-layout>
