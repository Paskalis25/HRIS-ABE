<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $period->name }}</h2></x-slot>
    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if (session('status')) <div class="mb-4 text-green-600">{{ session('status') }}</div> @endif
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p><strong>Periode:</strong> {{ $period->start_date->format('Y-m-d') }} s/d {{ $period->end_date->format('Y-m-d') }}</p>
                <p><strong>Status:</strong> {{ $period->status }}</p>
            </div>
            <div class="bg-white shadow-sm sm:rounded-lg p-6 mt-4">
                <table class="min-w-full">
                    <thead class="bg-gray-50"><tr><th class="px-4 py-2 text-left">Karyawan</th><th class="px-4 py-2 text-left">Net</th><th class="px-4 py-2"></th></tr></thead>
                    <tbody>
                        @foreach ($records as $record)
                            <tr class="border-t">
                                <td class="px-4 py-2">{{ $record->employee?->full_name }}</td>
                                <td class="px-4 py-2">{{ number_format($record->net, 2) }} {{ $record->currency }}</td>
                                <td class="px-4 py-2"><a href="{{ route('payroll.records.show', $record) }}" class="text-blue-600">Slip</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">{{ $records->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
