<x-app-layout>
    <x-slot name="header"><span class="text-sm text-slate-500">Manajemen organisasi</span></x-slot>

    <div class="space-y-5">
        <x-alert :message="session('status')" />
        <x-alert type="error" :message="session('error')" />

        <x-page-header
            title="Jabatan"
            description="Daftar posisi dan level dalam organisasi."
            :breadcrumb="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Jabatan', 'url' => route('positions.index')]]"
        >
            <x-slot name="actions">
                <a href="{{ route('positions.create') }}" class="hris-btn-primary">Jabatan Baru</a>
            </x-slot>
        </x-page-header>

        <x-card>
            <div class="overflow-x-auto">
                <table class="hris-table">
                    <thead><tr><th class="hris-th">Judul</th><th class="hris-th">Kode</th><th class="hris-th">Departemen</th><th class="hris-th">Level</th><th class="hris-th">Aksi</th></tr></thead>
                    <tbody>
                        @forelse ($positions as $position)
                            <tr class="border-t border-slate-100">
                                <td class="hris-td font-medium text-navy-900">{{ $position->title }}</td>
                                <td class="hris-td">{{ $position->code ?: '-' }}</td>
                                <td class="hris-td">{{ $position->department?->name ?: '-' }}</td>
                                <td class="hris-td">{{ $position->level ?: '-' }}</td>
                                <td class="hris-td">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('positions.edit', $position) }}" class="text-sm text-navy-700 hover:underline">Edit</a>
                                        <form method="POST" action="{{ route('positions.destroy', $position) }}">
                                            @csrf @method('DELETE')
                                            <button class="text-sm text-maroon-700 hover:underline" onclick="return confirm('Hapus jabatan ini?')">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="hris-td text-slate-500">Belum ada jabatan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $positions->links() }}</div>
        </x-card>
    </div>
</x-app-layout>
