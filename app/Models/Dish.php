<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dish extends Model
{
    protected $fillable = ['name', 'description', 'price', 'category', 'spicy', 'available', 'image'];

    protected $casts = [
        'price' => 'float',
        'spicy' => 'boolean',
        'available' => 'boolean',
    ];

    /** Public URL of the uploaded photo (needs `php artisan storage:link`). */
    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
}
