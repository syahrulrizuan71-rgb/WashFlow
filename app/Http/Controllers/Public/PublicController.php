<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\MembershipPlan;
use App\Models\Queue;
use App\Models\Service;
use App\Models\ServiceAddon;
use App\Models\ServicePackage;
use App\Models\Vehicle;
use App\Models\VehicleCategory;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PublicController extends Controller
{
    public const TRACKING_STEPS = [
        'BOOKED' => ['label' => 'Booking', 'icon' => 'bi-calendar-check'],
        'WAITING' => ['label' => 'Antrean', 'icon' => 'bi-clock'],
        'CALLED' => ['label' => 'Dipanggil', 'icon' => 'bi-megaphone'],
        'WASHING' => ['label' => 'Dicuci', 'icon' => 'bi-droplet-half'],
        'FINISHING' => ['label' => 'Finishing', 'icon' => 'bi-stars'],
        'COMPLETED' => ['label' => 'Selesai', 'icon' => 'bi-check-circle'],
        'PAID' => ['label' => 'Lunas', 'icon' => 'bi-receipt'],
    ];

    protected BookingService $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    /**
     * Cari booking terbaru berdasarkan kode booking, plat nomor (dengan/tanpa spasi), atau nomor antrean.
     */
    protected function findTrackedBooking(?string $query): ?Booking
    {
        $cleaned = trim((string) $query);
        if ($cleaned === '') {
            return null;
        }

        $compact = preg_replace('/\s+/', '', strtoupper($cleaned));
        $upper = strtoupper($cleaned);

        return Booking::with([
            'vehicle.category',
            'customer',
            'package',
            'service',
            'addons',
            'queue.washProcess.washer',
            'transaction',
        ])
            ->where(function ($root) use ($upper, $compact) {
                $root->whereRaw('UPPER(booking_code) = ?', [$upper])
                    ->orWhereHas('vehicle', function ($q) use ($upper, $compact) {
                        $q->whereRaw("REPLACE(UPPER(plate_number), ' ', '') LIKE ?", ['%' . $compact . '%'])
                          ->orWhereRaw('UPPER(plate_number) LIKE ?', ['%' . $upper . '%']);
                    })
                    ->orWhereHas('queue', function ($q) use ($upper, $compact) {
                        $q->whereRaw('UPPER(queue_number) = ?', [$compact])
                          ->orWhereRaw('UPPER(queue_number) = ?', [$upper]);
                    });
            })
            ->latest('id')
            ->first();
    }

    /**
     * Format data status tracking secara seragam untuk SSR Blade dan API JSON live polling.
     */
    protected function formatTrackingData(?Booking $booking): ?array
    {
        if (!$booking) {
            return null;
        }

        $queue = $booking->queue;
        $statusKeys = array_keys(self::TRACKING_STEPS);
        $isCancelled = $booking->status === 'CANCELLED';
        $isPaid = $booking->status === 'PAID';
        $isFinal = $isPaid || $isCancelled;

        $currentIndex = array_search($booking->status, $statusKeys, true);
        if ($isCancelled || $currentIndex === false) {
            $currentIndex = -1;
        }

        $maxIndex = max(1, count($statusKeys) - 1);
        $fillPct = $currentIndex >= 0 ? round(($currentIndex / $maxIndex) * 100, 4) : 0;

        $statusMeta = match ($booking->status) {
            'BOOKED' => ['label' => 'Booking Terjadwal', 'badge_class' => 'wf-badge-amber', 'icon' => 'bi-calendar-check-fill'],
            'WAITING' => ['label' => 'Dalam Antrean', 'badge_class' => 'wf-badge-amber', 'icon' => 'bi-clock-fill'],
            'CALLED' => ['label' => 'Dipanggil ke Bay', 'badge_class' => 'wf-badge-amber', 'icon' => 'bi-megaphone-fill'],
            'WASHING' => ['label' => 'Sedang Dicuci', 'badge_class' => 'wf-badge-amber', 'icon' => 'bi-droplet-half'],
            'FINISHING' => ['label' => 'Tahap Finishing', 'badge_class' => 'wf-badge-amber', 'icon' => 'bi-stars'],
            'COMPLETED' => ['label' => 'Selesai Cuci • Siap Bayar', 'badge_class' => 'wf-badge-green', 'icon' => 'bi-check-circle-fill'],
            'PAID' => ['label' => 'Lunas • Selesai', 'badge_class' => 'wf-badge-green', 'icon' => 'bi-patch-check-fill'],
            'CANCELLED' => ['label' => 'Dibatalkan', 'badge_class' => 'wf-badge-rose', 'icon' => 'bi-x-circle-fill'],
            default => ['label' => $booking->status, 'badge_class' => 'wf-badge-amber', 'icon' => 'bi-info-circle-fill'],
        };

        $steps = [];
        foreach (self::TRACKING_STEPS as $key => $info) {
            $stepIndex = array_search($key, $statusKeys, true);
            $isPassed = !$isCancelled && ($isPaid ? $stepIndex <= $currentIndex : $stepIndex < $currentIndex);
            $isCurrent = !$isCancelled && !$isPaid && $stepIndex === $currentIndex;

            $steps[] = [
                'key' => $key,
                'label' => $info['label'],
                'icon' => $info['icon'],
                'is_passed' => $isPassed,
                'is_current' => $isCurrent,
            ];
        }

        return [
            'booking_code' => $booking->booking_code,
            'status' => $booking->status,
            'status_label' => $statusMeta['label'],
            'status_badge_class' => $statusMeta['badge_class'],
            'status_icon' => $statusMeta['icon'],
            'is_paid' => $isPaid,
            'is_cancelled' => $isCancelled,
            'is_final' => $isFinal,
            'fill_pct' => $fillPct,
            'steps' => $steps,
            'plate_number' => $booking->vehicle->plate_number ?? '-',
            'vehicle_summary' => trim(($booking->vehicle->brand ?? '') . ' ' . ($booking->vehicle->model ?? ''))
                . ' • ' . ($booking->vehicle->category->name ?? 'Mobil')
                . ' • Pemilik: ' . ($booking->customer->name ?? '-'),
            'is_priority' => (bool) ($queue?->is_priority),
            'queue_number' => $queue?->queue_number,
            'service_name' => $booking->package->name ?? ($booking->service->name ?? 'Paket Cuci'),
            'addons' => $booking->addons->pluck('name')->values()->all(),
            'estimated_duration_minutes' => (int) $booking->estimated_duration_minutes,
            'washer_name' => $queue?->washProcess?->washer?->name,
            'notes' => $booking->notes,
            'cancelled_reason' => $booking->cancelled_reason,
            'invoice_number' => $booking->transaction?->invoice_number,
        ];
    }

    /**
     * Ambil ringkasan statistik antrean harian.
     */
    protected function getDailyQueueStats(): array
    {
        $today = now()->toDateString();

        return [
            'active_queues' => Queue::where('queue_date', $today)
                ->whereIn('status', ['WAITING', 'CALLED', 'WASHING', 'FINISHING'])
                ->count(),
            'today_washed' => Queue::where('queue_date', $today)
                ->whereIn('status', ['COMPLETED', 'PAID'])
                ->count(),
        ];
    }

    public function home(Request $request)
    {
        $packages = ServicePackage::with('items')->where('is_active', true)->get();
        $services = Service::where('is_active', true)->get();
        $motorServices = $services->where('type', 'MOTOR')->values();
        $addons = ServiceAddon::where('is_active', true)->get();
        $membershipPlans = MembershipPlan::where('is_active', true)->get();
        $categories = VehicleCategory::all();

        $stats = $this->getDailyQueueStats();
        $activeQueuesCount = $stats['active_queues'];
        $todayWashedCount = $stats['today_washed'];

        $query = trim((string) $request->input('q', ''));
        $booking = $this->findTrackedBooking($query);
        $queue = $booking?->queue;
        $trackingData = $this->formatTrackingData($booking);

        return view('public.home', compact(
            'packages',
            'services',
            'motorServices',
            'addons',
            'membershipPlans',
            'categories',
            'activeQueuesCount',
            'todayWashedCount',
            'booking',
            'queue',
            'trackingData',
            'query'
        ));
    }

    public function trackingStatus(Request $request)
    {
        $query = trim((string) $request->input('q', ''));
        $booking = $this->findTrackedBooking($query);
        $trackingData = $this->formatTrackingData($booking);

        return response()->json([
            'found' => $trackingData !== null,
            'query' => $query,
            'tracking' => $trackingData,
            'stats' => $this->getDailyQueueStats(),
        ]);
    }

    public function services()
    {
        return redirect()->to(route('home') . '#layanan');
    }

    public function pricing()
    {
        return redirect()->to(route('home') . '#harga');
    }

    public function membership()
    {
        return redirect()->to(route('home') . '#membership');
    }

    public function loyalty()
    {
        return redirect()->to(route('home') . '#loyalty');
    }

    public function tracking(Request $request)
    {
        $q = trim((string) $request->input('q', ''));
        $params = $q !== '' ? ['q' => $q] : [];
        $anchor = $q !== '' ? '#tracking-result' : '#tracking';
        return redirect()->to(route('home', $params) . $anchor);
    }

    public function booking(Request $request)
    {
        $params = array_filter([
            'package_id' => $request->input('package_id'),
            'service_id' => $request->input('service_id'),
        ]);
        return redirect()->to(route('home', $params) . '#booking');
    }

    public function calculateEstimate(Request $request)
    {
        $categoryId = (int) $request->input('category_id');
        $packageId = $request->input('package_id') ? (int) $request->input('package_id') : null;
        $serviceId = $request->input('service_id') ? (int) $request->input('service_id') : null;
        $addonIds = $request->input('addon_ids', []);

        $res = $this->bookingService->calculateEstimations($categoryId, $packageId, $serviceId, $addonIds);

        return response()->json($res);
    }

    public function storeBooking(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'plate_number' => ['required', 'string', 'max:20'],
            'category_id' => ['required', 'exists:vehicle_categories,id'],
            'brand' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'color' => ['nullable', 'string', 'max:50'],
            'package_id' => ['nullable', 'exists:service_packages,id'],
            'service_id' => ['nullable', 'exists:services,id'],
            'addon_ids' => ['nullable', 'array'],
            'addon_ids.*' => ['exists:service_addons,id'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'booking_time' => ['required', 'string'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'customer_name.required' => 'Nama lengkap wajib diisi.',
            'customer_phone.required' => 'Nomor WhatsApp wajib diisi.',
            'plate_number.required' => 'Nomor polisi (Plat) wajib diisi.',
            'booking_date.after_or_equal' => 'Tanggal booking tidak boleh di masa lampau.',
        ]);

        if ($validator->fails()) {
            return redirect()->to(route('home') . '#booking')
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();

        $customer = Customer::firstOrCreate(
            ['phone' => $validated['customer_phone']],
            [
                'name' => $validated['customer_name'],
                'user_id' => auth()->id() ?? null,
            ]
        );

        $plate = strtoupper(trim($validated['plate_number']));
        $vehicle = Vehicle::firstOrCreate(
            ['plate_number' => $plate],
            [
                'customer_id' => $customer->id,
                'category_id' => $validated['category_id'],
                'brand' => $validated['brand'] ?? 'Kendaraan',
                'model' => $validated['model'] ?? null,
                'color' => $validated['color'] ?? null,
            ]
        );

        $booking = $this->bookingService->createBooking([
            'vehicle_id' => $vehicle->id,
            'package_id' => $validated['package_id'] ?? null,
            'service_id' => $validated['service_id'] ?? null,
            'addon_ids' => $validated['addon_ids'] ?? [],
            'booking_date' => $validated['booking_date'],
            'booking_time' => $validated['booking_time'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->to(route('home', ['q' => $booking->booking_code]) . '#tracking-result')
            ->with('success', "Booking berhasil! Kode reservasi Anda: {$booking->booking_code}. Silakan pantau status Anda di bawah.");
    }

    public function about()
    {
        return redirect()->to(route('home') . '#tentang');
    }

    public function contact()
    {
        return redirect()->to(route('home') . '#kontak');
    }
}
