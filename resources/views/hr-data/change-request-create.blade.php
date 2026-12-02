<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Permintaan Perubahan Baru</h2></x-slot>
    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('hr-data.change-requests.store') }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-3">
                @csrf
                <select name="employee_id" class="w-full border-gray-300 rounded">
                    @foreach ($employees as $e)<option value="{{ $e->id }}">{{ $e->full_name }}</option>@endforeach
                </select>
                <select name="field" class="w-full border-gray-300 rounded">
                    @foreach (['email', 'phone', 'employment_status', 'department_id', 'position_id', 'manager_id'] as $f)<option value="{{ $f }}">{{ $f }}</option>@endforeach
                </select>
                <input name="new_value" placeholder="Nilai baru" class="w-full border-gray-300 rounded" required>
                <textarea name="reason" placeholder="Alasan" class="w-full border-gray-300 rounded"></textarea>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Kirim</button>
            </form>
        </div>
    </div>
</x-app-layout>
