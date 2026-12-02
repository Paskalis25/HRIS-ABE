<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Agent Run</h2></x-slot>
    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status')) <div class="text-green-600">{{ session('status') }}</div> @endif
            @if (session('error')) <div class="text-red-600">{{ session('error') }}</div> @endif
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p><strong>Agent:</strong> {{ $agentRun->agent_type }}</p>
                <p><strong>Tujuan:</strong> {{ $agentRun->goal }}</p>
                <p><strong>Status:</strong> {{ $agentRun->status }}</p>
                <p><strong>Pemrakarsa:</strong> {{ $agentRun->initiator?->name }}</p>
                @if ($agentRun->error) <p class="text-red-600">{{ $agentRun->error }}</p> @endif
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-2">Langkah & Tool Call</h3>
                <ul class="divide-y">
                    @foreach ($agentRun->steps as $step)
                        <li class="py-2">
                            #{{ $step->step_index }} {{ $step->tool_name }} — {{ $step->status }}
                            ({{ $step->duration_ms }} ms)
                        </li>
                    @endforeach
                </ul>
                <p class="mt-2 text-sm text-gray-500">Tool calls tercatat: {{ $agentRun->toolCalls->count() }}</p>
            </div>

            @if ($agentRun->knowledgeSources->isNotEmpty())
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold mb-2">Sumber Pengetahuan</h3>
                    <ul class="list-disc pl-5">
                        @foreach ($agentRun->knowledgeSources as $source)
                            <li>{{ $source->source_title }} v{{ $source->version }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @foreach ($agentRun->approvals as $approval)
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold mb-2">Approval: {{ $approval->action }} — {{ $approval->status }}</h3>
                    @if ($approval->status === 'pending' && auth()->user()?->can('agents.approve_actions'))
                        <form method="POST" action="{{ route('agent-approvals.decide', $approval) }}" class="flex gap-2">
                            @csrf @method('PATCH')
                            <select name="status" class="border-gray-300 rounded">
                                <option value="approved">approved</option>
                                <option value="rejected">rejected</option>
                            </select>
                            <input name="reason" placeholder="Alasan" class="border-gray-300 rounded">
                            <button class="bg-blue-600 text-white px-4 py-2 rounded">Proses</button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
