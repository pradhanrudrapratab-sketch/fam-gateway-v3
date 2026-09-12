<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ApiUser;
use App\Models\Order;
use App\Services\Membership\MembershipService;

class DashboardController extends Controller
{
    public function index(Request $request, MembershipService $membership)
    {
        $user = $request->user();
        
        if ($user->is_admin) {
            return app(\App\Http\Controllers\AdminController::class)->dashboard();
        }

        $membership->syncStatus($user);
        $membershipStatus = $membership->status($user);
        $membershipDaysRemaining = $membership->daysRemaining($user);

        $apiUser = ApiUser::where('user_id', $user->id)->first();
        
        $stats = [
            'total_requests' => Order::where('user_id', $user->id)->count(),
            'successful' => Order::where('user_id', $user->id)->where('status', 'success')->count(),
            'failed' => Order::where('user_id', $user->id)->whereIn('status', ['failed', 'pending'])->count(),
            'revenue' => Order::where('user_id', $user->id)->where('status', 'success')->sum('amount') / 100 // assuming paise
        ];

        // Fetch recent transactions (limit 10)
        $recentTransactions = Order::where('user_id', $user->id)
                                ->orderBy('created_at', 'desc')
                                ->take(10)
                                ->get();

        // Compute chart data for 7, 15, and 30 days
        $chartData = [];
        $intervals = [7, 15, 30];
        
        foreach ($intervals as $days) {
            $labels = [];
            $revenue = [];
            $requests = [];
            
            for ($i = $days - 1; $i >= 0; $i--) {
                $date = \Carbon\Carbon::now()->subDays($i)->format('Y-m-d');
                $labels[] = \Carbon\Carbon::now()->subDays($i)->format('M d');
                
                $dayRequests = Order::where('user_id', $user->id)
                                    ->whereDate('created_at', $date)
                                    ->count();
                                    
                $dayRevenue = Order::where('user_id', $user->id)
                                    ->where('status', 'success')
                                    ->whereDate('created_at', $date)
                                    ->sum('amount') / 100;
                                    
                $requests[] = $dayRequests;
                $revenue[] = $dayRevenue;
            }
            
            $chartData["{$days}D"] = [
                'labels' => $labels,
                'revenue' => $revenue,
                'requests' => $requests
            ];
        }

        return view('dashboard', compact('apiUser', 'stats', 'recentTransactions', 'chartData', 'membershipStatus', 'membershipDaysRemaining', 'membership'));
    }
}
