<x-app-layout>
    <x-slot name="header"><span class="text-sm text-slate-500">Data karyawan</span></x-slot>

    <div class="space-y-5">
        <x-alert :message="session('status')" />
        <x-alert type="error" :message="session('error')" />

        <x-page-header
            title="Karyawan"
            description="Kelola profil, penempatan, dan status kerja karyawan."
            :breadcrumb="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Karyawan', 'url' => route('employees.index')]]"
        >
            <x-slot name="actions">
                <a href="{{ route('employees.create') }}" class="hris-btn-primary">Karyawan Baru</a>
            </x-slot>
        </x-page-header>

        <x-card>
            <div class="overflow-x-auto">
                <table class="hris-table">
                    <thead>
                        <tr>
                            <th class="hris-th">No. Karyawan</th><th class="hris-th">Nama</th>
                            <th class="hris-th">Departemen</th><th class="hris-th">Jabatan</th>
                            <th class="hris-th">Status</th><th class="hris-th">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($employees as $employee)
                            <tr class="border-t border-slate-100 hover:bg-slate-50 transition-colors">
                                <td class="hris-td font-mono text-xs">{{ $employee->employee_number }}</td>
                                <td class="hris-td font-medium text-navy-900">{{ $employee->full_name }}</td>
                                <td class="hris-td">{{ $employee->department?->name ?: '-' }}</td>
                                <td class="hris-td">{{ $employee->position?->title ?: '-' }}</td>
                                <td class="hris-td">
                                    <span @class([
                                        'rounded-full px-2 py-1 text-xs font-medium',
                                        'bg-emerald-50 text-emerald-700' => $employee->employment_status === 'active',
                                        'bg-slate-100 text-slate-600' => $employee->employment_status !== 'active',
                                        'bg-maroon-50 text-maroon-700' => $employee->employment_status === 'pending',
                                    ])>{{ $employee->employment_status }}</span>
                                </td>
                                <td class="hris-td">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('employees.show', $employee) }}" class="text-sm text-navy-700 hover:underline">Lihat</a>
                                        <a href="{{ route('employees.edit', $employee) }}" class="text-sm text-navy-700 hover:underline">Edit</a>
                                        <form method="POST" action="{{ route('employees.destroy', $employee) }}">
                                            @csrf @method('DELETE')
                                            <button class="text-sm text-maroon-700 hover:underline" onclick="return confirm('Hapus karyawan ini?')">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="hris-td text-slate-500">Belum ada karyawan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $employees->links() }}</div>
        </x-card>
    </div>
</x-app-layout>