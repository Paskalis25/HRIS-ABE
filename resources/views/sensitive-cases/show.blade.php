<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $sensitiveCase->code }}</h2></x-slot>
    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status')) <div class="text-green-600">{{ session('status') }}</div> @endif
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p><strong>Subjek:</strong> {{ $sensitiveCase->subject }}</p>
                <p><strong>Kategori:</strong> {{ $sensitiveCase->category }}</p>
                <p><strong>Klasifikasi:</strong> {{ $sensitiveCase->classification }}</p>
                <p><strong>Status:</strong> {{ $sensitiveCase->status }}</p>
                @if ($canViewContent)
                    <p><strong>Detail:</strong> {{ $sensitiveCase->description }}</p>
                @else
                    <p class="text-sm text-gray-500">Detail kasus hanya dapat dilihat oleh petugas yang ditugaskan.</p>
                @endif
            </div>

            @if ($canViewContent)
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold">Penugasan</h3>
                    <ul class="divide-y">
                        @foreach ($sensitiveCase->assignments as $assignment)
                            <li class="py-1">{{ $assignment->user?->name }} — {{ $assignment->role }}</li>
                        @endforeach
                    </ul>
                    @if ($users->isNotEmpty())
                        <form method="POST" action="{{ route('sensitive-cases.assign', $sensitiveCase) }}" class="mt-3 flex gap-2">
                            @csrf
                            <select name="user_id" class="border-gray-300 rounded">
                                @foreach ($users as $u)<option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach
                            </select>
                            <button class="bg-blue-600 text-white px-4 py-2 rounded">Tugaskan</button>
                        </form>
                    @endif
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold">Catatan</h3>
                    @foreach ($sensitiveCase->notes as $note)
                        <p class="py-1 border-b">{{ $note->author?->name }}: {{ $note->content }}</p>
                    @endforeach
                    <form method="POST" action="{{ route('sensitive-cases.notes', $sensitiveCase) }}" class="mt-3">
                        @csrf
                        <textarea name="content" placeholder="Catatan tindak lanjut" class="w-full border-gray-300 rounded"></textarea>
                        <button class="mt-2 bg-blue-600 text-white px-4 py-2 rounded">Tambah Catatan</button>
                    </form>
                </div>
            @endif

            @if (auth()->user()?->can('sensitive_cases.manage'))
                <form method="POST" action="{{ route('sensitive-cases.status', $sensitiveCase) }}" class="bg-white shadow-sm sm:rounded-lg p-6 flex gap-2">
                    @csrf @method('PATCH')
                    <select name="status" class="border-gray-300 rounded">
                        @foreach (['open','assigned','in_progress','resolved','closed'] as $s)<option value="{{ $s }}" @selected($sensitiveCase->status === $s)>{{ $s }}</option>@endforeach
                    </select>
                    <button class="bg-blue-600 text-white px-4 py-2 rounded">Update Status</button>
                </form>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold">Jejak Akses</h3>
                @foreach ($sensitiveCase->events as $event)
                    <p class="py-1 text-sm text-gray-600">{{ $event->event }} — {{ $event->actor?->name ?? 'sistem' }} — {{ $event->created_at->format('Y-m-d H:i') }}</p>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
