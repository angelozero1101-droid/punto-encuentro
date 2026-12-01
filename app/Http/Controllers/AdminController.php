<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\PedidoItem;
use App\Models\Plato;
use App\Models\AdminActivityLog;
use App\Models\Coupon;
use App\Models\DishOption;
use App\Models\Ingredient;
use App\Models\PedidoIngredientUsage;
use App\Models\LoyaltyTransaction;
use App\Models\RestaurantSetting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    public function dashboard()
    {
        $hoy = now()->startOfDay();
        $ventasConfirmadas = fn () => Pedido::query()
            ->where('estado', '!=', 'cancelado')
            ->where(fn (Builder $query) => $query->where('metodo_pago', '!=', 'yape')->orWhere('estado_pago', 'verificado'));
        $totalHoy = $ventasConfirmadas()->where('created_at', '>=', $hoy)->sum('total');
        $pedidosHoy = Pedido::where('created_at', '>=', $hoy)->count();
        $pedidosActivos = Pedido::whereIn('estado', ['pendiente', 'preparando'])->count();
        $totalMes = $ventasConfirmadas()->where('created_at', '>=', now()->startOfMonth())->sum('total');
        $pendientes = Pedido::where('estado', 'pendiente')->count();
        $stockBajo = Plato::query()
            ->where('disponible', true)
            ->whereNotNull('stock')
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->get(['id', 'nombre', 'stock']);
        $ingredientesStockBajo = Ingredient::query()
            ->where('active', true)
            ->whereColumn('stock', '<=', 'low_stock_threshold')
            ->orderBy('stock')
            ->limit(10)
            ->get();
        $pagosPorVerificar = Pedido::where('metodo_pago', 'yape')
            ->where('estado_pago', 'pendiente')
            ->count();
        $platosMasVendidos = PedidoItem::query()
            ->join('pedidos', 'pedidos.id', '=', 'pedido_items.pedido_id')
            ->join('platos', 'platos.id', '=', 'pedido_items.plato_id')
            ->where('pedidos.estado', '!=', 'cancelado')
            ->where(fn (Builder $query) => $query->where('pedidos.metodo_pago', '!=', 'yape')->orWhere('pedidos.estado_pago', 'verificado'))
            ->select('platos.id', 'platos.nombre')
            ->selectRaw('SUM(pedido_items.cantidad) as unidades')
            ->groupBy('platos.id', 'platos.nombre')
            ->orderByDesc('unidades')
            ->limit(5)
            ->get();
        $pedidosPorModalidad = Pedido::query()
            ->where('estado', '!=', 'cancelado')
            ->selectRaw("CASE WHEN tipo_entrega IN ('delivery', 'recojo') THEN tipo_entrega ELSE 'otro' END as modalidad, COUNT(*) as cantidad")
            ->groupByRaw("CASE WHEN tipo_entrega IN ('delivery', 'recojo') THEN tipo_entrega ELSE 'otro' END")
            ->get()
            ->keyBy('modalidad');
        $ventasSemana = collect(range(6, 0))->map(function (int $diasAtras) use ($ventasConfirmadas) {
            $fecha = now()->subDays($diasAtras);

            return [
                'fecha' => $fecha->format('d/m'),
                'total' => (float) $ventasConfirmadas()->whereDate('created_at', $fecha->toDateString())->sum('total'),
            ];
        });
        $estadosPedidos = Pedido::selectRaw('estado, COUNT(*) as cantidad')
            ->groupBy('estado')
            ->pluck('cantidad', 'estado');
        $ultimosPedidos = Pedido::with('items.plato')->latest()->take(5)->get();
        $ultimoPedidoId = (int) (Pedido::max('id') ?? 0);

        return view('admin.dashboard', compact(
            'totalHoy',
            'pedidosHoy',
            'pedidosActivos',
            'totalMes',
            'pendientes',
            'stockBajo',
            'ingredientesStockBajo',
            'pagosPorVerificar',
            'platosMasVendidos',
            'pedidosPorModalidad',
            'ventasSemana',
            'estadosPedidos',
            'ultimosPedidos',
            'ultimoPedidoId'
        ));
    }

    public function pedidos(Request $request)
    {
        $filtros = $request->validate([
            'buscar' => ['nullable', 'string', 'max:100'],
            'estado' => ['nullable', 'in:pendiente,preparando,entregado,cancelado'],
            'estado_pago' => ['nullable', 'in:pendiente,verificado,rechazado,no_aplica'],
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
        ]);

        $consulta = Pedido::with('items.plato')->latest();

        if (! empty($filtros['buscar'])) {
            $buscar = $filtros['buscar'];
            $consulta->where(function (Builder $query) use ($buscar) {
                $query->where('cliente', 'like', "%{$buscar}%")
                    ->orWhere('telefono', 'like', "%{$buscar}%")
                    ->orWhere('id', is_numeric($buscar) ? '=' : 'like', is_numeric($buscar) ? $buscar : "%{$buscar}%");
            });
        }

        if (! empty($filtros['estado'])) {
            $consulta->where('estado', $filtros['estado']);
        }

        if (! empty($filtros['estado_pago'])) {
            $consulta->where('estado_pago', $filtros['estado_pago']);
        }

        if (! empty($filtros['desde'])) {
            $consulta->whereDate('created_at', '>=', $filtros['desde']);
        }

        if (! empty($filtros['hasta'])) {
            $consulta->whereDate('created_at', '<=', $filtros['hasta']);
        }

        $pedidos = $consulta->paginate(15)->withQueryString();

        return view('admin.pedidos', compact('pedidos', 'filtros'));
    }

    public function cocina()
    {
        $pedidos = Pedido::query()
            ->whereIn('estado', ['pendiente', 'preparando'])
            ->with('items.plato')
            ->orderByRaw("CASE WHEN estado = 'preparando' THEN 0 ELSE 1 END")
            ->orderBy('created_at')
            ->get();

        return view('admin.cocina', compact('pedidos'));
    }

    public function cambiarEstadoCocina(Request $request, Pedido $pedido)
    {
        $data = $request->validate([
            'estado' => ['required', 'in:preparando,entregado'],
        ]);

        DB::transaction(function () use ($pedido, $data) {
            $pedidoBloqueado = Pedido::query()->lockForUpdate()->findOrFail($pedido->id);
            $permitido = ($pedidoBloqueado->estado === 'pendiente' && $data['estado'] === 'preparando')
                || ($pedidoBloqueado->estado === 'preparando' && $data['estado'] === 'entregado');
            if (! $permitido) {
                throw ValidationException::withMessages([
                    'estado' => 'El pedido cambió de estado. Actualiza la comanda antes de continuar.',
                ]);
            }

            $estadoAnterior = $pedidoBloqueado->estado;
            $pedidoBloqueado->update(['estado' => $data['estado']]);
            $this->actualizarPuntosPorEstado($pedidoBloqueado, $estadoAnterior, $data['estado']);
            AdminActivityLog::record('pedido.estado_actualizado', $pedidoBloqueado, [
                'estado_anterior' => $estadoAnterior,
                'estado_nuevo' => $data['estado'],
            ]);
        });

        return back()->with('success', 'El estado del pedido se actualizó desde cocina.');
    }

    public function actividad()
    {
        $actividades = AdminActivityLog::query()
            ->with('actor')
            ->latest()
            ->paginate(30);

        return view('admin.actividad', compact('actividades'));
    }

    public function pedidosNuevos(Request $request)
    {
        $data = $request->validate([
            'despues_de' => ['required', 'integer', 'min:0'],
        ]);

        $nuevosQuery = Pedido::query()->where('id', '>', $data['despues_de']);
        $cantidad = (clone $nuevosQuery)->count();
        $ultimoId = (int) ((clone $nuevosQuery)->max('id') ?? $data['despues_de']);
        $nuevos = $nuevosQuery
            ->latest('id')
            ->take(3)
            ->get(['id', 'cliente']);

        return response()->json([
            'cantidad' => $cantidad,
            'ultimo_id' => max((int) $data['despues_de'], $ultimoId),
            'pedidos' => $nuevos->map(fn (Pedido $pedido) => [
                'id' => $pedido->id,
                'cliente' => $pedido->cliente,
                'url' => route('admin.pedidos.show', $pedido),
            ])->values(),
        ]);
    }

    public function reportes(Request $request)
    {
        $hoy = now()->toDateString();
        $inicioMes = now()->startOfMonth()->toDateString();
        $filtros = $request->validate([
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
        ]);
        $desde = Carbon::parse($filtros['desde'] ?? $inicioMes)->startOfDay();
        $hasta = Carbon::parse($filtros['hasta'] ?? $hoy)->endOfDay();

        if ($desde->diffInDays($hasta) > 366) {
            throw ValidationException::withMessages([
                'hasta' => 'El periodo del informe no puede superar 366 días.',
            ]);
        }

        $aplicarPeriodo = function (Builder $query) use ($desde, $hasta): Builder {
            return $query->whereBetween('pedidos.created_at', [$desde, $hasta])
                ->where('pedidos.estado', '!=', 'cancelado')
                ->where(function (Builder $payments) {
                    $payments->where('pedidos.metodo_pago', '!=', 'yape')
                        ->orWhere('pedidos.estado_pago', 'verificado');
                });
        };

        $ventasQuery = $aplicarPeriodo(Pedido::query());
        $totalVentas = (float) $ventasQuery->sum('total');
        $cantidadPedidos = (clone $ventasQuery)->count();
        $ticketPromedio = $cantidadPedidos > 0 ? $totalVentas / $cantidadPedidos : 0;
        $ventasDiarias = $aplicarPeriodo(Pedido::query())
            ->selectRaw('DATE(pedidos.created_at) as fecha, SUM(pedidos.total) as total')
            ->groupBy('fecha')
            ->orderBy('fecha')
            ->get();
        $platosVendidos = PedidoItem::query()
            ->join('pedidos', 'pedidos.id', '=', 'pedido_items.pedido_id')
            ->leftJoin('platos', 'platos.id', '=', 'pedido_items.plato_id')
            ->whereBetween('pedidos.created_at', [$desde, $hasta])
            ->where('pedidos.estado', '!=', 'cancelado')
            ->where(function (Builder $payments) {
                $payments->where('pedidos.metodo_pago', '!=', 'yape')
                    ->orWhere('pedidos.estado_pago', 'verificado');
            })
            ->selectRaw("COALESCE(platos.nombre, 'Plato retirado del catálogo') as nombre, SUM(pedido_items.cantidad) as cantidad, SUM(pedido_items.cantidad * (pedido_items.precio + pedido_items.option_amount)) as total")
            ->groupBy('pedido_items.plato_id', 'platos.nombre')
            ->orderByDesc('cantidad')
            ->limit(10)
            ->get();

        return view('admin.reportes', compact(
            'filtros',
            'desde',
            'hasta',
            'totalVentas',
            'cantidadPedidos',
            'ticketPromedio',
            'ventasDiarias',
            'platosVendidos'
        ));
    }

    public function exportarReportes(Request $request)
    {
        $filtros = $request->validate([
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
        ]);
        $desde = Carbon::parse($filtros['desde'] ?? now()->startOfMonth()->toDateString())->startOfDay();
        $hasta = Carbon::parse($filtros['hasta'] ?? now()->toDateString())->endOfDay();

        if ($desde->diffInDays($hasta) > 366) {
            throw ValidationException::withMessages([
                'hasta' => 'El periodo del informe no puede superar 366 días.',
            ]);
        }

        return response()->streamDownload(function () use ($desde, $hasta) {
            $output = fopen('php://output', 'w');
            if ($output === false) {
                throw new \RuntimeException('No se pudo generar el archivo de ventas.');
            }

            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Pedido', 'Fecha', 'Cliente', 'Telefono', 'Tipo de entrega', 'Metodo de pago', 'Estado', 'Total']);

            Pedido::query()
                ->whereBetween('created_at', [$desde, $hasta])
                ->where('estado', '!=', 'cancelado')
                ->where(fn (Builder $query) => $query->where('metodo_pago', '!=', 'yape')
                    ->orWhere('estado_pago', 'verificado'))
                ->orderBy('created_at')
                ->chunk(500, function ($pedidos) use ($output) {
                    foreach ($pedidos as $pedido) {
                        $safe = static function (string $value): string {
                            return preg_match('/^[\x00-\x20]*[=+\-@]/', $value) ? "'".$value : $value;
                        };

                        fputcsv($output, [
                            $pedido->id,
                            $pedido->created_at->format('Y-m-d H:i:s'),
                            $safe((string) $pedido->cliente),
                            $safe((string) $pedido->telefono),
                            $pedido->tipo_entrega,
                            $pedido->metodo_pago,
                            $pedido->estado,
                            number_format((float) $pedido->total, 2, '.', ''),
                        ]);
                    }
                });

            fclose($output);
        }, 'ventas-' . $desde->format('Ymd') . '-' . $hasta->format('Ymd') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function detallePedido(Pedido $pedido)
    {
        $pedido->load('items.plato');

        return view('admin.pedido-detalle', compact('pedido'));
    }

    public function pagos()
    {
        $pedidos = Pedido::query()
            ->where('metodo_pago', 'yape')
            ->whereIn('estado_pago', ['pendiente', 'rechazado'])
            ->with('items.plato')
            ->latest()
            ->paginate(15);

        return view('admin.pagos', compact('pedidos'));
    }

    public function verComprobante(Pedido $pedido)
    {
        abort_unless(
            $pedido->metodo_pago === 'yape'
                && $pedido->yape_comprobante
                && Str::startsWith($pedido->yape_comprobante, 'yape-comprobantes/')
                && Storage::disk('local')->exists($pedido->yape_comprobante),
            404
        );

        $tipo = Storage::disk('local')->mimeType($pedido->yape_comprobante);
        abort_unless(in_array($tipo, ['image/jpeg', 'image/png'], true), 404);

        return response()->file(
            Storage::disk('local')->path($pedido->yape_comprobante),
            [
                'Content-Type' => $tipo,
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store',
            ]
        );
    }

    public function verificarPago(Request $request, Pedido $pedido)
    {
        $data = $request->validate([
            'estado_pago' => ['required', 'in:verificado,rechazado'],
        ]);

        if ($pedido->metodo_pago !== 'yape') {
            throw ValidationException::withMessages([
                'estado_pago' => 'Solo se puede verificar un pedido pagado con Yape.',
            ]);
        }

        if ($pedido->estado === 'cancelado' && $data['estado_pago'] === 'verificado') {
            throw ValidationException::withMessages([
                'estado_pago' => 'No se puede verificar el pago de un pedido cancelado.',
            ]);
        }

        if ($data['estado_pago'] === 'verificado' && ! $pedido->yape_comprobante) {
            throw ValidationException::withMessages([
                'estado_pago' => 'No se puede verificar el pago sin un comprobante.',
            ]);
        }

        $pedido->update([
            'estado_pago' => $data['estado_pago'],
            'fecha_pago' => $data['estado_pago'] === 'verificado' ? now() : null,
        ]);
        AdminActivityLog::record('pedido.pago_actualizado', $pedido, [
            'estado_pago' => $data['estado_pago'],
        ]);

        return back()->with(
            'success',
            $data['estado_pago'] === 'verificado'
                ? 'Pago marcado como verificado.'
                : 'Pago rechazado. El cliente puede enviar un nuevo comprobante desde el enlace de su pedido.'
        );
    }

    public function cambiarEstado(Request $request, Pedido $pedido)
    {
        $data = $request->validate([
            'estado' => ['required', 'in:pendiente,preparando,entregado,cancelado'],
        ]);

        DB::transaction(function () use ($pedido, $data) {
            $pedido = Pedido::query()->lockForUpdate()->findOrFail($pedido->id);
            $estadoAnterior = $pedido->estado;
            $estadoNuevo = $data['estado'];
            $items = $pedido->items()->get(['plato_id', 'cantidad']);

            if ($estadoAnterior !== 'cancelado' && $estadoNuevo === 'cancelado') {
                foreach ($items->sortBy('plato_id') as $item) {
                    if ($item->plato_id === null) {
                        continue;
                    }
                    $plato = Plato::query()->lockForUpdate()->find($item->plato_id);
                    if ($plato && $plato->stock !== null) {
                        $plato->increment('stock', $item->cantidad);
                    }
                }
                foreach (PedidoIngredientUsage::query()->where('pedido_id', $pedido->id)->orderBy('ingredient_id')->lockForUpdate()->get() as $usage) {
                    $ingredient = $usage->ingredient_id
                        ? Ingredient::query()->lockForUpdate()->find($usage->ingredient_id)
                        : null;
                    if ($ingredient) {
                        $ingredient->increment('stock', $usage->quantity);
                    }
                }
                if ($pedido->coupon_code) {
                    $coupon = Coupon::query()->where('code', $pedido->coupon_code)->lockForUpdate()->first();
                    if ($coupon && $coupon->used_count > 0) {
                        $coupon->decrement('used_count');
                    }
                }
                $this->refundRedeemedPoints($pedido);
            } elseif ($estadoAnterior === 'cancelado' && $estadoNuevo !== 'cancelado') {
                foreach ($items->sortBy('plato_id') as $item) {
                    if ($item->plato_id === null) {
                        continue;
                    }
                    $plato = Plato::query()->lockForUpdate()->find($item->plato_id);
                    if (! $plato) {
                        continue;
                    }
                    if (! $plato->disponible || ($plato->stock !== null && $plato->stock < $item->cantidad)) {
                        throw ValidationException::withMessages([
                            'estado' => 'No se puede reactivar este pedido: el stock de ' . $plato->nombre . ' no alcanza.',
                        ]);
                    }
                    if ($plato->stock !== null) {
                        $plato->decrement('stock', $item->cantidad);
                    }
                }
                foreach (PedidoIngredientUsage::query()->where('pedido_id', $pedido->id)->orderBy('ingredient_id')->lockForUpdate()->get() as $usage) {
                    if ($usage->ingredient_id === null) {
                        continue;
                    }
                    $ingredient = Ingredient::query()->lockForUpdate()->find($usage->ingredient_id);
                    if (! $ingredient || (float) $ingredient->stock + 0.000001 < (float) $usage->quantity) {
                        throw ValidationException::withMessages([
                            'estado' => 'No se puede reactivar el pedido: no hay suficiente ' . $usage->ingredient_name . '.',
                        ]);
                    }
                    $ingredient->decrement('stock', $usage->quantity);
                }
                if ($pedido->coupon_code) {
                    $coupon = Coupon::query()->where('code', $pedido->coupon_code)->lockForUpdate()->first();
                    if ($coupon && $coupon->max_uses !== null && $coupon->used_count >= $coupon->max_uses) {
                        throw ValidationException::withMessages([
                            'estado' => 'No se puede reactivar el pedido: el cupón alcanzó su límite de usos.',
                        ]);
                    }
                    $coupon?->increment('used_count');
                }
                $this->reapplyRedeemedPoints($pedido);
            }

            $pedido->update($data);
            $this->actualizarPuntosPorEstado($pedido, $estadoAnterior, $estadoNuevo);
            if ($estadoAnterior !== $estadoNuevo) {
                AdminActivityLog::record('pedido.estado_actualizado', $pedido, [
                    'estado_anterior' => $estadoAnterior,
                    'estado_nuevo' => $estadoNuevo,
                ]);
            }
        });

        return back()->with('success', 'Estado del pedido actualizado.');
    }

    private function actualizarPuntosPorEstado(Pedido $pedido, string $anterior, string $nuevo): void
    {
        if (! $pedido->user_id) {
            return;
        }

        $customer = User::query()->lockForUpdate()->find($pedido->user_id);
        if (! $customer) {
            return;
        }

        if ($anterior !== 'entregado' && $nuevo === 'entregado') {
            $ultimoMovimiento = LoyaltyTransaction::query()
                ->where('pedido_id', $pedido->id)
                ->whereIn('action', ['earn', 'reverse_earn'])
                ->latest('id')
                ->first();
            $paymentConfirmed = $pedido->metodo_pago !== 'yape' || $pedido->estado_pago === 'verificado';
            $config = RestaurantSetting::current();
            if ($paymentConfirmed && $config['loyalty_enabled'] && $ultimoMovimiento?->action !== 'earn') {
                $eligibleAmount = max(
                    0,
                    (float) $pedido->subtotal
                    - (float) $pedido->discount_amount
                    - (float) $pedido->points_discount_amount
                );
                $points = (int) floor($eligibleAmount / $config['loyalty_amount_step'])
                    * $config['loyalty_points_per_amount'];
                if ($points > 0) {
                    $customer->increment('points_balance', $points);
                    LoyaltyTransaction::create([
                        'user_id' => $customer->id,
                        'pedido_id' => $pedido->id,
                        'action' => 'earn',
                        'points' => $points,
                        'description' => 'Puntos por pedido entregado #' . $pedido->id,
                    ]);
                }
            }
        }

        if ($anterior === 'entregado' && $nuevo === 'cancelado') {
            $ultimoEarn = LoyaltyTransaction::query()
                ->where('pedido_id', $pedido->id)
                ->whereIn('action', ['earn', 'reverse_earn'])
                ->latest('id')
                ->first();
            if ($ultimoEarn?->action === 'earn') {
                $customer->decrement('points_balance', $ultimoEarn->points);
                LoyaltyTransaction::create([
                    'user_id' => $customer->id,
                    'pedido_id' => $pedido->id,
                    'action' => 'reverse_earn',
                    'points' => -$ultimoEarn->points,
                    'description' => 'Reversión por cancelación del pedido #' . $pedido->id,
                ]);
            }
        }
    }

    private function refundRedeemedPoints(Pedido $pedido): void
    {
        if (! $pedido->user_id || $pedido->points_redeemed <= 0 || $pedido->points_refunded_at) {
            return;
        }
        $customer = User::query()->lockForUpdate()->find($pedido->user_id);
        if (! $customer) {
            return;
        }

        $customer->increment('points_balance', $pedido->points_redeemed);
        LoyaltyTransaction::create([
            'user_id' => $customer->id,
            'pedido_id' => $pedido->id,
            'action' => 'refund_redeem',
            'points' => $pedido->points_redeemed,
            'description' => 'Devolución del canje por cancelación del pedido #' . $pedido->id,
        ]);
        $pedido->update(['points_refunded_at' => now()]);
    }

    private function reapplyRedeemedPoints(Pedido $pedido): void
    {
        if (! $pedido->user_id || $pedido->points_redeemed <= 0 || ! $pedido->points_refunded_at) {
            return;
        }
        $customer = User::query()->lockForUpdate()->find($pedido->user_id);
        if (! $customer || $customer->points_balance < $pedido->points_redeemed) {
            throw ValidationException::withMessages([
                'estado' => 'No se puede reactivar el pedido: el cliente ya no tiene los puntos que fueron devueltos.',
            ]);
        }

        $customer->decrement('points_balance', $pedido->points_redeemed);
        LoyaltyTransaction::create([
            'user_id' => $customer->id,
            'pedido_id' => $pedido->id,
            'action' => 'redeem',
            'points' => -$pedido->points_redeemed,
            'description' => 'Reaplicación del canje del pedido #' . $pedido->id,
        ]);
        $pedido->update(['points_refunded_at' => null]);
    }

    public function index(Request $request)
    {
        $filtros = $request->validate([
            'buscar' => ['nullable', 'string', 'max:100'],
            'categoria' => ['nullable', 'string', 'max:50'],
            'disponible' => ['nullable', 'in:0,1'],
            'stock' => ['nullable', 'integer', 'min:0', 'max:1000000'],
        ]);

        $consulta = Plato::query()->latest();

        if (! empty($filtros['buscar'])) {
            $buscar = $filtros['buscar'];
            $consulta->where(function (Builder $query) use ($buscar) {
                $query->where('nombre', 'like', "%{$buscar}%")
                    ->orWhere('descripcion', 'like', "%{$buscar}%");
            });
        }

        if (! empty($filtros['categoria'])) {
            $consulta->where('categoria', $filtros['categoria']);
        }

        if (isset($filtros['disponible']) && $filtros['disponible'] !== '') {
            if ($filtros['disponible'] === '1') {
                $consulta->where('disponible', true)
                    ->where(fn (Builder $query) => $query->whereNull('stock')->orWhere('stock', '>', 0));
            } else {
                $consulta->where(fn (Builder $query) => $query->where('disponible', false)->orWhere('stock', 0));
            }
        }

        $platos = $consulta->paginate(12)->withQueryString();
        $categorias = Plato::query()->select('categoria')->distinct()->orderBy('categoria')->pluck('categoria');

        return view('admin.platos.index', compact('platos', 'categorias', 'filtros'));
    }

    public function create()
    {
        return view('admin.platos.form', ['plato' => new Plato()]);
    }

    public function store(Request $request)
    {
        $data = $this->validarPlato($request);
        $options = $data['options'] ?? [];
        unset($data['options']);
        unset($data['imagen_archivo']);
        if ($request->hasFile('imagen_archivo')) {
            $data['imagen'] = $this->guardarImagen($request);
        }
        $data['disponible'] = $request->boolean('disponible');
        $data['stock'] = $data['stock'] ?? null;
        $plato = Plato::create($data);
        $this->syncDishOptions($plato, $options);
        AdminActivityLog::record('plato.creado', $plato);

        return redirect()->route('platos.index')->with('success', 'Plato creado correctamente.');
    }

    public function edit(Plato $plato)
    {
        $plato->load('options');

        return view('admin.platos.form', compact('plato'));
    }

    public function update(Request $request, Plato $plato)
    {
        $data = $this->validarPlato($request);
        $options = $data['options'] ?? null;
        unset($data['options']);
        unset($data['imagen_archivo']);
        $imagenAnterior = $plato->imagen;
        if ($request->hasFile('imagen_archivo')) {
            $data['imagen'] = $this->guardarImagen($request);
        } elseif ($request->boolean('quitar_imagen')) {
            $data['imagen'] = null;
        } elseif (empty($data['imagen'])) {
            unset($data['imagen']);
        }
        $data['disponible'] = $request->boolean('disponible');
        $data['stock'] = $data['stock'] ?? null;
        $plato->update($data);
        if ($options !== null) {
            $this->syncDishOptions($plato, $options);
        }
        AdminActivityLog::record('plato.actualizado', $plato);

        if ($imagenAnterior
            && $imagenAnterior !== $plato->imagen
            && Str::startsWith($imagenAnterior, 'platos/')) {
            Storage::disk('public')->delete($imagenAnterior);
        }

        return redirect()->route('platos.index')->with('success', 'Plato actualizado correctamente.');
    }

    public function destroy(Plato $plato)
    {
        if ($plato->pedidoItems()->exists()) {
            $plato->update(['disponible' => false]);

            return back()->with('success', 'El plato ya aparece en pedidos anteriores: se ocultó del menú para conservar el historial.');
        }

        $plato->delete();

        return back()->with('success', 'Plato eliminado correctamente.');
    }

    private function validarPlato(Request $request): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'precio' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'categoria' => ['required', 'string', 'max:50'],
            'stock' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'imagen' => ['nullable', 'url', 'max:500'],
            'imagen_archivo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'options' => ['sometimes', 'array', 'max:20'],
            'options.*.name' => ['nullable', 'string', 'max:100'],
            'options.*.group_name' => ['nullable', 'string', 'max:50'],
            'options.*.type' => ['nullable', 'in:variant,extra'],
            'options.*.price_delta' => ['nullable', 'numeric', 'min:-99999.99', 'max:99999.99'],
        ]);
    }

    private function syncDishOptions(Plato $plato, array $options): void
    {
        $plato->options()->delete();

        foreach ($options as $option) {
            if (trim((string) ($option['name'] ?? '')) === '') {
                continue;
            }

            DishOption::create([
                'plato_id' => $plato->id,
                'name' => trim($option['name']),
                'group_name' => trim((string) ($option['group_name'] ?? 'Extras')) ?: 'Extras',
                'type' => $option['type'] ?? 'extra',
                'price_delta' => $option['price_delta'] ?? 0,
                'active' => true,
            ]);
        }
    }

    private function guardarImagen(Request $request): string
    {
        $archivo = $request->file('imagen_archivo');

        if (! $archivo) {
            throw new \RuntimeException('No se recibió ninguna imagen.');
        }

        $subida = $archivo->storeOnCloudinary('punto-encuentro/platos');
        $url = $subida->getSecurePath();

        if (! $url) {
            throw new \RuntimeException('No se pudo subir la imagen a Cloudinary.');
        }

        return $url;
    }
     }