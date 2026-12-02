<x-app-layout>
    <x-slot name="header"><span class="text-sm text-slate-500">Recruitment</span></x-slot>

    <div class="space-y-5">
        <x-alert :message="session('status')" />
        <x-alert type="error" :message="session('error')" />

        <x-page-header
            title="Kandidat"
            description="Profil kandidat dan sumber data rekrutmen."
            :breadcrumb="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Kandidat', 'url' => route('candidates.index')]]"
        >
            <x-slot name="actions">
                <a href="{{ route('candidates.create') }}" class="hris-btn-primary">Kandidat Baru</a>
            </x-slot>
        </x-page-header>

        <x-card>
            <div class="overflow-x-auto">
                <table class="hris-table">
                    <thead><tr><th class="hris-th">Nama</th><th class="hris-th">Email</th><th class="hris-th">Sumber</th><th class="hris-th">Perusahaan</th><th class="hris-th">Aksi</th></tr></thead>
                    <tbody>
                        @forelse ($candidates as $candidate)
                            <tr class="border-t border-slate-100">
                                <td class="hris-td font-medium text-navy-900">{{ $candidate->full_name }}</td>
                                <td class="hris-td">{{ $candidate->email ?: '-' }}</td>
                                <td class="hris-td">{{ $candidate->source ?: '-' }}</td>
                                <td class="hris-td">{{ $candidate->current_company ?: '-' }}</td>
                                <td class="hris-td"><a href="{{ route('candidates.edit', $candidate) }}" class="text-sm text-navy-700 hover:underline">Edit</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="hris-td text-slate-500">Belum ada kandidat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $candidates->links() }}</div>
        </x-card>
    </div>
</x-app-layout>
