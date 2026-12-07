<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerMembership;
use App\Models\Queue;
use App\Models\ServicePackage;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Vehicle;
use App\Models\WashProcess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportAdminController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->input('type', 'revenue'); // revenue, transaction, service, vehicle, customer, membership, operational
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        $reportData = $this->generateReportData($type, $startDate, $endDate);

        return view('admin.reports.index', compact('type', 'startDate', 'endDate', 'reportData'));
    }

    public function print(Request $request)
    {
        $type = $request->input('type', 'revenue');
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        $reportData = $this->generateReportData($type, $startDate, $endDate);

        return view('admin.reports.print', compact('type', 'startDate', 'endDate', 'reportData'));
    }

    private function generateReportData(string $type, string $startDate, string $endDate): array
    {
        $data = [];

        if ($type === 'revenue' || $type === 'transaction') {
            $transactions = Transaction::with(['customer', 'vehicle.category', 'cashier', 'items'])
                ->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])
                ->where('payment_status', 'PAID')
                ->latest('created_at')
                ->get();

            $totalGrand = $transactions->sum('grand_total');
            $totalCash = $transactions->where('payment_method', 'CASH')->sum('grand_total');
            $totalQris = $transactions->where('payment_method', 'QRIS')->sum('grand_total');
            $totalTransfer = $transactions->where('payment_method', 'TRANSFER')->sum('grand_total');
            $totalDiscount = $transactions->sum('discount_amount') + $transactions->sum('reward_deduction');

            $data = [
                'transactions' => $transactions,
                'total_grand' => $totalGrand,
                'total_cash' => $totalCash,
                'total_qris' => $totalQris,
                'total_transfer' => $totalTransfer,
                'total_discount' => $totalDiscount,
                'count' => $transactions->count(),
            ];
        } elseif ($type === 'service') {
            $services = TransactionItem::whereHas('transaction', function ($q) use ($startDate, $endDate) {
                $q->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])->where('payment_status', 'PAID');
            })
            ->select('item_name', 'item_type', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(subtotal) as total_revenue'))
            ->groupBy('item_name', 'item_type')
            ->orderByDesc('total_qty')
            ->get();

            $data = [
                'services' => $services,
                'total_revenue' => $services->sum('total_revenue'),
                'total_qty' => $services->sum('total_qty'),
            ];
        } elseif ($type === 'vehicle') {
            $vehicles = Queue::with('vehicle.category')
                ->whereBetween('queue_date', [$startDate, $endDate])
                ->whereIn('status', ['COMPLETED', 'PAID'])
                ->select('vehicle_id', DB::raw('COUNT(id) as total_washed'))
                ->groupBy('vehicle_id')
                ->orderByDesc('total_washed')
                ->get();

            $data = [
                'vehicles' => $vehicles,
                'total_washed_count' => $vehicles->sum('total_washed'),
            ];
        } elseif ($type === 'customer') {
            $customers = Customer::withCount(['transactions' => function ($q) use ($startDate, $endDate) {
                $q->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
            }])
            ->withSum(['transactions' => function ($q) use ($startDate, $endDate) {
                $q->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])->where('payment_status', 'PAID');
            }], 'grand_total')
            ->orderByDesc('transactions_sum_grand_total')
            ->get();

            $data = [
                'customers' => $customers,
                'total_customers' => $customers->count(),
            ];
        } elseif ($type === 'membership') {
            $memberships = CustomerMembership::with(['customer', 'plan', 'vehicle', 'usages'])
                ->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])
                ->latest('id')
                ->get();

            $data = [
                'memberships' => $memberships,
                'total_sold' => $memberships->count(),
                'active_count' => $memberships->where('status', 'ACTIVE')->count(),
            ];
        } elseif ($type === 'operational') {
            $washProcesses = WashProcess::with(['queue.vehicle.category', 'washer', 'booking.package', 'booking.service'])
                ->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])
                ->where('status', 'COMPLETED')
                ->get();

            $data = [
                'wash_processes' => $washProcesses,
                'total_completed' => $washProcesses->count(),
            ];
        }

        return $data;
    }
}
