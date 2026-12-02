<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Integrasi</h2></x-slot>
    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if (session('status')) <div class="mb-4 text-green-600">{{ session('status') }}</div> @endif
            <a href="{{ route('integrations.create') }}" class="mb-4 inline-block bg-blue-600 text-white px-4 py-2 rounded">Koneksi Baru</a>
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <ul class="divide-y">
                    @foreach ($connections as $connection)
                        <li class="py-2 flex justify-between">
                            <a href="{{ route('integrations.show', $connection) }}" class="text-blue-600">{{ $connection->name }} — {{ $connection->provider }}</a>
                            <span>{{ $connection->status }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="mt-4">{{ $connections->links() }}</div>
        </div>
    </div>
</x-app-layout>
