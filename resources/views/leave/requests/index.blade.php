<x-app-layout>
    <x-slot name="header"><span class="text-sm text-slate-500">Cuti & Benefit</span></x-slot>

    <div class="space-y-5">
        <x-alert :message="session('status')" />
        <x-alert type="error" :message="session('error')" />

        <x-page-header
            title="Pengajuan Cuti"
            description="Ajukan dan pantau persetujuan cuti."
            :breadcrumb="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Cuti', 'url' => route('leave-requests.index')]]"
        >
            <x-slot name="actions">
                <a href="{{ route('leave-requests.create') }}" class="hris-btn-primary">Ajukan Cuti</a>
            </x-slot>
        </x-page-header>

        <x-card>
            <div class="overflow-x-auto">
                <table class="hris-table">
                    <thead><tr><th class="hris-th">Karyawan</th><th class="hris-th">Jenis Cuti</th><th class="hris-th">Tanggal</th><th class="hris-th">Hari</th><th class="hris-th">Status</th><th class="hris-th">Aksi</th></tr></thead>
                    <tbody>
                        @forelse ($requests as $request)
                            <tr class="border-t border-slate-100 hover:bg-slate-50 transition-colors">
                                <td class="hris-td font-medium text-navy-900">{{ $request->employee?->full_name }}</td>
                                <td class="hris-td">{{ $request->leaveType?->name }}</td>
                                <td class="hris-td">{{ $request->start_date->format('d M Y') }} s/d {{ $request->end_date->format('d M Y') }}</td>
                                <td class="hris-td">{{ $request->days }}</td>
                                <td class="hris-td">
                                    <span @class([
                                        'rounded-full px-2 py-1 text-xs font-medium',
                                        'bg-emerald-50 text-emerald-700' => $request->status === 'approved',
                                        'bg-amber-50 text-amber-700' => $request->status === 'pending',
                                        'bg-slate-100 text-slate-600' => ! in_array($request->status, ['approved', 'pending']),
                                    ])>{{ $request->status }}</span>
                                </td>
                                <td class="hris-td"><a href="{{ route('leave-requests.show', $request) }}" class="text-sm text-navy-700 hover:underline">Lihat</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="hris-td text-slate-500">Belum ada pengajuan cuti.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $requests->links() }}</div>
        </x-card>
    </div>
</x-app-layout>