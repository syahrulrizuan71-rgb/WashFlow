<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Service;
use App\Models\ServiceAddon;
use App\Models\ServicePackage;
use App\Models\Vehicle;
use App\Models\VehicleCategory;
use App\Services\BookingService;
use Illuminate\Http\Request;

class BookingAdminController extends Controller
{
    protected BookingService $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function index(Request $request)
    {
        $status = $request->input('status');
        $date = $request->input('date');
        $search = $request->input('search');

        $query = Booking::with(['customer', 'vehicle.category', 'package', 'service', 'queue']);

        if ($status) {
            $query->where('status', $status);
        }

        if ($date) {
            $query->where('booking_date', $date);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'LIKE', '%' . $search . '%')
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'LIKE', '%' . $search . '%')
                         ->orWhere('phone', 'LIKE', '%' . $search . '%');
                  })
                  ->orWhereHas('vehicle', function ($vq) use ($search) {
                      $vq->where('plate_number', 'LIKE', '%' . $search . '%');
                  });
            });
        }

        $bookings = $query->latest('id')->paginate(15)->withQueryString();

        return view('admin.bookings.index', compact('bookings', 'status', 'date', 'search'));
    }

    public function pendingSummary()
    {
        $count = Booking::where('status', 'BOOKED')->count();
        $recent = Booking::with(['customer:id,name', 'vehicle:id,plate_number'])
            ->where('status', 'BOOKED')
            ->latest('id')
            ->take(3)
            ->get()
            ->map(fn ($b) => [
                'booking_code' => $b->booking_code,
                'customer_name' => $b->customer->name ?? 'Pelanggan',
                'plate_number' => $b->vehicle->plate_number ?? '-',
                'booking_date' => $b->booking_date?->format('d/m'),
                'booking_time' => substr((string) $b->booking_time, 0, 5),
            ]);

        return response()->json([
            'count' => $count,
            'recent' => $recent,
        ]);
    }

    public function confirm(Booking $booking)
    {
        try {
            $queue = $this->bookingService->confirmBookingToQueue($booking);
            return back()->with('success', "Booking {$booking->booking_code} dikonfirmasi! Masuk ke nomor antrean: {$queue->queue_number}");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengonfirmasi booking: ' . $e->getMessage());
        }
    }

    public function cancel(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ]);

        $this->bookingService->cancelBooking($booking, $validated['reason']);
        return back()->with('success', "Booking {$booking->booking_code} berhasil dibatalkan.");
    }
}
