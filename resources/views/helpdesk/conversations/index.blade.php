<x-app-layout>
    <x-slot name="header"><span class="text-sm text-slate-500">HR Helpdesk</span></x-slot>

    <div class="space-y-5">
        <x-alert :message="session('status')" />
        <x-alert type="error" :message="session('error')" />

        <x-page-header
            title="HR Helpdesk"
            description="Tanyakan kebijakan HR dan pantau jawaban beserta sumbernya."
            :breadcrumb="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Helpdesk', 'url' => route('helpdesk.conversations.index')]]"
        >
            <x-slot name="actions">
                <a href="{{ route('helpdesk.conversations.create') }}" class="hris-btn-primary">Tanya HR</a>
            </x-slot>
        </x-page-header>

        <x-card>
            <ul class="divide-y divide-slate-100">
                @forelse ($conversations as $conversation)
                    <li class="py-3 rounded-lg bg-slate-50 hover:bg-slate-100 transition-colors">
                        <a href="{{ route('helpdesk.conversations.show', $conversation) }}" class="flex items-center justify-between gap-3">
                            <span class="text-sm font-medium text-navy-900">{{ $conversation->title }}</span>
                            <span class="text-xs text-slate-500">
                                {{ $conversation->channel }} ·
                                <span @class=[
                                    'text-emerald-600' => $conversation->status === 'unread',
                                    'text-amber-600' => $conversation->status === 'read',
                                    'text-slate-500' => otherwise,
                                ]>{{$conversation->status}}</span>
                            </span>
                        </a>
                    </li>
                @empty
                    <li class="py-6 text-sm text-slate-500">Belum ada percakapan.</li>
                @endforelse
            </ul>
            <div class="mt-4">{{ $conversations->links() }}</div>
        </x-card>
    </div>
</x-app-layout>