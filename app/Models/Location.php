<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name', 'building', 'floor', 'description'];

    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    public function itemRequests(): HasMany
    {
        return $this->hasMany(ItemRequest::class);
    }
}
