<?php

namespace App\Services;

use App\Models\Order;

class PaymentService
{
    public function pay(Order $order)
    {
        $payment = $this->simulate($order);

        if ($payment['success']) {

            $order->update([

                'payment_status' =>

                    Order::PAYMENT_STATUS_PAID,

                'status' =>

                    Order::STATUS_APPROVED,
            ]);
        }

        return $payment;
    }

    private function simulate(Order $order)
    {
        return [

            'success' => true,

            'transaction_id' => uniqid(),
        ];
    }
}