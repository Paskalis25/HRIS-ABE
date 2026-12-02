<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Audit</h2></x-slot>
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 bg-white shadow-sm sm:rounded-lg p-6">
            <p><strong>Aksi:</strong> {{ $auditLog->action }}</p>
            <p><strong>Aktor:</strong> {{ $auditLog->user?->name ?? $auditLog->actor_type }}</p>
            <p><strong>Entitas:</strong> {{ $auditLog->entity_type }} #{{ $auditLog->entity_id }}</p>
            <p><strong>Status:</strong> {{ $auditLog->status }}</p>
            <p><strong>Correlation ID:</strong> {{ $auditLog->correlation_id }}</p>
            <p><strong>IP:</strong> {{ $auditLog->ip_address }}</p>
            <pre class="mt-3 text-xs text-gray-600">{{ json_encode($auditLog->metadata ?? [], JSON_PRETTY_PRINT) }}</pre>
        </div>
    </div>
</x-app-layout>
