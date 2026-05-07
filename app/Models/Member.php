<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    protected $fillable = [
        'id',
        'name',
        'email',
        'address',
        'points',
        'level',
    ];

    public $incrementing = false;
    protected $keyType = 'string';

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }
}
