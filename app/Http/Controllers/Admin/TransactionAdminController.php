<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionAdminController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('payment_status');
        $method = $request->input('payment_method');
        $date = $request->input('date');
        $search = $request->input('search');

        $query = Transaction::with(['customer', 'vehicle.category', 'cashier', 'payments', 'items']);

        if ($status) {
            $query->where('payment_status', $status);
        }

        if ($method) {
            $query->where('payment_method', $method);
        }

        if ($date) {
            $query->whereDate('created_at', $date);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'LIKE', '%' . $search . '%')
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'LIKE', '%' . $search . '%')
                         ->orWhere('phone', 'LIKE', '%' . $search . '%');
                  })
                  ->orWhereHas('vehicle', function ($vq) use ($search) {
                      $vq->where('plate_number', 'LIKE', '%' . $search . '%');
                  });
            });
        }

        $transactions = $query->latest('id')->paginate(15)->withQueryString();

        $totalRevenue = Transaction::where('payment_status', 'PAID')->sum('grand_total');
        $todayRevenue = Transaction::whereDate('created_at', now()->toDateString())->where('payment_status', 'PAID')->sum('grand_total');

        return view('admin.transactions.index', compact(
            'transactions',
            'status',
            'method',
            'date',
            'search',
            'totalRevenue',
            'todayRevenue'
        ));
    }

    public function show($id)
    {
        $transaction = Transaction::with([
            'customer',
            'vehicle.category',
            'cashier',
            'items',
            'payments',
            'membership.plan',
            'loyaltyReward',
            'booking',
        ])->findOrFail($id);

        return view('admin.transactions.show', compact('transaction'));
    }
}
