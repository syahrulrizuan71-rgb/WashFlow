<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\CustomerLoyalty;
use App\Models\CustomerMembership;
use App\Models\LoyaltyReward;
use App\Models\MembershipPlan;
use App\Models\Service;
use App\Models\ServiceAddon;
use App\Models\ServicePackage;
use App\Models\Transaction;
use App\Models\Vehicle;
use App\Models\VehicleCategory;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CustomerDashboardController extends Controller
{
    protected BookingService $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    private function getCustomer(): Customer
    {
        $user = Auth::user();
        $customer = Customer::firstOrCreate(
            ['user_id' => $user->id],
            [
                'name' => $user->name,
                'phone' => $user->phone ?? '0812' . rand(10000000, 99999999),
                'email' => $user->email,
            ]
        );
        return $customer;
    }

    public function dashboard()
    {
        $customer = $this->getCustomer();
        $vehicles = $customer->vehicles()->with('category')->get();

        // Active Booking / Ongoing Wash
        $activeBooking = Booking::with(['vehicle.category', 'package', 'service', 'queue.washProcess.washer'])
            ->where('customer_id', $customer->id)
            ->whereNotIn('status', ['COMPLETED', 'PAID', 'CANCELLED'])
            ->latest('id')
            ->first();

        // Active Membership
        $activeMembership = CustomerMembership::with('plan', 'vehicle')
            ->where('customer_id', $customer->id)
            ->where('status', 'ACTIVE')
            ->where('expiry_date', '>=', now()->toDateString())
            ->where('remaining_quota', '>', 0)
            ->latest('id')
            ->first();

        // Loyalty Info
        $loyalty = CustomerLoyalty::with('availableRewards')
            ->firstOrCreate(
                ['customer_id' => $customer->id],
                ['total_paid_washes' => 0, 'current_stamps' => 0, 'total_rewards_earned' => 0]
            );

        // Recent Transactions
        $recentTransactions = Transaction::where('customer_id', $customer->id)
            ->with(['vehicle', 'items'])
            ->latest('id')
            ->take(5)
            ->get();

        return view('customer.dashboard', compact(
            'customer',
            'vehicles',
            'activeBooking',
            'activeMembership',
            'loyalty',
            'recentTransactions'
        ));
    }

    public function vehicles()
    {
        $customer = $this->getCustomer();
        $vehicles = $customer->vehicles()->with('category')->latest('id')->get();
        $categories = VehicleCategory::all();

        return view('customer.vehicles.index', compact('customer', 'vehicles', 'categories'));
    }

    public function storeVehicle(Request $request)
    {
        $customer = $this->getCustomer();

        $validated = $request->validate([
            'plate_number' => ['required', 'string', 'max:20', 'unique:vehicles,plate_number'],
            'category_id' => ['required', 'exists:vehicle_categories,id'],
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'color' => ['nullable', 'string', 'max:50'],
            'year' => ['nullable', 'integer', 'min:1990', 'max:' . (date('Y') + 1)],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'plate_number.required' => 'Nomor polisi plat nomor wajib diisi.',
            'plate_number.unique' => 'Plat nomor ini sudah terdaftar di sistem.',
            'category_id.required' => 'Kategori kendaraan wajib dipilih.',
            'brand.required' => 'Merek kendaraan wajib diisi.',
            'model.required' => 'Model kendaraan wajib diisi.',
        ]);

        $vehicle = Vehicle::create([
            'customer_id' => $customer->id,
            'category_id' => $validated['category_id'],
            'plate_number' => strtoupper(trim($validated['plate_number'])),
            'brand' => $validated['brand'],
            'model' => $validated['model'],
            'color' => $validated['color'] ?? null,
            'year' => $validated['year'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        AuditLog::log('CREATE', 'VEHICLE', "Customer {$customer->name} menambahkan kendaraan {$vehicle->plate_number} ({$vehicle->brand} {$vehicle->model})");

        return back()->with('success', "Kendaraan {$vehicle->plate_number} berhasil ditambahkan ke akun Anda.");
    }

    public function bookings()
    {
        $customer = $this->getCustomer();
        $bookings = Booking::with(['vehicle.category', 'package', 'service', 'queue'])
            ->where('customer_id', $customer->id)
            ->latest('id')
            ->paginate(10);

        return view('customer.bookings.index', compact('customer', 'bookings'));
    }

    public function createBooking()
    {
        $customer = $this->getCustomer();
        $vehicles = $customer->vehicles()->with('category')->get();
        $categories = VehicleCategory::all();
        $packages = ServicePackage::where('is_active', true)->get();
        $services = Service::where('is_active', true)->get();
        $addons = ServiceAddon::where('is_active', true)->get();

        return view('customer.bookings.create', compact('customer', 'vehicles', 'categories', 'packages', 'services', 'addons'));
    }

    public function storeBooking(Request $request)
    {
        $customer = $this->getCustomer();

        $validated = $request->validate([
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'package_id' => ['nullable', 'exists:service_packages,id'],
            'service_id' => ['nullable', 'exists:services,id'],
            'addon_ids' => ['nullable', 'array'],
            'addon_ids.*' => ['exists:service_addons,id'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'booking_time' => ['required', 'string'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $booking = $this->bookingService->createBooking([
            'vehicle_id' => $validated['vehicle_id'],
            'package_id' => $validated['package_id'] ?? null,
            'service_id' => $validated['service_id'] ?? null,
            'addon_ids' => $validated['addon_ids'] ?? [],
            'booking_date' => $validated['booking_date'],
            'booking_time' => $validated['booking_time'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('customer.bookings.tracking', $booking->booking_code)
            ->with('success', "Reservasi berhasil dibuat dengan kode: {$booking->booking_code}");
    }

    public function trackingBooking($code)
    {
        $customer = $this->getCustomer();
        $booking = Booking::with(['vehicle.category', 'package', 'service', 'addons', 'queue.washProcess.washer'])
            ->where('booking_code', $code)
            ->where('customer_id', $customer->id)
            ->firstOrFail();

        $queue = $booking->queue;

        return view('customer.bookings.tracking', compact('booking', 'queue'));
    }

    public function membership()
    {
        $customer = $this->getCustomer();
        $memberships = CustomerMembership::with(['plan', 'vehicle', 'usages'])
            ->where('customer_id', $customer->id)
            ->latest('id')
            ->get();

        $availablePlans = MembershipPlan::where('is_active', true)->get();

        return view('customer.membership.index', compact('customer', 'memberships', 'availablePlans'));
    }

    public function loyalty()
    {
        $customer = $this->getCustomer();
        $loyalty = CustomerLoyalty::with(['rewards' => function ($q) {
            $q->latest('id');
        }])->firstOrCreate(
            ['customer_id' => $customer->id],
            ['total_paid_washes' => 0, 'current_stamps' => 0, 'total_rewards_earned' => 0]
        );

        return view('customer.loyalty.index', compact('customer', 'loyalty'));
    }

    public function transactions()
    {
        $customer = $this->getCustomer();
        $transactions = Transaction::with(['vehicle', 'items', 'latestPayment'])
            ->where('customer_id', $customer->id)
            ->latest('id')
            ->paginate(10);

        return view('customer.transactions.index', compact('customer', 'transactions'));
    }

    public function showReceipt($invoiceNumber)
    {
        $customer = $this->getCustomer();
        $transaction = Transaction::with(['customer', 'vehicle.category', 'cashier', 'items', 'payments', 'membership.plan', 'loyaltyReward'])
            ->where('invoice_number', $invoiceNumber)
            ->where('customer_id', $customer->id)
            ->firstOrFail();

        return view('customer.transactions.receipt', compact('transaction'));
    }

    public function profile()
    {
        $user = Auth::user();
        $customer = $this->getCustomer();
        return view('customer.profile', compact('user', 'customer'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $customer = $this->getCustomer();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'current_password' => ['nullable', 'required_with:new_password', 'current_password'],
            'new_password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'phone.required' => 'Nomor HP wajib diisi.',
            'new_password.min' => 'Password baru minimal 6 karakter.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user->name = $validated['name'];
        $user->phone = $validated['phone'];
        if (!empty($validated['new_password'])) {
            $user->password = Hash::make($validated['new_password']);
        }
        $user->save();

        $customer->name = $validated['name'];
        $customer->phone = $validated['phone'];
        $customer->address = $validated['address'] ?? null;
        $customer->save();

        AuditLog::log('UPDATE_PROFILE', 'ACCOUNT', "User {$user->name} memperbarui data profil.");

        return back()->with('success', 'Profil Anda berhasil diperbarui.');
    }
}
