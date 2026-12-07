<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Service;
use App\Models\ServiceAddon;
use App\Models\ServicePackage;
use App\Models\ServicePackageItem;
use App\Models\VehicleCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceAdminController extends Controller
{
    public function index()
    {
        $categories = VehicleCategory::all();
        $packages = ServicePackage::with('items')->get();
        $services = Service::all();
        $addons = ServiceAddon::all();

        return view('admin.services.index', compact('categories', 'packages', 'services', 'addons'));
    }

    // PACKAGE ACTIONS
    public function storePackage(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'target_vehicle_desc' => ['nullable', 'string', 'max:255'],
            'price_small_medium' => ['required', 'numeric', 'min:0'],
            'price_large_vip' => ['required', 'numeric', 'min:0'],
            'estimated_duration_minutes' => ['required', 'integer', 'min:5'],
            'items' => ['nullable', 'string'], // newline-separated items
        ]);

        $slug = Str::slug($validated['name']);
        $package = ServicePackage::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'target_vehicle_desc' => $validated['target_vehicle_desc'] ?? null,
            'price_small_medium' => $validated['price_small_medium'],
            'price_large_vip' => $validated['price_large_vip'],
            'estimated_duration_minutes' => $validated['estimated_duration_minutes'],
            'is_active' => true,
        ]);

        if (!empty($validated['items'])) {
            $itemLines = array_filter(array_map('trim', explode("\n", $validated['items'])));
            foreach ($itemLines as $item) {
                ServicePackageItem::create([
                    'package_id' => $package->id,
                    'item_name' => $item,
                ]);
            }
        }

        AuditLog::log('CREATE', 'MASTER_PACKAGE', "Paket cuci baru dibuat: {$package->name}");

        return back()->with('success', "Paket {$package->name} berhasil ditambahkan.");
    }

    public function updatePackage(Request $request, $id)
    {
        $package = ServicePackage::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'target_vehicle_desc' => ['nullable', 'string', 'max:255'],
            'price_small_medium' => ['required', 'numeric', 'min:0'],
            'price_large_vip' => ['required', 'numeric', 'min:0'],
            'estimated_duration_minutes' => ['required', 'integer', 'min:5'],
            'is_active' => ['boolean'],
            'items' => ['nullable', 'string'],
        ]);

        $package->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'target_vehicle_desc' => $validated['target_vehicle_desc'] ?? null,
            'price_small_medium' => $validated['price_small_medium'],
            'price_large_vip' => $validated['price_large_vip'],
            'estimated_duration_minutes' => $validated['estimated_duration_minutes'],
            'is_active' => $request->has('is_active'),
        ]);

        if (isset($validated['items'])) {
            $package->items()->delete();
            $itemLines = array_filter(array_map('trim', explode("\n", $validated['items'])));
            foreach ($itemLines as $item) {
                ServicePackageItem::create([
                    'package_id' => $package->id,
                    'item_name' => $item,
                ]);
            }
        }

        AuditLog::log('UPDATE', 'MASTER_PACKAGE', "Paket cuci {$package->name} diperbarui.");

        return back()->with('success', "Paket {$package->name} berhasil diperbarui.");
    }

    // ADDON ACTIONS
    public function storeAddon(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'estimated_duration_minutes' => ['required', 'integer', 'min:5'],
            'description' => ['nullable', 'string'],
        ]);

        $addon = ServiceAddon::create($validated);
        AuditLog::log('CREATE', 'MASTER_ADDON', "Add-on baru dibuat: {$addon->name}");

        return back()->with('success', "Layanan tambahan {$addon->name} berhasil ditambahkan.");
    }

    public function updateAddon(Request $request, $id)
    {
        $addon = ServiceAddon::findOrFail($id);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'estimated_duration_minutes' => ['required', 'integer', 'min:5'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);

        $validated['is_active'] = $request->has('is_active');
        $addon->update($validated);

        AuditLog::log('UPDATE', 'MASTER_ADDON', "Add-on {$addon->name} diperbarui.");

        return back()->with('success', "Layanan tambahan {$addon->name} berhasil diperbarui.");
    }

    // CATEGORY ACTIONS
    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:MOTOR,MOBIL'],
            'surcharge_amount' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        $cat = VehicleCategory::create($validated);
        AuditLog::log('CREATE', 'MASTER_CATEGORY', "Kategori kendaraan baru dibuat: {$cat->name}");

        return back()->with('success', "Kategori {$cat->name} berhasil ditambahkan.");
    }

    public function updateCategory(Request $request, $id)
    {
        $cat = VehicleCategory::findOrFail($id);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:MOTOR,MOBIL'],
            'surcharge_amount' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        $cat->update($validated);
        AuditLog::log('UPDATE', 'MASTER_CATEGORY', "Kategori kendaraan {$cat->name} diperbarui.");

        return back()->with('success', "Kategori {$cat->name} berhasil diperbarui.");
    }
}
