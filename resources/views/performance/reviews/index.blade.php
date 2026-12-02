<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Performance Reviews</h2></x-slot>
    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <ul class="divide-y">
                    @foreach ($reviews as $review)
                        <li class="py-2">
                            <a href="{{ route('performance.reviews.show', $review) }}" class="text-blue-600">{{ $review->employee?->full_name }} — {{ $review->cycle?->name }}</a>
                            — {{ $review->status }}
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="mt-4">{{ $reviews->links() }}</div>
        </div>
    </div>
</x-app-layout>
