<x-app-layout>
    <x-slot name="header"><span class="text-sm text-slate-500">Manajemen organisasi</span></x-slot>

    <div class="space-y-5">
        <x-alert :message="session('status')" />
        <x-alert type="error" :message="session('error')" />

        <x-page-header
            title="Departemen"
            description="Kelola unit organisasi dan hierarkinya."
            :breadcrumb="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Departemen', 'url' => route('departments.index')]]"
        >
            <x-slot name="actions">
                <a href="{{ route('departments.create') }}" class="hris-btn-primary">Departemen Baru</a>
            </x-slot>
        </x-page-header>

        <x-card>
            <div class="overflow-x-auto">
                <table class="hris-table">
                    <thead><tr><th class="hris-th">Nama</th><th class="hris-th">Kode</th><th class="hris-th">Parent</th><th class="hris-th">Aksi</th></tr></thead>
                    <tbody>
                        @forelse ($departments as $department)
                            <tr class="border-t border-slate-100">
                                <td class="hris-td font-medium text-navy-900">{{ $department->name }}</td>
                                <td class="hris-td">{{ $department->code ?: '-' }}</td>
                                <td class="hris-td">{{ $department->parent?->name ?: '-' }}</td>
                                <td class="hris-td">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('departments.edit', $department) }}" class="text-sm text-navy-700 hover:underline">Edit</a>
                                        <form method="POST" action="{{ route('departments.destroy', $department) }}">
                                            @csrf @method('DELETE')
                                            <button class="text-sm text-maroon-700 hover:underline" onclick="return confirm('Hapus departemen ini?')">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="hris-td text-slate-500">Belum ada departemen.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $departments->links() }}</div>
        </x-card>
    </div>
</x-app-layout>
