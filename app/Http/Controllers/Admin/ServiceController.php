<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::latest()->get();
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'rate' => 'required',
        ]);

        $service = Service::create($request->all());

        // Auto-generate orders for all customers for the new service.
        app(\App\Services\AutoOrderGenerator::class)->generateForService($service);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service created successfully');
    }


    public function edit($id)
    {
        $service = Service::findOrFail($id);
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);
        $service->update($request->all());

        return redirect()->route('admin.services.index')
            ->with('success', 'Service updated');
    }

    public function destroy($id)
    {
        Service::destroy($id);

        return redirect()->back()
            ->with('success', 'Service deleted');
    }
}