<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MidtransNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_midtrans_notification_endpoint_is_registered_under_api_routes(): void
    {
        config(['midtrans.signature_key' => 'test-secret']);

        $response = $this->postJson('/api/midtrans/notification', [
            'order_id' => 'CELS-UNKNOWN-ORDER',
            'status_code' => '200',
            'gross_amount' => '500000.00',
            'signature_key' => 'invalid-signature',
        ]);

        // Endpoint tercapai dan menolak signature sebelum mencari order.
        $response->assertForbidden();
    }

    public function test_midtrans_notification_rejects_a_valid_signature_for_unknown_order(): void
    {
        $secret = 'test-secret';
        config(['midtrans.signature_key' => $secret]);

        $orderId = 'CELS-UNKNOWN-ORDER';
        $statusCode = '200';
        $grossAmount = '500000.00';
        $signature = hash('sha512', $orderId.$statusCode.$grossAmount.$secret);

        $this->postJson('/api/midtrans/notification', [
            'order_id' => $orderId,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'signature_key' => $signature,
        ])->assertNotFound();
    }
}
