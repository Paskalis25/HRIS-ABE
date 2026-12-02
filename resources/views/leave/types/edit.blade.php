<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Jenis Cuti</h2></x-slot>
    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('leave-types.update', $leaveType) }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-3">
                @csrf @method('PUT')
                <input name="name" value="{{ old('name', $leaveType->name) }}" class="w-full border-gray-300 rounded" required>
                <input name="code" value="{{ old('code', $leaveType->code) }}" class="w-full border-gray-300 rounded" required>
                <input name="default_days" type="number" value="{{ old('default_days', $leaveType->default_days) }}" class="w-full border-gray-300 rounded" required>
                <label class="block text-sm"><input type="checkbox" name="is_paid" value="1" @checked($leaveType->is_paid)> Berbayar</label>
                <label class="block text-sm"><input type="checkbox" name="requires_approval" value="1" @checked($leaveType->requires_approval)> Perlu persetujuan</label>
                <textarea name="description" class="w-full border-gray-300 rounded">{{ old('description', $leaveType->description) }}</textarea>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
            </form>
        </div>
    </div>
</x-app-layout>
