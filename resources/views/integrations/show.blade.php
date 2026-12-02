<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $integration->name }}</h2></x-slot>
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status')) <div class="text-green-600">{{ session('status') }}</div> @endif
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p><strong>Provider:</strong> {{ $integration->provider }}</p>
                <p><strong>Status:</strong> {{ $integration->status }}</p>
                <p><strong>Kredensial:</strong> {{ $integration->maskedCredentials() }}</p>
                <pre class="mt-2 text-xs text-gray-600">{{ json_encode($integration->config ?? [], JSON_PRETTY_PRINT) }}</pre>
            </div>
            <form method="POST" action="{{ route('integrations.test', $integration) }}" class="bg-white shadow-sm sm:rounded-lg p-6">
                @csrf
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Uji Koneksi</button>
            </form>
            <form method="POST" action="{{ route('integrations.rotate', $integration) }}" class="bg-white shadow-sm sm:rounded-lg p-6 flex gap-2">
                @csrf
                <input name="credentials" placeholder="Kredensial baru" class="border-gray-300 rounded" required>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Putar Kredensial</button>
            </form>
            <form method="POST" action="{{ route('integrations.revoke', $integration) }}" class="bg-white shadow-sm sm:rounded-lg p-6">
                @csrf
                <button class="bg-red-600 text-white px-4 py-2 rounded">Cabut Kredensial</button>
            </form>
        </div>
    </div>
</x-app-layout>
