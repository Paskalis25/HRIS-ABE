<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Panduan Pengguna</h2></x-slot>
    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <ul class="divide-y">
                    @foreach ($guides as $slug => $title)
                        <li class="py-2">
                            <a href="{{ route('guides.show', $slug) }}" class="text-blue-600">{{ $title }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
