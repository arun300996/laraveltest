<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug'];

    protected static function booted()
    {
        static::creating(function ($c) {
            $c->slug = $c->slug ?? Str::slug($c->name);
        });
    }

    public function items()
    {
        return $this->hasMany(Item::class);
    }
}
