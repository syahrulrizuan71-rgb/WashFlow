<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\CustomerMembership;
use App\Models\MembershipPlan;
use App\Models\Vehicle;
use App\Services\MembershipService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MembershipAdminController extends Controller
{
    protected MembershipService $membershipService;

    public function __construct(MembershipService $membershipService)
    {
        $this->membershipService = $membershipService;
    }

    public function index(Request $request)
    {
        $plans = MembershipPlan::withCount('customerMemberships')->get();
        $status = $request->input('status');
        $search = $request->input('search');

        $query = CustomerMembership::with(['customer', 'plan', 'vehicle.category']);

        if ($status) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->whereHas('customer', function ($q) use ($search) {
                $q->where('name', 'LIKE', '%' . $search . '%')
                  ->orWhere('phone', 'LIKE', '%' . $search . '%');
            });
        }

        $customerMemberships = $query->latest('id')->paginate(15)->withQueryString();
        $customers = Customer::orderBy('name')->get();
        $vehicles = Vehicle::with('customer')->get();

        return view('admin.memberships.index', compact('plans', 'customerMemberships', 'customers', 'vehicles', 'status', 'search'));
    }

    public function storePlan(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'total_quota' => ['required', 'integer', 'min:1'],
            'bonus_quota' => ['required', 'integer', 'min:0'],
            'duration_months' => ['required', 'integer', 'min:1'],
            'surcharge_large_vehicle' => ['required', 'numeric', 'min:0'],
            'is_priority_queue' => ['boolean'],
            'allowed_vehicle_types' => ['nullable', 'string', 'max:100'],
            'benefits_description' => ['nullable', 'string'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_priority_queue'] = $request->has('is_priority_queue');
        $validated['is_active'] = true;

        $plan = MembershipPlan::create($validated);
        AuditLog::log('CREATE', 'MEMBERSHIP_PLAN', "Paket membership baru dibuat: {$plan->name}");

        return back()->with('success', "Paket {$plan->name} berhasil ditambahkan.");
    }

    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'plan_id' => ['required', 'exists:membership_plans,id'],
            'vehicle_id' => ['nullable', 'exists:vehicles,id'],
            'payment_method' => ['required', 'in:CASH,QRIS,TRANSFER'],
        ]);

        $customer = Customer::findOrFail($validated['customer_id']);
        $plan = MembershipPlan::findOrFail($validated['plan_id']);
        $vehicle = !empty($validated['vehicle_id']) ? Vehicle::find($validated['vehicle_id']) : null;

        try {
            $membership = $this->membershipService->subscribe($customer, $plan, $vehicle, $validated['payment_method']);
            return back()->with('success', "Pendaftaran membership {$plan->name} untuk customer {$customer->name} berhasil! Kuota {$membership->total_quota}x aktif.");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mendaftarkan membership: ' . $e->getMessage());
        }
    }
}
