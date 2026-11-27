<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\ServiceRequest;
use App\Models\Service;

class ServiceController extends Controller
{
public function index()
{
    return view('admin.services.index', [
        'services' => Service::latest()->paginate(10),
    ]);
}

public function create()
{
    return view('admin.services.create');
}

public function store(ServiceRequest $request)
{
    Service::create($request->validated());

    return redirect()->route('admin.services.index')
        ->with('success', 'Service créé avec succès.');
}

public function edit(Service $service)
{
    return view('admin.services.edit', compact('service'));
}

public function update(ServiceRequest $request, Service $service)
{
    $service->update($request->validated());

    return redirect()->route('admin.services.index')
        ->with('success', 'Service mis à jour.');
}

public function destroy(Service $service)
{
    $service->delete();

    return redirect()->route('admin.services.index')
        ->with('success', 'Service supprimé.');
}

public function toggle(Service $service)
{
    $service->update(['is_published' => ! $service->is_published]);

    return back()->with('success', $service->is_published ? 'Service publié.' : 'Service dépublié.');
}
}
