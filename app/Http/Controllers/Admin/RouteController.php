<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Route;
use App\Models\RouteStop;
use App\Models\Vehicle;
use App\Http\Requests\StoreRouteRequest;
use Illuminate\Http\Request;

class RouteController extends Controller
{
    public function index()
    {
        $schoolId = app('current_school_id');
        $routes = Route::where('school_id', $schoolId)
            ->with('vehicle')
            ->paginate(15);

        return view('admin.transport.routes.index', compact('routes'));
    }

    public function create()
    {
        $vehicles = Vehicle::where('school_id', app('current_school_id'))
            ->where('is_active', true)
            ->get();

        return view('admin.transport.routes.create', compact('vehicles'));
    }

    public function store(StoreRouteRequest $request)
    {
        $data = $request->validated();
        $stopsJson = $data['stops'] ?? '[]';
        unset($data['stops']);

        $route = Route::create([
            'school_id' => app('current_school_id'),
            ...$data,
        ]);

        $stops = json_decode($stopsJson, true);
        if (!is_array($stops) || count($stops) < 1) {
            return back()->withErrors(['stops' => 'Ajoutez au moins un arrêt.'])->withInput();
        }

        $rows = [];
        foreach (array_values($stops) as $idx => $s) {
            $rows[] = [
                'route_id' => $route->id,
                'name' => $s['name'] ?? null,
                'lat' => (float) ($s['lat'] ?? 0),
                'lng' => (float) ($s['lng'] ?? 0),
                'stop_order' => $idx + 1,
                'notes' => $s['notes'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        RouteStop::insert($rows);

        return redirect()->route('admin.transport.routes.index')
            ->with('success', 'Route créée avec succès.');
    }

    public function show(Route $route)
    {
        abort_unless($route->school_id === app('current_school_id'), 403);

        return view('admin.transport.routes.show', compact('route'));
    }

    public function edit(Route $route)
    {
        abort_unless($route->school_id === app('current_school_id'), 403);

        $vehicles = Vehicle::where('school_id', app('current_school_id'))
            ->where('is_active', true)
            ->get();

        $route->load('stops');

        return view('admin.transport.routes.edit', compact('route', 'vehicles'));
    }

    public function update(StoreRouteRequest $request, Route $route)
    {
        abort_unless($route->school_id === app('current_school_id'), 403);

        $data = $request->validated();
        $stopsJson = $data['stops'] ?? '[]';
        unset($data['stops']);

        $route->update($data);

        $stops = json_decode($stopsJson, true);
        if (!is_array($stops) || count($stops) < 1) {
            return back()->withErrors(['stops' => 'Ajoutez au moins un arrêt.'])->withInput();
        }

        $route->stops()->delete();
        $rows = [];
        foreach (array_values($stops) as $idx => $s) {
            $rows[] = [
                'route_id' => $route->id,
                'name' => $s['name'] ?? null,
                'lat' => (float) ($s['lat'] ?? 0),
                'lng' => (float) ($s['lng'] ?? 0),
                'stop_order' => $idx + 1,
                'notes' => $s['notes'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        RouteStop::insert($rows);

        return redirect()->route('admin.transport.routes.show', $route)
            ->with('success', 'Route mise à jour avec succès.');
    }

    public function destroy(Route $route)
    {
        abort_unless($route->school_id === app('current_school_id'), 403);

        $route->delete();

        return redirect()->route('admin.transport.routes.index')
            ->with('success', 'Route supprimée avec succès.');
    }
}
