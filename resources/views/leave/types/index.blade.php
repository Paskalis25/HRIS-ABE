<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Jenis Cuti</h2></x-slot>
    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if (session('status')) <div class="mb-4 text-green-600">{{ session('status') }}</div> @endif
            <a href="{{ route('leave-types.create') }}" class="mb-4 inline-block bg-blue-600 text-white px-4 py-2 rounded">Jenis Baru</a>
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <ul class="divide-y">
                    @foreach ($leaveTypes as $type)
                        <li class="py-2 flex justify-between">
                            <span>{{ $type->name }} ({{ $type->code }}) — {{ $type->default_days }} hari</span>
                            <span class="space-x-2">
                                <a href="{{ route('leave-types.edit', $type) }}" class="text-blue-600">Edit</a>
                                <form action="{{ route('leave-types.destroy', $type) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600" onclick="return confirm('Hapus?')">Hapus</button>
                                </form>
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="mt-4">{{ $leaveTypes->links() }}</div>
        </div>
    </div>
</x-app-layout>
