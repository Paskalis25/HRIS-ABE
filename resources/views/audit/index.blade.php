<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Audit Log</h2></x-slot>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left">Waktu</th>
                            <th class="px-4 py-2 text-left">Aktor</th>
                            <th class="px-4 py-2 text-left">Aksi</th>
                            <th class="px-4 py-2 text-left">Entitas</th>
                            <th class="px-4 py-2 text-left">Status</th>
                            <th class="px-4 py-2"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($logs as $log)
                            <tr class="border-t">
                                <td class="px-4 py-2">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                                <td class="px-4 py-2">{{ $log->user?->name ?? $log->actor_type }}</td>
                                <td class="px-4 py-2">{{ $log->action }}</td>
                                <td class="px-4 py-2">{{ $log->entity_type }} #{{ $log->entity_id }}</td>
                                <td class="px-4 py-2">{{ $log->status }}</td>
                                <td class="px-4 py-2"><a href="{{ route('audit-logs.show', $log) }}" class="text-blue-600">Detail</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $logs->links() }}</div>
        </div>
    </div>
</x-app-layout>
