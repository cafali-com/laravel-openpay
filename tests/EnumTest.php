<?php

use CafaliCom\LaravelOpenpay\Enums\ChargeMethod;
use CafaliCom\LaravelOpenpay\Enums\TransactionStatus;
use CafaliCom\LaravelOpenpay\Enums\WebhookEvent;

it('has correct charge method values', function () {
    expect(ChargeMethod::Card->value)->toBe('card')
        ->and(ChargeMethod::Store->value)->toBe('store')
        ->and(ChargeMethod::BankAccount->value)->toBe('bank_account');
});

it('has correct transaction status values', function () {
    expect(TransactionStatus::Completed->value)->toBe('completed')
        ->and(TransactionStatus::Failed->value)->toBe('failed')
        ->and(TransactionStatus::Refunded->value)->toBe('refunded')
        ->and(TransactionStatus::InProgress->value)->toBe('in_progress');
});

it('can resolve webhook events from strings', function () {
    expect(WebhookEvent::from('charge.completed'))->toBe(WebhookEvent::ChargeCompleted)
        ->and(WebhookEvent::from('charge.failed'))->toBe(WebhookEvent::ChargeFailed)
        ->and(WebhookEvent::from('payout.completed'))->toBe(WebhookEvent::PayoutCompleted)
        ->and(WebhookEvent::from('spei.received'))->toBe(WebhookEvent::SpeiReceived);
});

it('returns null for unknown webhook events', function () {
    expect(WebhookEvent::tryFrom('nonexistent.event'))->toBeNull();
});
