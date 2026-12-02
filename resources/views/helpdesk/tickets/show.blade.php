<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $helpdeskTicket->subject }}</h2></x-slot>
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p><strong>Status:</strong> {{ $helpdeskTicket->status }}</p>
                <p><strong>Prioritas:</strong> {{ $helpdeskTicket->priority }}</p>
                <p><strong>Deskripsi:</strong> {{ $helpdeskTicket->description }}</p>
                <p><strong>Penugasan:</strong> {{ $helpdeskTicket->assignee?->name ?? '-' }}</p>
            </div>
            <form method="POST" action="{{ route('helpdesk-tickets.assign', $helpdeskTicket) }}" class="bg-white shadow-sm sm:rounded-lg p-6 flex gap-2">
                @csrf @method('PATCH')
                <input name="assigned_to" placeholder="User ID" class="border-gray-300 rounded" required>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Tugaskan</button>
            </form>
            <form method="POST" action="{{ route('helpdesk-tickets.resolve', $helpdeskTicket) }}" class="bg-white shadow-sm sm:rounded-lg p-6">
                @csrf @method('PATCH')
                <button class="bg-green-600 text-white px-4 py-2 rounded">Selesaikan</button>
            </form>
            @if ($helpdeskTicket->escalations->isNotEmpty())
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold">Eskalasi</h3>
                    @foreach ($helpdeskTicket->escalations as $escalation)
                        <p>{{ $escalation->reason }} — {{ $escalation->status }}</p>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
