<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\ApiUser;
use App\Models\Order;
use App\Models\PaymentLink;
use App\Models\PaymentLinkEvent;
use App\Services\PaymentLinkAnalyticsService;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'active_apis' => ApiUser::where('status', 'active')->count(),
            'total_transactions' => Order::count(),
            'total_revenue' => Order::where('status', 'success')->sum('amount') / 100
        ];
        
        $recentOrders = Order::with('user')->orderBy('created_at', 'desc')->take(10)->get();
        
        return view('admin.dashboard', compact('stats', 'recentOrders'));
    }

    public function users(Request $request)
    {
        $search = $request->get('search');
        $roleFilter = $request->get('role');
        $statusFilter = $request->get('status');
        
        $users = User::with('apiUser')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($roleFilter, function ($query) use ($roleFilter) {
                if ($roleFilter === 'admin') {
                    $query->where('is_admin', true);
                } elseif ($roleFilter === 'user') {
                    $query->where('is_admin', false);
                }
            })
            ->when($statusFilter, function ($query) use ($statusFilter) {
                if ($statusFilter === 'active') {
                    $query->whereHas('apiUser', function($q) {
                        $q->where('status', 'active');
                    });
                } elseif ($statusFilter === 'suspended') {
                    $query->whereHas('apiUser', function($q) {
                        $q->where('status', 'suspended');
                    });
                } elseif ($statusFilter === 'unconfigured') {
                    $query->whereDoesntHave('apiUser');
                }
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        return view('admin.users', compact('users', 'search', 'roleFilter', 'statusFilter'));
    }

    public function toggleUserApi(Request $request, $userId)
    {
        $apiUser = ApiUser::where('user_id', $userId)->first();
        if ($apiUser) {
            $apiUser->status = $apiUser->status === 'active' ? 'suspended' : 'active';
            $apiUser->save();
            return back()->with('success', 'API status updated successfully.');
        }
        return back()->with('error', 'User does not have an API key configured.');
    }

    public function removeUserApi(Request $request, $userId)
    {
        $apiUser = ApiUser::where('user_id', $userId)->first();
        if ($apiUser) {
            $apiUser->delete();
            return back()->with('success', 'User API configuration removed successfully.');
        }
        return back()->with('error', 'User does not have an API key configured.');
    }

    public function toggleRole(Request $request, $userId)
    {
        $user = User::findOrFail($userId);
        
        // Prevent an admin from demoting themselves
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot change your own role.');
        }
        
        $user->is_admin = !$user->is_admin;
        $user->save();
        
        $role = $user->is_admin ? 'Admin' : 'User';
        return back()->with('success', "User role updated to {$role} successfully.");
    }

    public function transactions(Request $request)
    {
        $search = $request->get('search');
        
        $transactions = Order::with('user')
            ->when($search, function ($query) use ($search) {
                $query->where('order_id', 'like', "%{$search}%")
                      ->orWhere('utr', 'like', "%{$search}%")
                      ->orWhereHas('user', function($q) use ($search) {
                          $q->where('email', 'like', "%{$search}%");
                      });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(30);
            
        return view('admin.transactions', compact('transactions', 'search'));
    }

    public function redirectAnalytics(Request $request)
    {
        $days = max(1, min((int) $request->integer('days', 30), 365));
        $since = now()->subDays($days);

        $base = PaymentLinkEvent::where('created_at', '>=', $since);
        $views = (clone $base)->where('event_type', PaymentLinkAnalyticsService::VIEW)->count();
        $checkouts = (clone $base)->where('event_type', PaymentLinkAnalyticsService::CHECKOUT_STARTED)->count();
        $successes = (clone $base)->where('event_type', PaymentLinkAnalyticsService::PAYMENT_SUCCESS)->count();
        $redirects = (clone $base)->where('event_type', PaymentLinkAnalyticsService::REDIRECT)->count();

        $topLinks = PaymentLink::query()
            ->with('user')
            ->withCount([
                'events as views_count' => fn ($q) => $q->where('event_type', PaymentLinkAnalyticsService::VIEW)->where('created_at', '>=', $since),
                'events as checkout_count' => fn ($q) => $q->where('event_type', PaymentLinkAnalyticsService::CHECKOUT_STARTED)->where('created_at', '>=', $since),
                'events as success_count' => fn ($q) => $q->where('event_type', PaymentLinkAnalyticsService::PAYMENT_SUCCESS)->where('created_at', '>=', $since),
                'events as redirect_count' => fn ($q) => $q->where('event_type', PaymentLinkAnalyticsService::REDIRECT)->where('created_at', '>=', $since),
            ])
            ->orderByDesc('views_count')
            ->limit(25)
            ->get();

        $recentRedirects = PaymentLinkEvent::with(['paymentLink', 'user', 'order'])
            ->where('event_type', PaymentLinkAnalyticsService::REDIRECT)
            ->where('created_at', '>=', $since)
            ->latest()
            ->limit(50)
            ->get();

        $conversionRate = $views > 0 ? round(($successes / $views) * 100, 2) : 0;

        return view('admin.redirect-analytics', compact(
            'days', 'views', 'checkouts', 'successes', 'redirects',
            'conversionRate', 'topLinks', 'recentRedirects'
        ));
    }

    public function health()
    {
        $failedJobs = 0;
        $jobs = 0;
        
        if (\Schema::hasTable('failed_jobs')) {
            $failedJobs = \DB::table('failed_jobs')->count();
        }
        if (\Schema::hasTable('jobs')) {
            $jobs = \DB::table('jobs')->count();
        }
        
        return view('admin.health', compact('failedJobs', 'jobs'));
    }
}
