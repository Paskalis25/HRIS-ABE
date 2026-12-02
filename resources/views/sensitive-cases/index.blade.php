<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Kasus Sensitif</h2></x-slot>
    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if (session('status')) <div class="mb-4 text-green-600">{{ session('status') }}</div> @endif
            @can('sensitive_cases.submit')
                <a href="{{ route('sensitive-cases.create') }}" class="mb-4 inline-block bg-blue-600 text-white px-4 py-2 rounded">Lapor Kasus</a>
            @endcan
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <ul class="divide-y">
                    @foreach ($cases as $case)
                        <li class="py-2">
                            <a href="{{ route('sensitive-cases.show', $case) }}" class="text-blue-600">{{ $case->code }} — {{ $case->subject }}</a>
                            — {{ $case->category }} — {{ $case->status }} — {{ $case->classification }}
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="mt-4">{{ $cases->links() }}</div>
        </div>
    </div>
</x-app-layout>
