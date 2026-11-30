<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class Plato extends Model
{
    protected $fillable = ['nombre', 'descripcion', 'precio', 'categoria', 'imagen', 'disponible', 'stock'];

    protected $casts = [
        'disponible' => 'boolean',
        'stock' => 'integer',
    ];

    public function getEstaDisponibleAttribute(): bool
    {
        return $this->disponible && ($this->stock === null || $this->stock > 0);
    }

    public function scopeAvailableForOrdering(Builder $query): Builder
    {
        return $query->where('disponible', true)
            ->where(fn (Builder $stock) => $stock->whereNull('stock')->orWhere('stock', '>', 0))
            ->whereDoesntHave('recipeItems', fn (Builder $recipe) => $recipe->whereHas(
                'ingredient',
                fn (Builder $ingredient) => $ingredient
                    ->where('active', false)
                    ->orWhereColumn('ingredients.stock', '<', 'recipe_items.quantity')
            ));
    }

    public function pedidoItems()
    {
        return $this->hasMany(PedidoItem::class);
    }

    public function options()
    {
        return $this->hasMany(DishOption::class)->where('active', true);
    }

    public function recipeItems()
    {
        return $this->hasMany(RecipeItem::class);
    }

    public function getImagenUrlAttribute(): ?string
    {
        if (! $this->imagen) {
            return null;
        }

        return filter_var($this->imagen, FILTER_VALIDATE_URL)
            ? $this->imagen
            : Storage::disk('public')->url($this->imagen);
    }
}