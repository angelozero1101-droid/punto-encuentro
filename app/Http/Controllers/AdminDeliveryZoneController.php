<?php

namespace App\Http\Controllers;

use App\Models\AdminActivityLog;
use App\Models\DeliveryZone;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminDeliveryZoneController extends Controller
{
    public function index()
    {
        $zones = DeliveryZone::query()->orderBy('name')->paginate(30);

        return view('admin.zonas-delivery', compact('zones'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:delivery_zones,name'],
            'fee' => ['required', 'numeric', 'min:0', 'max:99999.99'],
            'max_km' => ['nullable', 'numeric', 'gt:0', 'max:500'],
        ]);
        $zone = DeliveryZone::create($data + ['active' => true]);
        AdminActivityLog::record('zona_delivery.creada', $zone);

        return back()->with('success', 'Zona de delivery creada.');
    }

    public function update(Request $request, DeliveryZone $zone)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('delivery_zones', 'name')->ignore($zone->id)],
            'fee' => ['required', 'numeric', 'min:0', 'max:99999.99'],
            'max_km' => ['nullable', 'numeric', 'gt:0', 'max:500'],
            'active' => ['required', 'boolean'],
        ]);
        $zone->update($data);
        AdminActivityLog::record('zona_delivery.actualizada', $zone);

        return back()->with('success', 'Zona de delivery actualizada.');
    }
}
