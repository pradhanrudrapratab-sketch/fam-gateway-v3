<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::where('user_id', $request->user()->id);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_id', 'like', "%{$search}%")
                  ->orWhere('utr', 'like', "%{$search}%")
                  ->orWhere('sender_name', 'like', "%{$search}%");
            });
        }

        if ($request->has('filter')) {
            $filter = $request->filter;
            if ($filter == 'today') {
                $query->whereDate('created_at', \Carbon\Carbon::today());
            } elseif ($filter == 'yesterday') {
                $query->whereDate('created_at', \Carbon\Carbon::yesterday());
            } elseif ($filter == 'last7') {
                $query->where('created_at', '>=', \Carbon\Carbon::now()->subDays(7));
            } elseif ($filter == 'month') {
                $query->where('created_at', '>=', \Carbon\Carbon::now()->subMonth());
            }
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(50);

        // Calculate stats
        $baseQuery = Order::where('user_id', $request->user()->id);
        $successCount = (clone $baseQuery)->where('status', 'success')->count();
        $failedCount = (clone $baseQuery)->where('status', 'failed')->count();
        $revenue = (clone $baseQuery)->where('status', 'success')->sum('amount');
        
        return view('transactions', compact('transactions', 'successCount', 'failedCount', 'revenue'));
    }
}
