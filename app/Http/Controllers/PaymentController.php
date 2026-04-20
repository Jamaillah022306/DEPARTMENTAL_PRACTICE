<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PaymentController extends Controller
{
    // Payment history list
    public function index()
    {
        $payments = Payment::with('order.riceItem')->latest()->paginate(10);
        return view('payments.index', compact('payments'));
    }

    // Mark a payment as Paid
    public function markPaid(Payment $payment)
    {
        $payment->update([
            'status'  => 'Paid',
            'paid_at' => Carbon::now(),
        ]);

        return redirect()->route('payments.index')
                         ->with('success', 'Payment marked as Paid!');
    }

    // Mark a payment as Unpaid (reverse)
    public function markUnpaid(Payment $payment)
    {
        $payment->update([
            'status'  => 'Unpaid',
            'paid_at' => null,
        ]);

        return redirect()->route('payments.index')
                         ->with('success', 'Payment marked as Unpaid.');
    }
}
