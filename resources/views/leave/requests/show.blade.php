<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Pengajuan Cuti</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
            @if (session('status')) <div class="text-green-600">{{ session('status') }}</div> @endif
            @if (session('error')) <div class="text-red-600">{{ session('error') }}</div> @endif
            <p><strong>Karyawan:</strong> {{ $leaveRequest->employee?->full_name }}</p>
            <p><strong>Jenis:</strong> {{ $leaveRequest->leaveType?->name }}</p>
            <p><strong>Tanggal:</strong> {{ $leaveRequest->start_date->format('Y-m-d') }} s/d {{ $leaveRequest->end_date->format('Y-m-d') }}</p>
            <p><strong>Hari:</strong> {{ $leaveRequest->days }}</p>
            <p><strong>Alasan:</strong> {{ $leaveRequest->reason }}</p>
            <p><strong>Status:</strong> {{ $leaveRequest->status }}</p>

            @if (auth()->user()?->can('leave.manage') || auth()->user()?->hasRole('hr_admin'))
                @if ($leaveRequest->status === 'pending')
                    <form method="POST" action="{{ route('leave-requests.decide', $leaveRequest) }}" class="border-t pt-4 space-y-2">
                        @csrf @method('PATCH')
                        <select name="status" class="border-gray-300 rounded">
                            <option value="approved">approved</option>
                            <option value="rejected">rejected</option>
                        </select>
                        <input name="notes" placeholder="Catatan" class="w-full border-gray-300 rounded">
                        <button class="bg-blue-600 text-white px-4 py-2 rounded">Proses</button>
                    </form>
                @endif
            @endif

            @if ($leaveRequest->status === 'pending' && (! auth()->user()?->can('leave.manage')))
                <form method="POST" action="{{ route('leave-requests.cancel', $leaveRequest) }}" class="border-t pt-4">
                    @csrf @method('PATCH')
                    <button class="bg-red-600 text-white px-4 py-2 rounded">Batalkan</button>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>
