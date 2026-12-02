<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Tanya HR</h2></x-slot>
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('helpdesk.conversations.ask') }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-3">
                @csrf
                <textarea name="question" rows="6" placeholder="Tulis pertanyaan Anda" class="w-full border-gray-300 rounded" required></textarea>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Kirim</button>
            </form>
        </div>
    </div>
</x-app-layout>
