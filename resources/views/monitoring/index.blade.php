<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Monitoring</h2></x-slot>
    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status')) <div class="text-green-600">{{ session('status') }}</div> @endif
            <div class="bg-white shadow-sm sm:rounded-lg p-6 grid grid-cols-3 gap-4">
                <p><strong>Queue tertunda:</strong> {{ $pending }}</p>
                <p><strong>Failed job:</strong> {{ $failedCount }}</p>
                <p><strong>Disk bebas:</strong> {{ round($diskFree / 1024 / 1024 / 1024, 2) }} GB / {{ round($diskTotal / 1024 / 1024 / 1024, 2) }} GB</p>
            </div>
            <form method="POST" action="{{ route('monitoring.prune') }}" class="bg-white shadow-sm sm:rounded-lg p-6">
                @csrf
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Bersihkan Failed Job > 24 jam</button>
            </form>
            <div class="bg-white shadow-sm sm:rounded-lg p-6 overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-50"><tr><th class="px-4 py-2 text-left">ID</th><th class="px-4 py-2 text-left">Queue</th><th class="px-4 py-2 text-left">Gagal</th><th class="px-4 py-2"></th></tr></thead>
                    <tbody>
                        @foreach ($failed as $job)
                            <tr class="border-t">
                                <td class="px-4 py-2">{{ $job->id }}</td>
                                <td class="px-4 py-2">{{ $job->queue }}</td>
                                <td class="px-4 py-2">{{ $job->failed_at }}</td>
                                <td class="px-4 py-2 space-x-2">
                                    <form method="POST" action="{{ route('monitoring.retry') }}" class="inline">@csrf<input type="hidden" name="id" value="{{ $job->id }}"><button class="text-blue-600">Retry</button></form>
                                    <form method="POST" action="{{ route('monitoring.delete') }}" class="inline">@csrf<input type="hidden" name="id" value="{{ $job->id }}"><button class="text-red-600">Hapus</button></form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
