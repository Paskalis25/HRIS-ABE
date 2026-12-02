<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Ajukan Cuti</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if (session('error')) <div class="mb-4 text-red-600">{{ session('error') }}</div> @endif
            <form method="POST" action="{{ route('leave-requests.store') }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                @csrf
                @if ($employees->isNotEmpty())
                    <div>
                        <label class="block text-sm font-medium">Karyawan</label>
                        <select name="employee_id" class="mt-1 w-full border-gray-300 rounded" required>
                            @foreach ($employees as $e)
                                <option value="{{ $e->id }}">{{ $e->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div>
                    <label class="block text-sm font-medium">Jenis Cuti</label>
                    <select name="leave_type_id" class="mt-1 w-full border-gray-300 rounded" required>
                        @foreach ($leaveTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->name }} (sisa {{ $balances->firstWhere('leave_type_id', $type->id)?->remaining ?? 0 }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium">Mulai</label>
                        <input type="date" name="start_date" class="mt-1 w-full border-gray-300 rounded" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Selesai</label>
                        <input type="date" name="end_date" class="mt-1 w-full border-gray-300 rounded" required>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium">Alasan</label>
                    <textarea name="reason" class="mt-1 w-full border-gray-300 rounded"></textarea>
                </div>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Kirim</button>
            </form>
        </div>
    </div>
</x-app-layout>
