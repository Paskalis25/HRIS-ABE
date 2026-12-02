<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Tiket Helpdesk</h2></x-slot>
    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if (session('status')) <div class="mb-4 text-green-600">{{ session('status') }}</div> @endif
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <ul class="divide-y">
                    @foreach ($tickets as $ticket)
                        <li class="py-2 flex justify-between">
                            <a href="{{ route('helpdesk-tickets.show', $ticket) }}" class="text-blue-600">{{ $ticket->subject }}</a>
                            <span>{{ $ticket->status }} — {{ $ticket->assignee?->name ?? 'Belum ditugaskan' }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="mt-4">{{ $tickets->links() }}</div>
        </div>
    </div>
</x-app-layout>
