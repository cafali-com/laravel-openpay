<?php

use CafaliCom\LaravelOpenpay\Events\VerificationReceived;
use CafaliCom\LaravelOpenpay\Models\OpenpayWebhookVerification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;

uses(RefreshDatabase::class);

it('dispatches VerificationReceived when OpenPay sends verification ping', function () {
    Event::fake([VerificationReceived::class]);

    $payload = [
        'type' => 'verification',
        'verification_code' => 'pCKCHB3Q',
        'transaction' => ['id' => 'wjjr4rwwiv5xpde3mrnf'],
    ];

    $this->postJson('/openpay/webhooks', $payload)->assertOk();

    Event::assertDispatched(VerificationReceived::class, function ($event) {
        return $event->verificationCode === 'pCKCHB3Q'
            && $event->webhookId === 'wjjr4rwwiv5xpde3mrnf';
    });
});

it('returns 200 to the verification ping even without a code in the payload', function () {
    Event::fake([VerificationReceived::class]);

    // OpenPay sometimes pings with type=verification but no code
    // (e.g., when re-checking an already verified webhook).
    $this->postJson('/openpay/webhooks', ['type' => 'verification'])->assertOk();

    Event::assertNotDispatched(VerificationReceived::class);
});

it('persists the verification code via the default listener', function () {
    $payload = [
        'type' => 'verification',
        'verification_code' => 'abc123XY',
        'transaction' => ['id' => 'wh_test_111'],
    ];

    $this->postJson('/openpay/webhooks', $payload)->assertOk();

    expect(OpenpayWebhookVerification::count())->toBe(1);

    $row = OpenpayWebhookVerification::first();
    expect($row->verification_code)->toBe('abc123XY')
        ->and($row->webhook_id)->toBe('wh_test_111')
        ->and($row->used_at)->toBeNull();
});

it('skips persistence when openpay.persist_verifications is false', function () {
    config(['openpay.persist_verifications' => false]);

    $this->postJson('/openpay/webhooks', [
        'type' => 'verification',
        'verification_code' => 'xyz789AB',
        'transaction' => ['id' => 'wh_test_222'],
    ])->assertOk();

    expect(OpenpayWebhookVerification::count())->toBe(0);
});

it('lists pending verifications via the artisan command', function () {
    OpenpayWebhookVerification::create([
        'verification_code' => 'PENDING01',
        'webhook_id' => 'wh_a',
    ]);

    OpenpayWebhookVerification::create([
        'verification_code' => 'USED02',
        'webhook_id' => 'wh_b',
        'used_at' => now(),
    ]);

    $this->artisan('openpay:webhook:verifications')
        ->expectsOutputToContain('PENDING01')
        ->doesntExpectOutputToContain('USED02')
        ->assertSuccessful();
});

it('lists all verifications including used ones when --all is passed', function () {
    OpenpayWebhookVerification::create([
        'verification_code' => 'PENDING01',
    ]);

    OpenpayWebhookVerification::create([
        'verification_code' => 'USED02',
        'used_at' => now(),
    ]);

    $this->artisan('openpay:webhook:verifications', ['--all' => true])
        ->expectsOutputToContain('PENDING01')
        ->expectsOutputToContain('USED02')
        ->assertSuccessful();
});

it('reports a friendly message when no verifications exist', function () {
    $this->artisan('openpay:webhook:verifications')
        ->expectsOutputToContain('No verification codes found.')
        ->assertSuccessful();
});

it('marks a verification as used via the model helper', function () {
    $row = OpenpayWebhookVerification::create([
        'verification_code' => 'TOUSE',
        'webhook_id' => 'wh_used',
    ]);

    expect($row->used_at)->toBeNull();

    $row->markUsed();

    expect($row->fresh()->used_at)->not->toBeNull();
});
