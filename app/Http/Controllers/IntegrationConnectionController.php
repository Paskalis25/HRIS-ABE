<?php

namespace App\Http\Controllers;

use App\Models\IntegrationConnection;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class IntegrationConnectionController extends Controller
{
    public function __construct(private AuditLogger $audit) {}

    public function index()
    {
        $connections = IntegrationConnection::orderBy('name')->paginate(15);

        return view('integrations.index', compact('connections'));
    }

    public function create()
    {
        return view('integrations.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'provider' => ['required', 'string', 'max:100'],
            'status' => ['required', 'in:active,inactive'],
            'config' => ['nullable', 'string'],
            'credentials' => ['nullable', 'string'],
        ]);
        $config = [];
        if ($data['config'] ?? null) {
            foreach (explode("\n", $data['config']) as $line) {
                [$key, $value] = array_pad(explode('=', trim($line), 2), 2, '');
                if (trim($key) !== '') {
                    $config[trim($key)] = trim($value);
                }
            }
        }
        $connection = new IntegrationConnection([
            'name' => $data['name'],
            'provider' => $data['provider'],
            'status' => $data['status'],
            'config' => $config,
        ]);
        $connection->credentials = $data['credentials'] ?? null;
        $connection->save();
        $this->audit->log('integration.created', IntegrationConnection::class, $connection->id);

        return redirect()->route('integrations.show', $connection)->with('status', 'Koneksi dibuat.');
    }

    public function show(IntegrationConnection $integration)
    {
        return view('integrations.show', compact('integration'));
    }

    public function edit(IntegrationConnection $integration)
    {
        return view('integrations.edit', compact('integration'));
    }

    public function update(Request $request, IntegrationConnection $integration)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'provider' => ['required', 'string', 'max:100'],
            'status' => ['required', 'in:active,inactive'],
            'config' => ['nullable', 'string'],
            'credentials' => ['nullable', 'string'],
        ]);
        $config = [];
        if ($data['config'] ?? null) {
            foreach (explode("\n", $data['config']) as $line) {
                [$key, $value] = array_pad(explode('=', trim($line), 2), 2, '');
                if (trim($key) !== '') {
                    $config[trim($key)] = trim($value);
                }
            }
        }
        $integration->update([
            'name' => $data['name'],
            'provider' => $data['provider'],
            'status' => $data['status'],
            'config' => $config,
        ]);
        if (! empty($data['credentials'])) {
            $integration->credentials = $data['credentials'];
            $integration->save();
        }
        $this->audit->log('integration.updated', IntegrationConnection::class, $integration->id);

        return redirect()->route('integrations.show', $integration)->with('status', 'Koneksi diperbarui.');
    }

    public function destroy(IntegrationConnection $integration)
    {
        $integration->delete();
        $this->audit->log('integration.deleted', IntegrationConnection::class, $integration->id);

        return redirect()->route('integrations.index')->with('status', 'Koneksi dihapus.');
    }

    public function testConnection(IntegrationConnection $integration)
    {
        $status = $integration->credentials ? 'configuration_saved' : 'not_configured';
        $this->audit->log('integration.tested', IntegrationConnection::class, $integration->id, ['status' => $status]);

        return back()->with('status', $status === 'not_configured'
            ? 'Kredensial belum diisi. Uji koneksi eksternal belum tersedia.'
            : 'Konfigurasi tersimpan. Uji koneksi eksternal belum tersedia karena provider belum diputuskan.');
    }

    public function rotate(Request $request, IntegrationConnection $integration)
    {
        $data = $request->validate(['credentials' => ['required', 'string']]);
        $integration->credentials = $data['credentials'];
        $integration->save();
        $this->audit->log('integration.credentials_rotated', IntegrationConnection::class, $integration->id);

        return back()->with('status', 'Kredensial diputar.');
    }

    public function revoke(IntegrationConnection $integration)
    {
        $integration->credentials = null;
        $integration->update(['status' => 'inactive']);
        $integration->save();
        $this->audit->log('integration.credentials_revoked', IntegrationConnection::class, $integration->id);

        return back()->with('status', 'Kredensial dicabut.');
    }
}
