<?php

namespace App\Http\Controllers;

use App\Models\Flat;
use App\Models\LeaseApplication;
use App\Models\Payment;
use App\Models\PaymentType;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Stripe\Charge;
use Stripe\Stripe;

class PaymentController extends Controller
{

    public function showPaymentForm()
    {

        $tenantId = auth()->user()->id;

        $leaseApplication = LeaseApplication::where('tenant_id', $tenantId)
            ->where('status', 2)
            ->first();

        if (!$leaseApplication) {
            return back()->with('error', 'No lease application found for the authenticated user.');
        }
        $paymentTypes = PaymentType::all();

        return view('payment.payment', [
            'leaseApplicationId' => $leaseApplication->lease_application_id,
            'flatId' => $leaseApplication->flat_id,
            'tenantId' => $leaseApplication->tenant_id,
            'paymentTypes' => $paymentTypes,
        ]);
    }

    public function processPayment(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_type_id' => 'required|exists:payment_types,payment_type_id',
            'stripeToken' => 'required',
        ]);

        $amountInCents = $request->amount * 100;

        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $charge = Charge::create([
                'amount' => $amountInCents,
                'currency' => 'usd',
                'source' => $request->stripeToken,
                'description' => 'Payment in LKR',
            ]);

            $paymentMonth = Carbon::now()->format('F');
            $paymentYear = Carbon::now()->year;

            Payment::create([
                'transaction_id' => $charge->id,
                'amount' => $request->amount,
                'lease_application_id' => $request->lease_application_id,
                'tenant_id' => $request->tenant_id,
                'flat_id' => $request->flat_id,
                'payment_type_id' => $request->payment_type_id,
                'currency' => 'lkr',
                'status' => $charge->status,
                'payment_month' => $paymentMonth,
                'payment_year' => $paymentYear,
            ]);

            return redirect()->route('lease_payment.index')->with('success_msg', 'Payment successfully processed!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    public function checkPaymentsForOngoingMonth()
    {
        $month = Carbon::now()->format('F');
        $year = Carbon::now()->year;

        $flats = Flat::where('status', 2)->get();

        $paymentStatus = [];

        foreach ($flats as $flat) {
            $leaseApplication = LeaseApplication::where('flat_id', $flat->flat_id)
                ->where('status', 2)
                ->first();

            if (!$leaseApplication) {
                continue;
            }

            $paymentExists = Payment::where('flat_id', $flat->flat_id)
                ->where('payment_type_id', 2)
                ->where('payment_month', $month)
                ->where('payment_year', $year)
                ->exists();

            $tenantName = User::where('id', $leaseApplication->tenant_id)->value('name') ?? 'No Tenant';

            $paymentStatus[] = [
                'flat_name' => $flat->flat_id,
                'tenant_name' => $tenantName,
                'payment_made' => $paymentExists,
            ];
        }

        return view('payment.status', compact('paymentStatus'));
    }
}
