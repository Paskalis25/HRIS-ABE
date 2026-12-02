<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Slip Gaji</h2></x-slot>
    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 bg-white shadow-sm sm:rounded-lg p-6">
            <p><strong>Karyawan:</strong> {{ $payrollRecord->employee?->full_name }}</p>
            <p><strong>Periode:</strong> {{ $payrollRecord->period?->name }}</p>
            <p><strong>Gross:</strong> {{ number_format($payrollRecord->gross, 2) }} {{ $payrollRecord->currency }}</p>
            <p><strong>Potongan:</strong> {{ number_format($payrollRecord->deductions, 2) }} {{ $payrollRecord->currency }}</p>
            <p><strong>Net:</strong> {{ number_format($payrollRecord->net, 2) }} {{ $payrollRecord->currency }}</p>
            <p><strong>Status:</strong> {{ $payrollRecord->status }}</p>
        </div>
    </div>
</x-app-layout>
