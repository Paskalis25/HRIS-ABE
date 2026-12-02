<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">New Application</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('candidate-applications.store') }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium">Candidate</label>
                    <select name="candidate_id" class="mt-1 w-full border-gray-300 rounded" required>
                        @foreach ($candidates as $c)
                            <option value="{{ $c->id }}">{{ $c->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium">Job Posting</label>
                    <select name="job_posting_id" class="mt-1 w-full border-gray-300 rounded">
                        <option value="">-- none --</option>
                        @foreach ($postings as $p)
                            <option value="{{ $p->id }}">{{ $p->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium">Job Requisition</label>
                    <select name="job_requisition_id" class="mt-1 w-full border-gray-300 rounded">
                        <option value="">-- none --</option>
                        @foreach ($requisitions as $r)
                            <option value="{{ $r->id }}">{{ $r->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium">Stage</label>
                        <select name="stage" class="mt-1 w-full border-gray-300 rounded" required>
                            @foreach (['applied','screening','interview','shortlisted','rejected','hired'] as $s)
                                <option value="{{ $s }}">{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Status</label>
                        <select name="status" class="mt-1 w-full border-gray-300 rounded" required>
                            @foreach (['active','rejected','hired'] as $s)
                                <option value="{{ $s }}">{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
            </form>
        </div>
    </div>
</x-app-layout>
