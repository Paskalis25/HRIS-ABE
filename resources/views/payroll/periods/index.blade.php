<x-app-layout>
    <x-slot name="header"><span class="text-sm text-slate-500">Payroll</span></x-slot>

    <div class="space-y-5">
        <x-alert :message="session('status')" />
        <x-alert type="error" :message="session('error')" />

        <x-page-header
            title="Periode Payroll"
            description="Slip gaji tersedia sesuai hak akses Anda."
            :breadcrumb="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Payroll', 'url' => route('payroll.periods.index')]]"
        />

        <x-card>
            <div class="overflow-x-auto">
                <table class="hris-table">
                    <thead><tr><th class="hris-th">Periode</th><th class="hris-th">Rentang</th><th class="hris-th">Status</th><th class="hris-th">Aksi</th></tr></thead>
                    <tbody>
                        @forelse ($periods as $period)
                            <tr class="border-t border-slate-100">
                                <td class="hris-td font-medium text-navy-900">{{ $period->name }}</td>
                                <td class="hris-td">{{ $period->start_date->format('Y-m-d') }} s/d {{ $period->end_date->format('Y-m-d') }}</td>
                                <td class="hris-td">{{ $period->status }}</td>
                                <td class="hris-td"><a href="{{ route('payroll.periods.show', $period) }}" class="text-sm text-navy-700 hover:underline">Lihat slip</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="hris-td text-slate-500">Belum ada periode payroll.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $periods->links() }}</div>
        </x-card>
    </div>
</x-app-layout>
