<?php

namespace App\Models;

// al inicio del archivo, después del namespace:
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // ...

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isCocinero(): bool
    {
        return $this->role === 'cocinero';
    }

    public function isComandero(): bool
    {
        return $this->role === 'comandero';
    }

    // ...
}
