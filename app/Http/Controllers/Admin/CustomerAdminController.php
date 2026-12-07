<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\CustomerLoyalty;
use App\Models\Role;
use App\Models\User;
use App\Models\VehicleCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CustomerAdminController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Customer::with(['vehicles.category', 'memberships.plan', 'loyalty']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', '%' . $search . '%')
                  ->orWhere('phone', 'LIKE', '%' . $search . '%')
                  ->orWhere('email', 'LIKE', '%' . $search . '%')
                  ->orWhereHas('vehicles', function ($vq) use ($search) {
                      $vq->where('plate_number', 'LIKE', '%' . $search . '%');
                  });
            });
        }

        $customers = $query->latest('id')->paginate(15)->withQueryString();

        return view('admin.customers.index', compact('customers', 'search'));
    }

    public function show($id)
    {
        $customer = Customer::with([
            'user',
            'vehicles.category',
            'memberships.plan',
            'memberships.usages',
            'loyalty.rewards',
            'bookings' => function ($q) {
                $q->latest('id')->take(10);
            },
            'transactions' => function ($q) {
                $q->latest('id')->take(10);
            },
        ])->findOrFail($id);

        $categories = VehicleCategory::all();

        return view('admin.customers.show', compact('customer', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'unique:customers,phone'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $customer = Customer::create($validated);

        CustomerLoyalty::create([
            'customer_id' => $customer->id,
            'total_paid_washes' => 0,
            'current_stamps' => 0,
            'total_rewards_earned' => 0,
        ]);

        AuditLog::log('CREATE', 'CUSTOMER', "Admin/Kasir mendaftarkan customer baru: {$customer->name} ({$customer->phone})");

        return back()->with('success', "Customer {$customer->name} berhasil didaftarkan.");
    }

    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'unique:customers,phone,' . $customer->id],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $customer->update($validated);

        AuditLog::log('UPDATE', 'CUSTOMER', "Data customer {$customer->name} diperbarui.");

        return back()->with('success', "Data customer {$customer->name} berhasil diperbarui.");
    }
}
