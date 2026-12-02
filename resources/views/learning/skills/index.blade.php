<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Skills</h2></x-slot>
    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <a href="{{ route('skills.create') }}" class="mb-4 inline-block bg-blue-600 text-white px-4 py-2 rounded">Skill Baru</a>
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <ul class="divide-y">
                    @foreach ($skills as $skill)
                        <li class="py-2 flex justify-between">
                            <span>{{ $skill->name }} ({{ $skill->code }}) — {{ $skill->category }}</span>
                            <a href="{{ route('skills.edit', $skill) }}" class="text-blue-600">Edit</a>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="mt-4">{{ $skills->links() }}</div>
        </div>
    </div>
</x-app-layout>
