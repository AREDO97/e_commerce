<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PesapalController extends Controller
{
    private function getToken()
    {
        $response = Http::post(
            env('PESAPAL_BASE_URL').'/api/Auth/RequestToken',
            [
                'consumer_key' => env('PESAPAL_CONSUMER_KEY'),
                'consumer_secret' => env('PESAPAL_CONSUMER_SECRET'),
            ]
        );

        return $response->json('token');
    }

    public function pay(Order $order)
    {
        $user = $order->user;

        $response = Http::withToken($this->getToken())
            ->post(
                env('PESAPAL_BASE_URL').'/api/Transactions/SubmitOrderRequest',
                [

                    "id" => "ORDER-".$order->id,

                    "currency" => "UGX",

                    "amount" => $order->total_price,

                    "description" => "Order Payment",

                    "callback_url" => "https://uncured-chatting-flame.ngrok-free.dev/pesapal/callback",

                    "notification_id" => env('PESAPAL_IPN_ID'),

                    "billing_address" => [

                        "email_address" => $user->email,

                        "phone_number" => $order->contact,

                        "country_code" => "UG",

                        "first_name" => $user->name,

                        "last_name" => "",

                    ]
                ]
            );

        if (!$response->successful()) {
            return back()->with('error', 'Failed to start payment.');
        }

        $data = $response->json();

        $order->update([
            'tracking_id' => $data['order_tracking_id'],
        ]);

        return redirect()->away($data['redirect_url']);
    }

    public function ipn(Request $request)
    {
        Log::info('IPN RECEIVED', $request->query());

        $trackingId = $request->query('OrderTrackingId');

        if (!$trackingId) {
            return response()->json(['message' => 'No Tracking ID'], 400);
        }

        $response = Http::withToken($this->getToken())
            ->get(
                env('PESAPAL_BASE_URL').'/api/Transactions/GetTransactionStatus',
                [
                    'orderTrackingId' => $trackingId,
                ]
            );

        $transaction = $response->json();

        Log::info('TRANSACTION STATUS', $transaction);

        $merchantReference = $transaction['merchant_reference'];

        $orderId = str_replace('ORDER-', '', $merchantReference);

        $order = Order::find($orderId);

        if (!$order) {
            return response()->json(['message' => 'Order not found'],404);
        }

        Payment::updateOrCreate(

            [
                'provider_reference' => $trackingId,
            ],

            [
                'order_id' => $order->id,

                'amount' => $transaction['amount'] ?? $order->total_price,

                'status' => $transaction['payment_status_description'] ?? 'Pending',

                'reference' => $merchantReference,

                'phone' => $order->contact,

                'payment_method' => $transaction['payment_method'] ?? 'Unknown',

            ]

        );

        if (($transaction['payment_status_description'] ?? '') == 'Completed') {

            $order->update([
                'status' => 'paid'
            ]);

        }

        return response()->json([
            'message' => 'OK'
        ]);
    }

    public function callback()
    {
        return view('payment.processing');
    }
}