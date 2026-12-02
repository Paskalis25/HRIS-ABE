<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class IntegrationConnection extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'provider', 'status', 'config', 'credentials_encrypted'];

    protected $casts = ['config' => 'array'];

    protected $hidden = ['credentials_encrypted'];

    public function setCredentialsAttribute(?string $value): void
    {
        $this->attributes['credentials_encrypted'] = $value ? Crypt::encryptString($value) : null;
    }

    public function getCredentialsAttribute(): ?string
    {
        $value = $this->attributes['credentials_encrypted'] ?? null;
        if (! $value) {
            return null;
        }
        try {
            return Crypt::decryptString($value);
        } catch (\Throwable) {
            return null;
        }
    }

    public function maskedCredentials(): string
    {
        $credentials = $this->credentials;
        if (! $credentials) {
            return '-';
        }

        return str_repeat('*', max(0, strlen($credentials) - 4)).substr($credentials, -4);
    }
}
