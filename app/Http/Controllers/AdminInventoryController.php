<?php

namespace App\Http\Controllers;

use App\Models\AdminActivityLog;
use App\Models\Ingredient;
use App\Models\Plato;
use App\Models\RecipeItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminInventoryController extends Controller
{
    public function index()
    {
        $ingredients = Ingredient::query()->orderBy('name')->get();
        $platos = Plato::query()->with('recipeItems.ingredient')->orderBy('categoria')->orderBy('nombre')->get();

        return view('admin.inventario', compact('ingredients', 'platos'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:ingredients,name'],
            'unit' => ['required', 'string', 'max:20'],
            'stock' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'low_stock_threshold' => ['required', 'numeric', 'min:0', 'max:999999999'],
        ]);
        $ingredient = Ingredient::create($data + ['active' => true]);
        AdminActivityLog::record('ingrediente.creado', $ingredient);

        return back()->with('success', 'Ingrediente registrado.');
    }

    public function update(Request $request, Ingredient $ingredient)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('ingredients', 'name')->ignore($ingredient->id)],
            'unit' => ['required', 'string', 'max:20'],
            'stock' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'low_stock_threshold' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'active' => ['required', 'boolean'],
        ]);
        $ingredient->update($data);
        AdminActivityLog::record('ingrediente.actualizado', $ingredient);

        return back()->with('success', 'Existencias de ingrediente actualizadas.');
    }

    public function updateRecipe(Request $request, Plato $plato)
    {
        $data = $request->validate([
            'recipe' => ['nullable', 'array', 'max:100'],
            'recipe.*.ingredient_id' => ['nullable', 'integer', 'distinct', 'exists:ingredients,id'],
            'recipe.*.quantity' => ['nullable', 'numeric', 'gt:0', 'max:999999'],
        ]);
        $recipe = [];
        foreach ($data['recipe'] ?? [] as $row) {
            $ingredientId = $row['ingredient_id'] ?? null;
            $quantity = $row['quantity'] ?? null;
            if (empty($ingredientId) && empty($quantity)) {
                continue;
            }
            if (empty($ingredientId) || empty($quantity)) {
                return back()->withErrors([
                    'recipe' => 'Completa el ingrediente y la cantidad en cada fila, o deja ambas vacías.',
                ])->withInput();
            }
            $recipe[] = ['ingredient_id' => $ingredientId, 'quantity' => $quantity];
        }

        DB::transaction(function () use ($plato, $recipe) {
            $ids = collect($recipe)->pluck('ingredient_id')->unique()->sort()->values();
            $activos = Ingredient::query()
                ->whereIn('id', $ids)
                ->where('active', true)
                ->lockForUpdate()
                ->pluck('id');
            if ($activos->count() !== $ids->count()) {
                abort(422, 'Todas las materias primas de la receta deben estar activas.');
            }

            RecipeItem::query()->where('plato_id', $plato->id)->delete();
            foreach ($recipe as $row) {
                RecipeItem::create([
                    'plato_id' => $plato->id,
                    'ingredient_id' => $row['ingredient_id'],
                    'quantity' => $row['quantity'],
                ]);
            }
        });
        AdminActivityLog::record('plato.receta_actualizada', $plato, ['ingredientes' => count($recipe)]);

        return back()->with('success', 'La receta del plato se actualizó.');
    }
}
