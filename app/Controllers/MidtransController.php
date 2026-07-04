<?php

namespace App\Controllers;

use App\Models\OrderModel;
use CodeIgniter\API\ResponseTrait;

class MidtransController extends BaseController
{
    use ResponseTrait;

    public function callback()
    {
        // Load Midtrans Configuration
        $midtransConfig = new \Config\Midtrans();
        \Midtrans\Config::$serverKey = $midtransConfig->serverKey;
        \Midtrans\Config::$isProduction = $midtransConfig->isProduction;
        \Midtrans\Config::$isSanitized = $midtransConfig->isSanitized;
        \Midtrans\Config::$is3ds = $midtransConfig->is3ds;

        try {
            // Midtrans SDK Notification parser automatically processes PHP input stream
            $notif = new \Midtrans\Notification();
        } catch (\Exception $e) {
            log_message('error', 'Midtrans callback parser error: ' . $e->getMessage());
            return $this->fail('Invalid Midtrans notification data', 400);
        }

        $transaction = $notif->transaction_status;
        $type = $notif->payment_type;
        $orderCode = $notif->order_id;
        $fraud = $notif->fraud_status;
        $statusCode = $notif->status_code;
        $grossAmount = $notif->gross_amount;
        $signatureKey = $notif->signature_key;

        // Security Validation: Verify Signature Key
        // Signature = SHA512(order_id + status_code + gross_amount + server_key)
        // Ensure grossAmount is treated appropriately as string or float depending on Midtrans payload format.
        // Usually, casting gross_amount to float or formatting it as string with decimal representation is required.
        // Midtrans gross_amount may contain decimals (e.g. "15020000.00").
        // Let's format signature key verification to match Midtrans specification.
        $serverKey = $midtransConfig->serverKey;
        $rawSignature = $orderCode . $statusCode . $grossAmount . $serverKey;
        $hashedSignature = hash("sha512", $rawSignature);

        if ($hashedSignature !== $signatureKey) {
            log_message('error', 'Midtrans callback signature key mismatch. Hashed: ' . $hashedSignature . ' vs Received: ' . $signatureKey);
            return $this->failForbidden('Invalid signature key');
        }

        // Find the order in the database
        $orderModel = new OrderModel();
        $order = $orderModel->where('order_code', $orderCode)->first();

        if (!$order) {
            log_message('error', 'Midtrans callback order code ' . $orderCode . ' not found in database.');
            return $this->failNotFound('Order not found');
        }

        // Determine new statuses based on Midtrans transaction status
        $newStatus = 'pending';
        $newPaymentStatus = 'pending';

        if ($transaction == 'capture') {
            if ($type == 'credit_card') {
                if ($fraud == 'challenge') {
                    $newStatus = 'pending';
                    $newPaymentStatus = 'pending';
                } else {
                    $newStatus = 'paid';
                    $newPaymentStatus = 'paid';
                }
            }
        } elseif ($transaction == 'settlement') {
            $newStatus = 'paid';
            $newPaymentStatus = 'paid';
        } elseif ($transaction == 'pending') {
            $newStatus = 'pending';
            $newPaymentStatus = 'pending';
        } elseif ($transaction == 'deny') {
            $newStatus = 'failed';
            $newPaymentStatus = 'failed';
        } elseif ($transaction == 'expire') {
            $newStatus = 'expired';
            $newPaymentStatus = 'expired';
        } elseif ($transaction == 'cancel') {
            $newStatus = 'failed';
            $newPaymentStatus = 'failed';
        }

        // Update both columns in the order record
        $orderModel->update($order['id'], [
            'status'         => $newStatus,
            'payment_status' => $newPaymentStatus
        ]);

        log_message('info', 'Midtrans callback successfully processed for Order ID ' . $order['id'] . '. Status: ' . $newStatus . ', Payment Status: ' . $newPaymentStatus);

        return $this->respond(['status' => 'success', 'message' => 'Callback processed successfully']);
    }
}
