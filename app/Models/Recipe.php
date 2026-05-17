<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    // Relacionamento com usuário
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relacionamento com categoria
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relacionamento com ingredientes (N:N)
    public function ingredients()
    {
        return $this->belongsToMany(Ingredient::class)
                    ->withPivot('quantidade')
                    ->withTimestamps();
    }
}