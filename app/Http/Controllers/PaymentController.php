<?php
namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use ItsRafsanJani\Bkash\Facades\Bkash;
use ItsRafsanJani\Bkash\Data\CreatePaymentData;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function initiate()
    {
        return view('payments.bkash');
    }

    public function createPayment(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        Log::warning('bKash payment attempt rejected because payment package configuration is incomplete.', [
            'user_id' => auth()->id(),
        ]);

        return response()->json([
            'error' => 'bKash payment is temporarily unavailable.',
        ], 503);
    }

    public function callback(Request $request)
    {
        Log::warning('bKash callback received while payment integration is disabled.', [
            'payment_id' => $request->query('paymentID'),
            'status' => $request->query('status'),
        ]);

        return redirect()->route('login')->with(
            'error',
            'bKash payment is temporarily unavailable. Please contact support.'
        );
    }
}