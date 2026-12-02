<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Permintaan Perubahan Kritis</h2></x-slot>
    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if (session('status')) <div class="mb-4 text-green-600">{{ session('status') }}</div> @endif
            @if (session('error')) <div class="mb-4 text-red-600">{{ session('error') }}</div> @endif
            <a href="{{ route('hr-data.change-requests.create') }}" class="mb-4 inline-block bg-blue-600 text-white px-4 py-2 rounded">Permintaan Baru</a>
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <ul class="divide-y">
                    @foreach ($requests as $item)
                        <li class="py-2 flex justify-between">
                            <span>{{ $item->employee?->full_name }} — {{ $item->field }}: {{ $item->old_value }} → {{ $item->new_value }} — {{ $item->status }}</span>
                            @if ($item->status === 'pending' && auth()->user()?->can('employees.approve_changes'))
                                <form method="POST" action="{{ route('hr-data.change-requests.decide', $item) }}" class="flex gap-1">
                                    @csrf @method('PATCH')
                                    <select name="status" class="border-gray-300 rounded"><option value="approved">approved</option><option value="rejected">rejected</option></select>
                                    <button class="text-blue-600">Proses</button>
                                </form>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="mt-4">{{ $requests->links() }}</div>
        </div>
    </div>
</x-app-layout>
