<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Kursus</h2></x-slot>
    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('learning-courses.update', $learningCourse) }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-3">
                @csrf @method('PUT')
                <input name="title" value="{{ $learningCourse->title }}" class="w-full border-gray-300 rounded" required>
                <input name="code" value="{{ $learningCourse->code }}" class="w-full border-gray-300 rounded" required>
                <input name="provider" value="{{ $learningCourse->provider }}" class="w-full border-gray-300 rounded">
                <input name="category" value="{{ $learningCourse->category }}" class="w-full border-gray-300 rounded">
                <input name="duration_hours" type="number" value="{{ $learningCourse->duration_hours }}" class="w-full border-gray-300 rounded" required>
                <textarea name="description" class="w-full border-gray-300 rounded">{{ $learningCourse->description }}</textarea>
                <select name="status" class="w-full border-gray-300 rounded">
                    <option value="active" @selected($learningCourse->status === 'active')>active</option>
                    <option value="archived" @selected($learningCourse->status === 'archived')>archived</option>
                </select>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
            </form>
        </div>
    </div>
</x-app-layout>
