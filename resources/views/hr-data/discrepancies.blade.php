<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Data Discrepancies</h2></x-slot>
    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if (session('status')) <div class="mb-4 text-green-600">{{ session('status') }}</div> @endif
            <form method="POST" action="{{ route('hr-data.detect') }}" class="mb-4">
                @csrf
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Deteksi Sekarang</button>
            </form>
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <ul class="divide-y">
                    @foreach ($discrepancies as $item)
                        <li class="py-2 flex justify-between">
                            <span>{{ $item->employee?->full_name }} — {{ $item->field }} — {{ $item->conflicting_value }} — {{ $item->status }}</span>
                            @if ($item->status === 'open')
                                <form method="POST" action="{{ route('hr-data.discrepancies.resolve', $item) }}" class="flex gap-1">
                                    @csrf @method('PATCH')
                                    <select name="status" class="border-gray-300 rounded"><option value="resolved">resolved</option><option value="ignored">ignored</option></select>
                                    <button class="text-blue-600">Proses</button>
                                </form>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="mt-4">{{ $discrepancies->links() }}</div>
        </div>
    </div>
</x-app-layout>
