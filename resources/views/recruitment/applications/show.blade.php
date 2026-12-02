<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Application Detail</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
            <p><strong>Candidate:</strong> {{ $candidateApplication->candidate?->full_name }}</p>
            <p><strong>Posting:</strong> {{ $candidateApplication->posting?->title ?? 'General' }}</p>
            <p><strong>Stage:</strong> {{ $candidateApplication->stage }}</p>
            <p><strong>Status:</strong> {{ $candidateApplication->status }}</p>
            <p><strong>Shortlist Approved:</strong> {{ $candidateApplication->shortlist_approved_at?->format('Y-m-d H:i') ?? '-' }}</p>

            <form method="POST" action="{{ route('candidate-applications.stage', $candidateApplication) }}" class="space-y-3 border-t pt-4">
                @csrf @method('PATCH')
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium">Stage</label>
                        <select name="stage" class="mt-1 w-full border-gray-300 rounded">
                            @foreach (['applied','screening','interview','shortlisted','rejected','hired'] as $s)
                                <option value="{{ $s }}" @selected($candidateApplication->stage === $s)>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Status</label>
                        <select name="status" class="mt-1 w-full border-gray-300 rounded">
                            @foreach (['active','rejected','hired'] as $s)
                                <option value="{{ $s }}" @selected($candidateApplication->status === $s)>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium">Screening Score</label>
                    <input type="number" name="screening_score" value="{{ $candidateApplication->screening_score }}" class="mt-1 w-full border-gray-300 rounded">
                </div>
                <div>
                    <label class="block text-sm font-medium">Screening Notes</label>
                    <textarea name="screening_notes" class="mt-1 w-full border-gray-300 rounded">{{ $candidateApplication->screening_notes }}</textarea>
                </div>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Update Stage</button>
            </form>

            <form method="POST" action="{{ route('candidate-applications.approve-shortlist', $candidateApplication) }}" class="border-t pt-4">
                @csrf @method('PATCH')
                <button class="bg-green-600 text-white px-4 py-2 rounded" @if ($candidateApplication->stage !== 'shortlisted') disabled @endif>
                    Approve Shortlist
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
