<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    protected $fillable = [
        'app_name',
        'store_name',
        'email',
        'phone',
        'address',
        'notification_enabled',
    ];

    protected $casts = [
        'notification_enabled' => 'boolean',
    ];
}
