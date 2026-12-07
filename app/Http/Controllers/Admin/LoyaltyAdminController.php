<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerLoyalty;
use App\Models\LoyaltyReward;
use Illuminate\Http\Request;

class LoyaltyAdminController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $rewardStatus = $request->input('reward_status');

        $query = CustomerLoyalty::with(['customer', 'rewards' => function ($q) {
            $q->latest('id');
        }]);

        if ($search) {
            $query->whereHas('customer', function ($q) use ($search) {
                $q->where('name', 'LIKE', '%' . $search . '%')
                  ->orWhere('phone', 'LIKE', '%' . $search . '%');
            });
        }

        $loyalties = $query->orderByDesc('total_paid_washes')->paginate(15)->withQueryString();

        $rewardQuery = LoyaltyReward::with('loyalty.customer');
        if ($rewardStatus) {
            $rewardQuery->where('status', $rewardStatus);
        }
        $rewards = $rewardQuery->latest('id')->take(10)->get();

        return view('admin.loyalty.index', compact('loyalties', 'rewards', 'search', 'rewardStatus'));
    }
}
