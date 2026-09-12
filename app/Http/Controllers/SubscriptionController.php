<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPayment;
use App\Services\Membership\MembershipService;
use App\Services\Subscription\SubscriptionPaymentService;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index(Request $request, MembershipService $membership, SubscriptionPaymentService $payments)
    {
        $user = $request->user();
        $membership->syncStatus($user);
        $payments->expirePendingForUser($user);

        $latestPayment = SubscriptionPayment::query()
            ->where('user_id', $user->id)
            ->latest()
            ->first();

        return view('subscription', [
            'user' => $user->fresh(),
            'membership' => $membership,
            'latestPayment' => $latestPayment,
            'subscriptionConfigured' => (bool) config('famgateway.subscription.upi_id'),
        ]);
    }

    public function create(Request $request, SubscriptionPaymentService $payments)
    {
        $payment = $payments->create($request->user());

        return redirect()->route('subscription')->with('subscription_payment', $payment->id);
    }

    public function verify(Request $request, SubscriptionPaymentService $payments)
    {
        $payment = SubscriptionPayment::query()
            ->whereKey($request->integer('payment_id'))
            ->firstOrFail();

        abort_unless($payment->user_id === $request->user()->id, 403);

        $result = $payments->verifyPending($payment);

        if ($result['status'] === 'verified') {
            return redirect()->route('subscription')->with('success', '₹299 payment verified. Premium access is now active.');
        }

        if ($result['status'] === 'pending') {
            return redirect()->route('subscription')->with('error', $result['message']);
        }

        if ($result['status'] === 'expired') {
            return redirect()->route('subscription')->with('error', 'This subscription payment session has expired. Start a new payment.');
        }

        return redirect()->route('subscription')->with('error', $result['message'] ?? 'Unable to verify the payment right now.');
    }
}
