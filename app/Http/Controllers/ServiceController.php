<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $services = Service::all();
        return view('services.index', compact('services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('services.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'profiles_count' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0'],
            'service_url' => ['nullable', 'url'],
            'logo' => ['nullable', 'image', 'max:1024'],
        ]);

        $data = $request->only('name', 'profiles_count', 'price', 'service_url');

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('logos', 'public');
        }

        Service::create($data);

        return redirect()->route('services.index')->with('success', 'Servicio creado con éxito.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $service)
    {
        return view('services.edit', compact('service'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Service $service)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'profiles_count' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0'],
            'service_url' => ['nullable', 'url'],
            'logo' => ['nullable', 'image', 'max:1024'],
        ]);

        $data = $request->only('name', 'profiles_count', 'price', 'service_url');

        if ($request->hasFile('logo')) {
            // Delete old logo if it exists
            if ($service->logo_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($service->logo_path);
            }
            $data['logo_path'] = $request->file('logo')->store('logos', 'public');
        }

        $service->update($data);

        return redirect()->route('services.index')->with('success', 'Servicio actualizado con éxito.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service)
    {
        if ($service->logo_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($service->logo_path);
        }

        $service->delete();

        return redirect()->route('services.index')->with('success', 'Servicio eliminado con éxito.');
    }
}
