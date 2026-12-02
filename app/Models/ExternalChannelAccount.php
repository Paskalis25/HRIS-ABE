<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExternalChannelAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'channel', 'external_id', 'user_id', 'external_user_id',
        'token_encrypted', 'webhook_secret_encrypted', 'status',
    ];

    protected $hidden = ['token_encrypted', 'webhook_secret_encrypted'];
}
