<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\CustomerMembership;
use App\Models\Queue;
use App\Models\ServicePackage;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\WashProcess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // 1. WASHER / PETUGAS CUCI: Tampilkan Dashboard Pekerjaan Lapangan
        if ($user->isWasher()) {
            return $this->washerDashboard();
        }

        // 2. OWNER / PIMPINAN: Tampilkan Dashboard Eksekutif & Finansial
        if ($user->isOwner()) {
            return $this->ownerDashboard($request);
        }

        // 3. KASIR / OPERATOR: Tampilkan Dashboard Kasir & Antrean
        if ($user->isCashier()) {
            return $this->cashierDashboard();
        }

        // 4. ADMIN: Dashboard Komprehensif
        return $this->adminDashboard();
    }

    private function adminDashboard()
    {
        $today = now()->toDateString();

        $todayBookingsCount = Booking::where('booking_date', $today)->count();
        $todayVehiclesCount = Queue::where('queue_date', $today)->count();
        $washingCount = Queue::where('queue_date', $today)->where('status', 'WASHING')->count();
        $finishingCount = Queue::where('queue_date', $today)->where('status', 'FINISHING')->count();
        $completedCount = Queue::where('queue_date', $today)->whereIn('status', ['COMPLETED', 'PAID'])->count();
        $todayRevenue = Transaction::whereDate('created_at', $today)->where('payment_status', 'PAID')->sum('grand_total');

        $totalCustomersCount = Customer::count();
        $activeMembershipsCount = CustomerMembership::where('status', 'ACTIVE')
            ->where('expiry_date', '>=', $today)
            ->where('remaining_quota', '>', 0)
            ->count();

        // Antrean Aktif
        $activeQueues = Queue::with(['vehicle.category', 'booking.customer', 'booking.package', 'booking.service', 'washProcess.washer'])
            ->where('queue_date', $today)
            ->whereIn('status', ['WAITING', 'CALLED', 'WASHING', 'FINISHING'])
            ->orderBy('is_priority', 'desc')
            ->orderBy('created_at', 'asc')
            ->take(8)
            ->get();

        // Layanan Terlaris (Top Services)
        $popularServices = TransactionItem::select('item_name', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(subtotal) as total_amount'))
            ->groupBy('item_name')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        // 7 Hari Terakhir Pendapatan
        $revenueLast7Days = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = now()->subDays($i)->toDateString();
            $label = now()->subDays($i)->isoFormat('D MMM');
            $sum = Transaction::whereDate('created_at', $d)->where('payment_status', 'PAID')->sum('grand_total');
            $revenueLast7Days[] = [
                'date' => $label,
                'revenue' => (float)$sum,
            ];
        }

        // Aktivitas Terbaru (Audit Logs)
        $recentAuditLogs = AuditLog::with('user')->latest('id')->take(8)->get();

        return view('admin.dashboard.admin', compact(
            'todayBookingsCount',
            'todayVehiclesCount',
            'washingCount',
            'finishingCount',
            'completedCount',
            'todayRevenue',
            'totalCustomersCount',
            'activeMembershipsCount',
            'activeQueues',
            'popularServices',
            'revenueLast7Days',
            'recentAuditLogs'
        ));
    }

    private function ownerDashboard(Request $request)
    {
        $period = $request->input('period', 'month'); // today, week, month, custom
        $startDate = now()->startOfMonth()->toDateString();
        $endDate = now()->toDateString();

        if ($period === 'today') {
            $startDate = now()->toDateString();
            $endDate = now()->toDateString();
        } elseif ($period === 'week') {
            $startDate = now()->startOfWeek()->toDateString();
            $endDate = now()->endOfWeek()->toDateString();
        } elseif ($period === 'month') {
            $startDate = now()->startOfMonth()->toDateString();
            $endDate = now()->endOfMonth()->toDateString();
        } elseif ($period === 'custom' && $request->filled('start_date') && $request->filled('end_date')) {
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');
        }

        $todayRevenue = Transaction::whereDate('created_at', now()->toDateString())->where('payment_status', 'PAID')->sum('grand_total');
        $periodRevenue = Transaction::whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])->where('payment_status', 'PAID')->sum('grand_total');
        $periodTransactionsCount = Transaction::whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])->where('payment_status', 'PAID')->count();
        $periodVehiclesWashed = Queue::whereBetween('queue_date', [$startDate, $endDate])->whereIn('status', ['COMPLETED', 'PAID'])->count();

        $newCustomersCount = Customer::whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])->count();
        $activeMembershipsCount = CustomerMembership::where('status', 'ACTIVE')->where('expiry_date', '>=', now()->toDateString())->where('remaining_quota', '>', 0)->count();

        $popularServices = TransactionItem::whereHas('transaction', function ($q) use ($startDate, $endDate) {
            $q->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])->where('payment_status', 'PAID');
        })
        ->select('item_name', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(subtotal) as total_amount'))
        ->groupBy('item_name')
        ->orderByDesc('total_qty')
        ->take(6)
        ->get();

        // Chart Data per hari dalam rentang periode
        $chartData = Transaction::whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])
            ->where('payment_status', 'PAID')
            ->select(DB::raw('DATE(created_at) as trx_date'), DB::raw('SUM(grand_total) as daily_revenue'), DB::raw('COUNT(id) as trx_count'))
            ->groupBy('trx_date')
            ->orderBy('trx_date', 'asc')
            ->get();

        return view('admin.dashboard.owner', compact(
            'period',
            'startDate',
            'endDate',
            'todayRevenue',
            'periodRevenue',
            'periodTransactionsCount',
            'periodVehiclesWashed',
            'newCustomersCount',
            'activeMembershipsCount',
            'popularServices',
            'chartData'
        ));
    }

    private function cashierDashboard()
    {
        $today = now()->toDateString();
        $waitingQueues = Queue::with(['vehicle.category', 'booking.customer', 'booking.package', 'booking.service', 'washProcess.washer'])
            ->where('queue_date', $today)
            ->whereIn('status', ['WAITING', 'CALLED'])
            ->orderBy('is_priority', 'desc')
            ->orderBy('created_at', 'asc')
            ->get();

        $inWashQueues = Queue::with(['vehicle.category', 'booking.customer', 'booking.package', 'washProcess.washer'])
            ->where('queue_date', $today)
            ->whereIn('status', ['WASHING', 'FINISHING'])
            ->get();

        $completedNeedPayment = Queue::with(['vehicle.category', 'booking.customer', 'booking.package', 'booking.addons'])
            ->where('queue_date', $today)
            ->where('status', 'COMPLETED')
            ->whereHas('booking', function ($q) {
                $q->where('status', 'COMPLETED');
            })
            ->get();

        $todayTrxCount = Transaction::whereDate('created_at', $today)->where('payment_status', 'PAID')->count();
        $todayRevenue = Transaction::whereDate('created_at', $today)->where('payment_status', 'PAID')->sum('grand_total');

        return view('admin.dashboard.cashier', compact(
            'waitingQueues',
            'inWashQueues',
            'completedNeedPayment',
            'todayTrxCount',
            'todayRevenue'
        ));
    }

    private function washerDashboard()
    {
        $today = now()->toDateString();
        $user = Auth::user();

        // Antrean Menunggu untuk diambil
        $waitingQueues = Queue::with(['vehicle.category', 'booking.customer', 'booking.package', 'booking.service', 'booking.addons'])
            ->where('queue_date', $today)
            ->whereIn('status', ['WAITING', 'CALLED'])
            ->orderBy('is_priority', 'desc')
            ->orderBy('created_at', 'asc')
            ->get();

        // Sedang Dicuci (Bisa yang di-handle user ini atau semua bay)
        $inWashQueues = Queue::with(['vehicle.category', 'booking.customer', 'booking.package', 'booking.service', 'booking.addons', 'washProcess.washer'])
            ->where('queue_date', $today)
            ->where('status', 'WASHING')
            ->get();

        // Sedang Finishing
        $finishingQueues = Queue::with(['vehicle.category', 'booking.customer', 'booking.package', 'booking.service', 'booking.addons', 'washProcess.washer'])
            ->where('queue_date', $today)
            ->where('status', 'FINISHING')
            ->get();

        // Selesai hari ini
        $completedToday = Queue::with(['vehicle.category', 'booking.customer', 'washProcess'])
            ->where('queue_date', $today)
            ->whereIn('status', ['COMPLETED', 'PAID'])
            ->latest('updated_at')
            ->take(10)
            ->get();

        return view('admin.dashboard.washer', compact(
            'waitingQueues',
            'inWashQueues',
            'finishingQueues',
            'completedToday'
        ));
    }
}
