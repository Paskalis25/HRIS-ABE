<x-app-layout>
    <x-slot name="header"><span class="text-sm text-slate-500">Onboarding</span></x-slot>

    <div class="space-y-5">
        <x-alert :message="session('status')" />
        <x-alert type="error" :message="session('error')" />

        <x-page-header
            title="Onboarding"
            description="Pantau checklist, dokumen, dan approval offer karyawan baru."
            :breadcrumb="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Onboarding', 'url' => route('onboarding-cases.index')]]"
        >
            <x-slot name="actions">
                <a href="{{ route('onboarding-cases.create') }}" class="hris-btn-primary">Case Baru</a>
            </x-slot>
        </x-page-header>

        <x-card>
            <div class="overflow-x-auto">
                <table class="hris-table">
                    <thead><tr><th class="hris-th">Karyawan</th><th class="hris-th">Status</th><th class="hris-th">Mulai</th><th class="hris-th">Target</th><th class="hris-th">Aksi</th></tr></thead>
                    <tbody>
                        @forelse ($cases as $case)
                            <tr class="border-t border-slate-100">
                                <td class="hris-td font-medium text-navy-900">{{ $case->employee?->full_name }}</td>
                                <td class="hris-td">{{ $case->status }}</td>
                                <td class="hris-td">{{ optional($case->start_date)->format('Y-m-d') ?: '-' }}</td>
                                <td class="hris-td">{{ optional($case->target_completion_date)->format('Y-m-d') ?: '-' }}</td>
                                <td class="hris-td"><a href="{{ route('onboarding-cases.show', $case) }}" class="text-sm text-navy-700 hover:underline">Lihat</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="hris-td text-slate-500">Belum ada case onboarding.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $cases->links() }}</div>
        </x-card>
    </div>
</x-app-layout>
