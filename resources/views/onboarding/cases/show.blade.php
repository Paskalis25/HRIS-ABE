<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Onboarding Case</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="text-green-600">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="text-red-600">{{ session('error') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-2">Kesiapan Hari Pertama</h3>
                <p>Tugas selesai: {{ $readiness['tasks_done'] }}/{{ $readiness['tasks_total'] }}</p>
                <p>Dokumen wajib lengkap: {{ $readiness['documents_complete'] }}/{{ $readiness['documents_required'] }}</p>
                <p>Approval offer: {{ $readiness['offers_approved'] }}/{{ $readiness['offers_total'] }}</p>
                <p class="font-semibold {{ $readiness['is_ready'] ? 'text-green-600' : 'text-red-600' }}">
                    {{ $readiness['is_ready'] ? 'Siap' : 'Belum siap' }}
                </p>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p><strong>Employee:</strong> {{ $onboardingCase->employee?->full_name }}</p>
                <p><strong>Status:</strong> {{ $onboardingCase->status }}</p>
                <p><strong>Start:</strong> {{ optional($onboardingCase->start_date)->format('Y-m-d') }}</p>
                <p><strong>Target:</strong> {{ optional($onboardingCase->target_completion_date)->format('Y-m-d') }}</p>
                <a href="{{ route('onboarding-cases.edit', $onboardingCase) }}" class="text-blue-600">Edit</a>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-3">Tasks</h3>
                <form method="POST" action="{{ route('onboarding-cases.tasks.store', $onboardingCase) }}" class="mb-4 grid grid-cols-4 gap-2">
                    @csrf
                    <input name="title" placeholder="Title" class="border-gray-300 rounded" required>
                    <input name="due_date" type="date" class="border-gray-300 rounded">
                    <select name="status" class="border-gray-300 rounded">
                        @foreach (['pending','in_progress','done','cancelled'] as $s)
                            <option value="{{ $s }}">{{ $s }}</option>
                        @endforeach
                    </select>
                    <button class="bg-blue-600 text-white px-3 py-1 rounded">Add Task</button>
                </form>
                <ul class="space-y-2">
                    @foreach ($onboardingCase->tasks as $task)
                        <li class="flex items-center justify-between border-b pb-2">
                            <span>{{ $task->title }} — {{ $task->status }} ({{ optional($task->due_date)->format('Y-m-d') }})</span>
                            <form method="POST" action="{{ route('onboarding-tasks.update', $task) }}" class="flex gap-2">
                                @csrf @method('PATCH')
                                <select name="status" class="border-gray-300 rounded text-sm">
                                    @foreach (['pending','in_progress','done','cancelled'] as $s)
                                        <option value="{{ $s }}" @selected($task->status === $s)>{{ $s }}</option>
                                    @endforeach
                                </select>
                                <button class="text-blue-600 text-sm">Update</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-3">Documents</h3>
                <form method="POST" action="{{ route('onboarding-cases.documents.store', $onboardingCase) }}" class="mb-4 grid grid-cols-4 gap-2">
                    @csrf
                    <input name="name" placeholder="Document name" class="border-gray-300 rounded" required>
                    <select name="type" class="border-gray-300 rounded">
                        @foreach (['offer','contract','form','other'] as $t)
                            <option value="{{ $t }}">{{ $t }}</option>
                        @endforeach
                    </select>
                    <select name="status" class="border-gray-300 rounded">
                        @foreach (['pending','sent','signed','received'] as $s)
                            <option value="{{ $s }}">{{ $s }}</option>
                        @endforeach
                    </select>
                    <button class="bg-blue-600 text-white px-3 py-1 rounded">Add Doc</button>
                </form>
                <ul class="space-y-2">
                    @foreach ($onboardingCase->documents as $doc)
                        <li class="flex items-center justify-between border-b pb-2">
                            <span>{{ $doc->name }} ({{ $doc->type }}) — {{ $doc->status }}</span>
                            <form method="POST" action="{{ route('onboarding-documents.update', $doc) }}" class="flex gap-2">
                                @csrf @method('PATCH')
                                <select name="status" class="border-gray-300 rounded text-sm">
                                    @foreach (['pending','sent','signed','received'] as $s)
                                        <option value="{{ $s }}" @selected($doc->status === $s)>{{ $s }}</option>
                                    @endforeach
                                </select>
                                <button class="text-blue-600 text-sm">Update</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-3">Offer Approvals</h3>
                <form method="POST" action="{{ route('onboarding-cases.offer-approvals.store', $onboardingCase) }}" class="mb-4 flex gap-2">
                    @csrf
                    <input name="document_name" placeholder="Document name" class="border-gray-300 rounded flex-1" required>
                    <button class="bg-blue-600 text-white px-3 py-1 rounded">Request Approval</button>
                </form>
                <ul class="space-y-2">
                    @foreach ($onboardingCase->offerApprovals as $approval)
                        <li class="border-b pb-2">
                            <div class="flex items-center justify-between">
                                <span>{{ $approval->document_name }} — {{ $approval->status }}</span>
                                @if ($approval->status === 'pending')
                                    <form method="POST" action="{{ route('offer-approvals.update', $approval) }}" class="flex gap-2">
                                        @csrf @method('PATCH')
                                        <select name="status" class="border-gray-300 rounded text-sm">
                                            <option value="approved">approved</option>
                                            <option value="rejected">rejected</option>
                                        </select>
                                        <input name="notes" placeholder="Notes" class="border-gray-300 rounded text-sm">
                                        <button class="text-blue-600 text-sm">Decide</button>
                                    </form>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
                <p class="text-sm text-gray-500 mt-3">Offer/kontrak tidak boleh dikirim (status sent) sebelum approval disetujui.</p>
            </div>
        </div>
    </div>
</x-app-layout>
