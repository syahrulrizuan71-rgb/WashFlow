<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\VehicleCategory;
use Illuminate\Http\Request;

class VehicleAdminController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $category = $request->input('category_id');

        $query = Vehicle::with(['customer', 'category']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('plate_number', 'LIKE', '%' . $search . '%')
                  ->orWhere('brand', 'LIKE', '%' . $search . '%')
                  ->orWhere('model', 'LIKE', '%' . $search . '%')
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'LIKE', '%' . $search . '%');
                  });
            });
        }

        if ($category) {
            $query->where('category_id', $category);
        }

        $vehicles = $query->latest('id')->paginate(15)->withQueryString();
        $categories = VehicleCategory::all();
        $customers = Customer::orderBy('name')->get();

        return view('admin.vehicles.index', compact('vehicles', 'categories', 'customers', 'search', 'category'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'category_id' => ['required', 'exists:vehicle_categories,id'],
            'plate_number' => ['required', 'string', 'max:20', 'unique:vehicles,plate_number'],
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'color' => ['nullable', 'string', 'max:50'],
            'year' => ['nullable', 'integer', 'min:1990', 'max:' . (date('Y') + 1)],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $vehicle = Vehicle::create([
            'customer_id' => $validated['customer_id'],
            'category_id' => $validated['category_id'],
            'plate_number' => strtoupper(trim($validated['plate_number'])),
            'brand' => $validated['brand'],
            'model' => $validated['model'],
            'color' => $validated['color'] ?? null,
            'year' => $validated['year'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        AuditLog::log('CREATE', 'VEHICLE', "Admin menambahkan kendaraan {$vehicle->plate_number} untuk customer {$vehicle->customer->name}");

        return back()->with('success', "Kendaraan {$vehicle->plate_number} berhasil didaftarkan.");
    }

    public function update(Request $request, $id)
    {
        $vehicle = Vehicle::findOrFail($id);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:vehicle_categories,id'],
            'plate_number' => ['required', 'string', 'max:20', 'unique:vehicles,plate_number,' . $vehicle->id],
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'color' => ['nullable', 'string', 'max:50'],
            'year' => ['nullable', 'integer'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $vehicle->update([
            'category_id' => $validated['category_id'],
            'plate_number' => strtoupper(trim($validated['plate_number'])),
            'brand' => $validated['brand'],
            'model' => $validated['model'],
            'color' => $validated['color'] ?? null,
            'year' => $validated['year'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        AuditLog::log('UPDATE', 'VEHICLE', "Data kendaraan {$vehicle->plate_number} diperbarui.");

        return back()->with('success', "Data kendaraan {$vehicle->plate_number} berhasil diperbarui.");
    }
}
