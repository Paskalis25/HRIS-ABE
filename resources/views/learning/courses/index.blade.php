<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Katalog Kursus</h2></x-slot>
    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <a href="{{ route('learning-courses.create') }}" class="mb-4 inline-block bg-blue-600 text-white px-4 py-2 rounded">Kursus Baru</a>
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <ul class="divide-y">
                    @foreach ($courses as $course)
                        <li class="py-2 flex justify-between">
                            <span>{{ $course->title }} ({{ $course->code }}) — {{ $course->duration_hours }} jam — {{ $course->status }}</span>
                            <a href="{{ route('learning-courses.edit', $course) }}" class="text-blue-600">Edit</a>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="mt-4">{{ $courses->links() }}</div>
        </div>
    </div>
</x-app-layout>
