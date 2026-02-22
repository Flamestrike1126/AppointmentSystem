<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');

        $services = Service::query()
            ->when($q, function ($query) use ($q) {
                $query->where('service_id', 'like', "%{$q}%")
                    ->orWhere('service_name', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            })
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.services', compact('services', 'q'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'service_id'   => ['required', 'string', 'max:50', 'unique:services,service_id'],
            'service_name' => ['required', 'string', 'max:255'],
            'description'  => ['nullable', 'string', 'max:1000'],
            'price'        => ['required', 'numeric', 'min:0'],
        ]);

        Service::create($data);

        return redirect()->route('admin.services')->with('success', 'Service created successfully.');
    }

    public function update(Request $request, Service $service)
{
    $data = $request->validate([
        'service_name' => ['required', 'string', 'max:255'],
        'description'  => ['nullable', 'string', 'max:1000'],
        'price'        => ['required', 'numeric', 'min:0'],
    ]);

    $service->update($data);

    return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
}

    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()->route('admin.services')->with('success', 'Service deleted successfully.');
    }
}
