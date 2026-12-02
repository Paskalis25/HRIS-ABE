<x-app-layout>
    <x-slot name="header"><span class="text-sm text-slate-500">Recruitment</span></x-slot>

    <div class="space-y-5">
        <x-alert :message="session('status')" />
        <x-alert type="error" :message="session('error')" />

        <x-page-header
            title="Lamaran"
            description="Tahapan seleksi dan status approval shortlist."
            :breadcrumb="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Lamaran', 'url' => route('candidate-applications.index')]]"
        >
            <x-slot name="actions">
                <a href="{{ route('candidate-applications.create') }}" class="hris-btn-primary">Lamaran Baru</a>
            </x-slot>
        </x-page-header>

        <x-card>
            <div class="overflow-x-auto">
                <table class="hris-table">
                    <thead>
                        <tr><th class="hris-th">Kandidat</th><th class="hris-th">Lowongan</th><th class="hris-th">Tahap</th><th class="hris-th">Status</th><th class="hris-th">Approval</th><th class="hris-th">Aksi</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($applications as $app)
                            <tr class="border-t border-slate-100">
                                <td class="hris-td font-medium text-navy-900">{{ $app->candidate?->full_name }}</td>
                                <td class="hris-td">{{ $app->posting?->title ?: 'General' }}</td>
                                <td class="hris-td">{{ $app->stage }}</td>
                                <td class="hris-td">{{ $app->status }}</td>
                                <td class="hris-td">{{ $app->shortlist_approved_at?->format('Y-m-d') ?: '-' }}</td>
                                <td class="hris-td"><a href="{{ route('candidate-applications.show', $app) }}" class="text-sm text-navy-700 hover:underline">Lihat</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="hris-td text-slate-500">Belum ada lamaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $applications->links() }}</div>
        </x-card>
    </div>
</x-app-layout>
