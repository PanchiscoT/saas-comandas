<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'email',
        'plan',
        'trial_ends_at',
        'subscription_ends_at',
        'is_active',
    ];


    protected $casts = [
        'trial_ends_at' => 'datetime',
        'subscription_ends_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    // Un tenant tiene muchos usuarios
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    // Un tenant tiene muchos productos
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    // Un tenant tiene muchas categorías
    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }
}
