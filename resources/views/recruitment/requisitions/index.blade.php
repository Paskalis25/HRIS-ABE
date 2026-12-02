<x-app-layout>
    <x-slot name="header"><span class="text-sm text-slate-500">Recruitment</span></x-slot>

    <div class="space-y-5">
        <x-alert :message="session('status')" />
        <x-alert type="error" :message="session('error')" />

        <x-page-header
            title="Kebutuhan Posisi"
            description="Daftar requisition dan status persetujuannya."
            :breadcrumb="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Recruitment', 'url' => route('job-requisitions.index')]]"
        >
            <x-slot name="actions">
                <a href="{{ route('job-requisitions.create') }}" class="hris-btn-primary">Requisition Baru</a>
            </x-slot>
        </x-page-header>

        <x-card>
            <div class="overflow-x-auto">
                <table class="hris-table">
                    <thead><tr><th class="hris-th">Judul</th><th class="hris-th">Departemen</th><th class="hris-th">Status</th><th class="hris-th">Headcount</th><th class="hris-th">Aksi</th></tr></thead>
                    <tbody>
                        @forelse ($requisitions as $req)
                            <tr class="border-t border-slate-100">
                                <td class="hris-td font-medium text-navy-900">{{ $req->title }}</td>
                                <td class="hris-td">{{ $req->department?->name ?: '-' }}</td>
                                <td class="hris-td">{{ $req->status }}</td>
                                <td class="hris-td">{{ $req->headcount }}</td>
                                <td class="hris-td"><a href="{{ route('job-requisitions.edit', $req) }}" class="text-sm text-navy-700 hover:underline">Edit</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="hris-td text-slate-500">Belum ada requisition.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $requisitions->links() }}</div>
        </x-card>
    </div>
</x-app-layout>
