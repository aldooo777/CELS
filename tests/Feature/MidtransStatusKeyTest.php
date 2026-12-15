<?php

namespace Tests\Feature;

use App\Services\MidtransSnapService;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MidtransStatusKeyTest extends TestCase
{
    public function test_transaction_status_uses_the_dedicated_status_server_key(): void
    {
        config([
            'midtrans.is_production' => false,
            'midtrans.server_key' => 'checkout-server-key',
            'midtrans.status_server_key' => 'read-only-status-key',
        ]);

        Http::fake([
            'https://api.sandbox.midtrans.com/v2/CELS-ORDER-1/status' => Http::response([
                'order_id' => 'CELS-ORDER-1',
                'transaction_status' => 'settlement',
                'gross_amount' => '500000.00',
            ], 200),
        ]);

        $status = app(MidtransSnapService::class)->getTransactionStatus('CELS-ORDER-1');

        $this->assertSame('settlement', $status['transaction_status']);

        Http::assertSent(function (Request $request): bool {
            return $request->url() === 'https://api.sandbox.midtrans.com/v2/CELS-ORDER-1/status'
                && $request->hasHeader('Authorization', 'Basic '.base64_encode('read-only-status-key:'));
        });
    }

    public function test_transaction_status_falls_back_to_server_key_for_older_configuration(): void
    {
        config([
            'midtrans.is_production' => false,
            'midtrans.server_key' => 'legacy-server-key',
            'midtrans.status_server_key' => 'legacy-server-key',
        ]);

        Http::fake([
            'https://api.sandbox.midtrans.com/v2/CELS-ORDER-2/status' => Http::response([
                'order_id' => 'CELS-ORDER-2',
                'transaction_status' => 'pending',
                'gross_amount' => '500000.00',
            ], 200),
        ]);

        $status = app(MidtransSnapService::class)->getTransactionStatus('CELS-ORDER-2');

        $this->assertSame('pending', $status['transaction_status']);

        Http::assertSent(function (Request $request): bool {
            return $request->hasHeader('Authorization', 'Basic '.base64_encode('legacy-server-key:'));
        });
    }
}
