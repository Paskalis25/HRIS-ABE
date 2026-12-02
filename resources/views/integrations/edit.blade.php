<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Koneksi</h2></x-slot>
    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('integrations.update', $integration) }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-3">
                @csrf @method('PUT')
                <input name="name" value="{{ $integration->name }}" class="w-full border-gray-300 rounded" required>
                <input name="provider" value="{{ $integration->provider }}" class="w-full border-gray-300 rounded" required>
                <select name="status" class="w-full border-gray-300 rounded">
                    <option value="active" @selected($integration->status === 'active')>active</option>
                    <option value="inactive" @selected($integration->status === 'inactive')>inactive</option>
                </select>
                <textarea name="config" class="w-full border-gray-300 rounded">@foreach ($integration->config ?? [] as $key => $value){{ $key }}={{ $value }}
@endforeach</textarea>
                <input type="password" name="credentials" placeholder="Kredensial baru (kosongkan untuk tetap)" class="w-full border-gray-300 rounded">
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
            </form>
        </div>
    </div>
</x-app-layout>
