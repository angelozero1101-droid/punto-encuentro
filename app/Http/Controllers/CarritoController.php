<?php

namespace App\Http\Controllers;

use App\Models\Plato;
use App\Models\DishOption;
use Illuminate\Http\Request;

class CarritoController extends Controller
{
    public function agregar(Request $request, Plato $plato)
    {
        if (! $plato->esta_disponible || ! Plato::availableForOrdering()->whereKey($plato->id)->exists()) {
            return back()->with('error', 'Este plato no está disponible en este momento.');
        }

        $opcionesIds = $request->validate([
            'options' => ['nullable', 'array', 'max:10'],
            'options.*' => ['required', 'integer', 'distinct'],
        ])['options'] ?? [];
        sort($opcionesIds);
        $opciones = DishOption::query()
            ->where('plato_id', $plato->id)
            ->where('active', true)
            ->whereIn('id', $opcionesIds)
            ->get();
        if ($opciones->count() !== count(array_unique($opcionesIds))) {
            return back()->with('error', 'Una de las opciones seleccionadas ya no está disponible.');
        }
        $variantesDuplicadas = $opciones
            ->where('type', 'variant')
            ->groupBy('group_name')
            ->contains(fn ($group) => $group->count() > 1);
        if ($variantesDuplicadas) {
            return back()->with('error', 'Elige solo una variante por grupo.');
        }
        $linea = $opcionesIds === [] ? (string) $plato->id : $plato->id . '-' . implode('-', $opcionesIds);
        $carrito = session()->get('carrito', []);

        if (isset($carrito[$linea])) {
            if ($carrito[$linea]['cantidad'] >= 99
                || ($plato->stock !== null && $carrito[$linea]['cantidad'] >= $plato->stock)) {
                $mensaje = $plato->stock !== null && $carrito[$linea]['cantidad'] >= $plato->stock
                    ? 'Ya agregaste todas las unidades disponibles de este plato.'
                    : 'La cantidad máxima por plato es 99.';

                return back()->with('warning', $mensaje);
            }

            $carrito[$linea]['cantidad']++;
        } else {
            $carrito[$linea] = [
                'id' => $plato->id,
                'nombre' => $plato->nombre,
                'precio' => $plato->precio,
                'cantidad' => 1,
                'option_ids' => $opcionesIds,
                'options' => $opciones->map(fn (DishOption $option) => [
                    'id' => $option->id,
                    'name' => $option->name,
                    'group_name' => $option->group_name,
                    'price_delta' => (float) $option->price_delta,
                ])->all(),
                'option_amount' => (float) $opciones->sum('price_delta'),
            ];
        }

        session()->put('carrito', $carrito);
        session()->flash('plato_agregado_id', $plato->id);

        return redirect()->to(route('menu') . '#plato-' . $plato->id)
            ->with('success', $plato->nombre . ' agregado al carrito.');
    }

    public function ver()
    {
        $carrito = session()->get('carrito', []);
        $total = collect($carrito)->sum(fn ($item) => ((float) $item['precio'] + (float) ($item['option_amount'] ?? 0)) * (int) $item['cantidad']);

        return view('carrito', compact('carrito', 'total'));
    }

    public function actualizar(Request $request)
    {
        $request->validate([
            'cantidades' => ['sometimes', 'array'],
            'cantidades.*' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $carrito = session()->get('carrito', []);
        $ids = collect($carrito)->pluck('id')->unique()->all();
        $platos = Plato::whereIn('id', $ids)
            ->get()
            ->keyBy('id');

        foreach ($request->input('cantidades', []) as $id => $cantidad) {
            $cantidad = (int) $cantidad;

            if (! isset($carrito[$id])) {
                continue;
            }

            $plato = $platos->get($id);
            if ($cantidad > 0 && (! $plato || ! $plato->esta_disponible || ($plato->stock !== null && $cantidad > $plato->stock))) {
                return redirect()->route('carrito.ver')
                    ->with('warning', 'La cantidad solicitada supera las unidades disponibles de ' . ($plato?->nombre ?? $carrito[$id]['nombre']) . '.');
            }

            if ($cantidad <= 0) {
                unset($carrito[$id]);
            } else {
                $carrito[$id]['cantidad'] = $cantidad;
            }
        }

        session()->put('carrito', $carrito);

        return redirect()->route('carrito.ver')->with('success', 'Carrito actualizado.');
    }

    public function eliminar($id)
    {
        $carrito = session()->get('carrito', []);

        if (isset($carrito[$id])) {
            unset($carrito[$id]);
            session()->put('carrito', $carrito);
        }

        return redirect()->route('carrito.ver')->with('success', 'Producto eliminado del carrito.');
    }

    public function vaciar()
    {
        session()->forget('carrito');

        return redirect()->route('carrito.ver')->with('success', 'Carrito vacío.');
    }
}
