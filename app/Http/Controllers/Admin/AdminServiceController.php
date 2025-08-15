<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminService;
use Illuminate\Http\Request;

class AdminServiceController extends Controller
{
    public function index()
    {
        $services = AdminService::latest()->get();
        return view('admin.adminservices.index', compact('services'));
    }

    public function create()
    {
        return view('admin.adminservices.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'nullable|string|max:100', // Ex: 'fas fa-cogs'
        ]);

        AdminService::create($validated);
        return redirect()->route('admin.adminservices.index')->with('success', 'Service ajouté avec succès.');
    }

    public function edit(AdminService $service)
    {
        return view('admin.adminservices.edit', compact('service'));
    }

    public function update(Request $request, AdminService $service)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'nullable|string|max:100',
        ]);

        $service->update($validated);
        return redirect()->route('admin.adminservices.index')->with('success', 'Service mis à jour avec succès.');
    }

    public function destroy(AdminService $service)
    {
        $service->delete();
        return redirect()->route('admin.adminservices.index')->with('success', 'Service supprimé avec succès.');
    }
}
