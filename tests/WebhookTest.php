<?php

use CafaliCom\LaravelOpenpay\Enums\WebhookEvent;
use CafaliCom\LaravelOpenpay\Events\ChargeCompleted;
use CafaliCom\LaravelOpenpay\Events\ChargeFailed;
use CafaliCom\LaravelOpenpay\Events\ChargeRefunded;
use CafaliCom\LaravelOpenpay\Events\PayoutCompleted;
use CafaliCom\LaravelOpenpay\Events\PayoutFailed;
use CafaliCom\LaravelOpenpay\Events\SpeiReceived;
use CafaliCom\LaravelOpenpay\Events\WebhookReceived;
use Illuminate\Support\Facades\Event;

beforeEach(function () {
    Event::fake();
});

it('dispatches events for charge.completed webhook', function () {
    $payload = [
        'type' => 'charge.completed',
        'transaction' => [
            'id' => 'trx_test_123',
            'amount' => 150.00,
            'status' => 'completed',
            'method' => 'card',
        ],
    ];

    $response = $this->postJson('/openpay/webhooks', $payload);

    $response->assertOk()
        ->assertJson(['status' => 'ok']);

    Event::assertDispatched(WebhookReceived::class, function ($event) {
        return $event->event === WebhookEvent::ChargeCompleted
            && $event->transactionId === 'trx_test_123';
    });

    Event::assertDispatched(ChargeCompleted::class, function ($event) {
        // Cast to float because JSON round-trip on whole numbers (150.00)
        // strips the fractional part, decoding back as int.
        return $event->charge['id'] === 'trx_test_123'
            && (float) $event->charge['amount'] === 150.0;
    });
});

it('dispatches events for charge.failed webhook', function () {
    $payload = [
        'type' => 'charge.failed',
        'transaction' => [
            'id' => 'trx_fail_123',
            'amount' => 50.00,
            'status' => 'failed',
        ],
    ];

    $this->postJson('/openpay/webhooks', $payload)->assertOk();

    Event::assertDispatched(ChargeFailed::class);
});

it('dispatches events for charge.refunded webhook', function () {
    $payload = [
        'type' => 'charge.refunded',
        'transaction' => [
            'id' => 'trx_refund_123',
            'amount' => 75.00,
        ],
    ];

    $this->postJson('/openpay/webhooks', $payload)->assertOk();

    Event::assertDispatched(ChargeRefunded::class);
});

it('dispatches events for payout.completed webhook', function () {
    $payload = [
        'type' => 'payout.completed',
        'transaction' => [
            'id' => 'payout_123',
            'amount' => 1000.00,
        ],
    ];

    $this->postJson('/openpay/webhooks', $payload)->assertOk();

    Event::assertDispatched(PayoutCompleted::class);
});

it('dispatches events for payout.failed webhook', function () {
    $payload = [
        'type' => 'payout.failed',
        'transaction' => [
            'id' => 'payout_fail_123',
            'amount' => 500.00,
        ],
    ];

    $this->postJson('/openpay/webhooks', $payload)->assertOk();

    Event::assertDispatched(PayoutFailed::class);
});

it('dispatches events for spei.received webhook', function () {
    $payload = [
        'type' => 'spei.received',
        'transaction' => [
            'id' => 'spei_123',
            'amount' => 2000.00,
        ],
    ];

    $this->postJson('/openpay/webhooks', $payload)->assertOk();

    Event::assertDispatched(SpeiReceived::class, function ($event) {
        // Cast to float because JSON round-trip on whole numbers strips
        // the fractional part, decoding back as int.
        return (float) $event->transaction['amount'] === 2000.0;
    });
});

it('handles webhook without event type gracefully', function () {
    $response = $this->postJson('/openpay/webhooks', ['data' => 'test']);

    $response->assertOk()
        ->assertJson(['status' => 'ignored']);

    Event::assertNotDispatched(WebhookReceived::class);
});

it('handles unknown event types gracefully', function () {
    $payload = [
        'type' => 'unknown.event.type',
        'transaction' => ['id' => 'test_123'],
    ];

    $response = $this->postJson('/openpay/webhooks', $payload);

    $response->assertOk()
        ->assertJson(['status' => 'unknown_event']);

    Event::assertNotDispatched(WebhookReceived::class);
});

it('accepts webhook with valid Basic Auth credentials', function () {
    config(['openpay.webhook_user' => 'kozmetik']);
    config(['openpay.webhook_password' => 'secret123']);

    $response = $this->withBasicAuth('kozmetik', 'secret123')
        ->postJson('/openpay/webhooks', [
            'type' => 'charge.completed',
            'transaction' => ['id' => '123'],
        ]);

    $response->assertOk();
});

it('rejects webhook with invalid Basic Auth credentials', function () {
    config(['openpay.webhook_user' => 'kozmetik']);
    config(['openpay.webhook_password' => 'secret123']);

    $response = $this->withBasicAuth('wrong', 'wrong')
        ->postJson('/openpay/webhooks', [
            'type' => 'charge.completed',
            'transaction' => ['id' => '123'],
        ]);

    $response->assertForbidden();
});

it('rejects webhook without credentials when auth is configured', function () {
    config(['openpay.webhook_user' => 'kozmetik']);
    config(['openpay.webhook_password' => 'secret123']);

    $response = $this->postJson('/openpay/webhooks', [
        'type' => 'charge.completed',
        'transaction' => ['id' => '123'],
    ]);

    $response->assertForbidden();
});
