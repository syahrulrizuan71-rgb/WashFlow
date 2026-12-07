<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\CustomerLoyalty;
use App\Models\CustomerMembership;
use App\Models\LoyaltyReward;
use App\Models\Queue;
use App\Models\Service;
use App\Models\ServiceAddon;
use App\Models\ServicePackage;
use App\Models\Transaction;
use App\Models\Vehicle;
use App\Models\VehicleCategory;
use App\Services\BillingService;
use Illuminate\Http\Request;

class PosController extends Controller
{
    protected BillingService $billingService;

    public function __construct(BillingService $billingService)
    {
        $this->billingService = $billingService;
    }

    public function create(Request $request)
    {
        $bookingId = $request->input('booking_id');
        $prefilledBooking = null;

        if ($bookingId) {
            $prefilledBooking = Booking::with(['vehicle.category', 'customer', 'package', 'service', 'addons', 'queue'])
                ->find($bookingId);
        }

        // Siap Bayar dari Antrean Hari Ini
        $readyToPayQueues = Queue::with(['vehicle.category', 'booking.customer', 'booking.package', 'booking.service', 'booking.addons'])
            ->where('queue_date', now()->toDateString())
            ->whereIn('status', ['COMPLETED', 'FINISHING', 'WASHING'])
            ->whereHas('booking', function ($q) {
                $q->whereNotIn('status', ['PAID', 'CANCELLED']);
            })
            ->get();

        $categories = VehicleCategory::all();
        $packages = ServicePackage::where('is_active', true)->get();
        $services = Service::where('is_active', true)->get();
        $addons = ServiceAddon::where('is_active', true)->get();

        return view('admin.pos.create', compact(
            'prefilledBooking',
            'readyToPayQueues',
            'categories',
            'packages',
            'services',
            'addons'
        ));
    }

    public function calculate(Request $request)
    {
        $vehicleId = (int)$request->input('vehicle_id');
        $packageId = $request->input('package_id') ? (int)$request->input('package_id') : null;
        $serviceId = $request->input('service_id') ? (int)$request->input('service_id') : null;
        $addonIds = $request->input('addon_ids', []);
        $membershipId = $request->input('customer_membership_id') ? (int)$request->input('customer_membership_id') : null;
        $rewardId = $request->input('loyalty_reward_id') ? (int)$request->input('loyalty_reward_id') : null;

        if (!$vehicleId) {
            return response()->json(['error' => 'Kendaraan belum dipilih.'], 422);
        }

        $res = $this->billingService->calculateBillingDetails(
            $vehicleId,
            $packageId,
            $serviceId,
            $addonIds,
            $membershipId,
            $rewardId
        );

        return response()->json([
            'subtotal_service' => $res['subtotal_service'],
            'subtotal_addons' => $res['subtotal_addons'],
            'vehicle_surcharge' => $res['vehicle_surcharge'],
            'discount_membership' => $res['discount_membership'],
            'discount_reward' => $res['discount_reward'],
            'grand_total' => $res['grand_total'],
            'customer_name' => $res['customer']->name,
            'plate_number' => $res['vehicle']->plate_number,
        ]);
    }

    public function getCustomerDetails(Request $request)
    {
        $customerId = $request->input('customer_id');
        $customer = Customer::with(['vehicles.category', 'memberships' => function ($q) {
            $q->where('status', 'ACTIVE')->where('expiry_date', '>=', now()->toDateString())->where('remaining_quota', '>', 0)->with('plan');
        }, 'loyalty.availableRewards'])->findOrFail($customerId);

        return response()->json($customer);
    }

    public function searchVehicle(Request $request)
    {
        $plate = trim($request->input('plate'));
        $vehicles = Vehicle::with(['customer', 'category'])
            ->where('plate_number', 'LIKE', '%' . $plate . '%')
            ->take(8)
            ->get();

        return response()->json($vehicles);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => ['nullable', 'exists:bookings,id'],
            'customer_id' => ['nullable', 'exists:customers,id'],
            'customer_name' => ['nullable', 'string', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:20'],
            'plate_number' => ['required', 'string', 'max:20'],
            'category_id' => ['required', 'exists:vehicle_categories,id'],
            'brand' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'package_id' => ['nullable', 'exists:service_packages,id'],
            'service_id' => ['nullable', 'exists:services,id'],
            'addon_ids' => ['nullable', 'array'],
            'addon_ids.*' => ['exists:service_addons,id'],
            'customer_membership_id' => ['nullable', 'exists:customer_memberships,id'],
            'loyalty_reward_id' => ['nullable', 'exists:loyalty_rewards,id'],
            'payment_method' => ['required', 'in:CASH,QRIS,TRANSFER'],
            'amount_paid' => ['required', 'numeric', 'min:0'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        // Resolusi Customer
        $customer = null;
        if (!empty($validated['customer_id'])) {
            $customer = Customer::find($validated['customer_id']);
        } elseif (!empty($validated['customer_phone'])) {
            $customer = Customer::firstOrCreate(
                ['phone' => $validated['customer_phone']],
                ['name' => $validated['customer_name'] ?? 'Pelanggan Walk-In']
            );
        }

        if (!$customer) {
            $customer = Customer::first() ?? Customer::create([
                'name' => $validated['customer_name'] ?? 'Pelanggan Walk-In',
                'phone' => '0800' . rand(10000000, 99999999),
            ]);
        }

        // Resolusi Vehicle
        $plate = strtoupper(trim($validated['plate_number']));
        $vehicle = Vehicle::firstOrCreate(
            ['plate_number' => $plate],
            [
                'customer_id' => $customer->id,
                'category_id' => $validated['category_id'],
                'brand' => $validated['brand'] ?? 'Mobil/Motor',
                'model' => $validated['model'] ?? null,
            ]
        );

        if ($customer && $vehicle->customer_id !== $customer->id) {
            $vehicle->update(['customer_id' => $customer->id]);
        }

        try {
            $transaction = $this->billingService->checkout([
                'booking_id' => $validated['booking_id'] ?? null,
                'vehicle_id' => $vehicle->id,
                'package_id' => $validated['package_id'] ?? null,
                'service_id' => $validated['service_id'] ?? null,
                'addon_ids' => $validated['addon_ids'] ?? [],
                'customer_membership_id' => $validated['customer_membership_id'] ?? null,
                'loyalty_reward_id' => $validated['loyalty_reward_id'] ?? null,
                'payment_method' => $validated['payment_method'],
                'amount_paid' => $validated['amount_paid'],
                'reference_number' => $validated['reference_number'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            return redirect()->route('admin.pos.receipt', $transaction->invoice_number)
                ->with('success', "Transaksi #{$transaction->invoice_number} berhasil dibayarkan!");
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal memproses transaksi: ' . $e->getMessage());
        }
    }

    public function receipt($invoiceNumber)
    {
        $transaction = Transaction::with([
            'customer',
            'vehicle.category',
            'cashier',
            'items',
            'payments',
            'membership.plan',
            'loyaltyReward',
        ])
        ->where('invoice_number', $invoiceNumber)
        ->firstOrFail();

        return view('admin.pos.receipt', compact('transaction'));
    }
}
