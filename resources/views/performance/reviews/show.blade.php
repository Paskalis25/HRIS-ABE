<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Review</h2></x-slot>
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status')) <div class="text-green-600">{{ session('status') }}</div> @endif
            @if (session('error')) <div class="text-red-600">{{ session('error') }}</div> @endif
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p><strong>Karyawan:</strong> {{ $performanceReview->employee?->full_name }}</p>
                <p><strong>Siklus:</strong> {{ $performanceReview->cycle?->name }}</p>
                <p><strong>Status:</strong> {{ $performanceReview->status }}</p>
                <p><strong>Draf:</strong> {{ $performanceReview->draft_content }}</p>
                <p><strong>Final:</strong> {{ $performanceReview->final_content }}</p>
            </div>
            @if ($performanceReview->status === 'draft')
                <form method="POST" action="{{ route('performance.reviews.draft', $performanceReview) }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-2">
                    @csrf @method('PATCH')
                    <textarea name="draft_content" class="w-full border-gray-300 rounded" rows="6">{{ $performanceReview->draft_content }}</textarea>
                    <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan Draf</button>
                </form>
                <form method="POST" action="{{ route('performance.reviews.submit', $performanceReview) }}" class="bg-white shadow-sm sm:rounded-lg p-6">
                    @csrf @method('PATCH')
                    <button class="bg-green-600 text-white px-4 py-2 rounded">Kirim untuk Persetujuan</button>
                </form>
            @endif
            @foreach ($performanceReview->approvals as $approval)
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <p>Approval: {{ $approval->status }} oleh {{ $approval->approver?->name }}</p>
                    @if ($approval->status === 'pending' && auth()->user()?->can('performance.approve'))
                        <form method="POST" action="{{ route('performance-review-approvals.decide', $approval) }}" class="flex gap-2 mt-2">
                            @csrf @method('PATCH')
                            <select name="status" class="border-gray-300 rounded"><option value="approved">approved</option><option value="rejected">rejected</option></select>
                            <input name="notes" placeholder="Catatan" class="border-gray-300 rounded">
                            <button class="bg-blue-600 text-white px-4 py-2 rounded">Proses</button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
