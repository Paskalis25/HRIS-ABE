<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Jalankan Agent</h2></x-slot>
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('agent-runs.store') }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-3">
                @csrf
                <div>
                    <label class="block text-sm font-medium">Tipe Agent</label>
                    <select name="agent_type" class="mt-1 w-full border-gray-300 rounded">
                        @foreach (['helpdesk', 'employee', 'recruitment', 'hr_general'] as $type)
                            <option value="{{ $type }}">{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium">Tujuan</label>
                    <textarea name="goal" rows="3" class="mt-1 w-full border-gray-300 rounded" required></textarea>
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <input name="candidate_id" placeholder="Candidate ID" type="number" class="border-gray-300 rounded">
                    <input name="candidate_application_id" placeholder="Application ID" type="number" class="border-gray-300 rounded">
                    <input name="leave_type_id" placeholder="Leave Type ID" type="number" class="border-gray-300 rounded">
                </div>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Jalankan</button>
            </form>
        </div>
    </div>
</x-app-layout>
