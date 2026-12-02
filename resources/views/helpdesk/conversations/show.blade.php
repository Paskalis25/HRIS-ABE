<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $helpdeskConversation->title }}</h2></x-slot>
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status')) <div class="text-green-600">{{ session('status') }}</div> @endif
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                @foreach ($helpdeskConversation->messages as $message)
                    <div class="border-b pb-3">
                        <p class="text-sm text-gray-500">{{ $message->sender_type }}</p>
                        <p class="whitespace-pre-line">{{ $message->content }}</p>
                        @if ($message->sources)
                            <ul class="text-xs text-gray-500 mt-1">
                                @foreach ($message->sources as $source)
                                    <li>Sumber: {{ $source['document'] ?? '-' }} v{{ $source['version'] ?? '-' }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endforeach
            </div>
            @if ($helpdeskConversation->tickets->isNotEmpty())
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold">Tiket terkait</h3>
                    @foreach ($helpdeskConversation->tickets as $ticket)
                        <p>{{ $ticket->subject }} — {{ $ticket->status }}</p>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
