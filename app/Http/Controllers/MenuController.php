<?php

namespace App\Http\Controllers;

use App\Models\Plato;
use App\Models\RestaurantSetting;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $filtros = $request->validate([
            'buscar' => ['nullable', 'string', 'max:100'],
            'categoria' => ['nullable', 'string', 'max:50'],
        ]);

        $consulta = Plato::availableForOrdering()
            ->orderBy('categoria')
            ->orderBy('nombre');

        if (! empty($filtros['buscar'])) {
            $buscar = $filtros['buscar'];
            $consulta->where(function ($query) use ($buscar) {
                $query->where('nombre', 'like', "%{$buscar}%")
                    ->orWhere('descripcion', 'like', "%{$buscar}%");
            });
        }

        if (! empty($filtros['categoria'])) {
            $consulta->where('categoria', $filtros['categoria']);
        }

        $platos = $consulta->with('options')->get();

        $categorias = $platos->groupBy('categoria');
        $listaCategorias = Plato::availableForOrdering()
            ->select('categoria')
            ->distinct()
            ->orderBy('categoria')
            ->pluck('categoria');
        $buscar = $filtros['buscar'] ?? '';
        $categoriaSeleccionada = $filtros['categoria'] ?? '';
        $restaurante = RestaurantSetting::current();
        $acceptingOrders = $restaurante['accepting_orders'] && RestaurantSetting::openAt(now());

        return view('menu', compact('categorias', 'listaCategorias', 'buscar', 'categoriaSeleccionada', 'acceptingOrders'));
    }
}
