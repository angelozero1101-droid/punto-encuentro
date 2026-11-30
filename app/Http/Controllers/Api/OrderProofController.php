<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class OrderProofController extends Controller
{
    public function store(Request $request, Pedido $pedido, string $token): JsonResponse
    {
        abort_unless(
            $pedido->tracking_token && hash_equals($pedido->tracking_token, $token),
            404
        );
        abort_unless($pedido->metodo_pago === 'yape', 404);
        abort_if($pedido->estado_pago === 'verificado', 409, 'Este pago ya fue verificado.');
        abort_if($pedido->estado === 'cancelado', 409, 'No se puede adjuntar un pago a un pedido cancelado.');

        $validated = $request->validate([
            'yape_comprobante' => [
                'required',
                'file',
                'image',
                'mimes:jpg,jpeg,png',
                'max:5120',
                'dimensions:max_width=5000,max_height=5000',
            ],
        ]);
        $newPath = $validated['yape_comprobante']->store('yape-comprobantes', 'local');
        if ($newPath === false) {
            throw new RuntimeException('No se pudo guardar el comprobante privado de Yape.');
        }

        $oldPath = $pedido->yape_comprobante;
        $updated = false;
        try {
            $pedido->update([
                'yape_comprobante' => $newPath,
                'estado_pago' => 'pendiente',
                'fecha_pago' => null,
            ]);
            $updated = true;
        } finally {
            if (! $updated) {
                Storage::disk('local')->delete($newPath);
            }
        }

        if ($oldPath
            && $oldPath !== $newPath
            && str_starts_with($oldPath, 'yape-comprobantes/')) {
            Storage::disk('local')->delete($oldPath);
        }

        return response()->json([
            'message' => 'Comprobante enviado. El restaurante revisará el pago.',
            'data' => ['payment_status' => $pedido->fresh()->estado_pago],
        ]);
    }
}
