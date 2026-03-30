<?php

use CafaliCom\LaravelOpenpay\Openpay;
use CafaliCom\LaravelOpenpay\Services\CardService;
use CafaliCom\LaravelOpenpay\Services\ChargeService;
use CafaliCom\LaravelOpenpay\Services\CustomerService;
use CafaliCom\LaravelOpenpay\Services\PayoutService;
use CafaliCom\LaravelOpenpay\Services\PlanService;
use CafaliCom\LaravelOpenpay\Services\SubscriptionService;

it('can resolve openpay from the container', function () {
    $openpay = app(Openpay::class);

    expect($openpay)->toBeInstanceOf(Openpay::class);
});

it('reads config values', function () {
    expect(config('openpay.merchant_id'))->toBe('test-merchant-id')
        ->and(config('openpay.sandbox'))->toBeTrue()
        ->and(config('openpay.country'))->toBe('mx')
        ->and(config('openpay.currency'))->toBe('MXN');
});

it('reports sandbox mode correctly', function () {
    $openpay = app(Openpay::class);

    expect($openpay->isSandbox())->toBeTrue();
});

it('returns the public key', function () {
    $openpay = app(Openpay::class);

    expect($openpay->getPublicKey())->toBe('pk_test_xxx');
});

it('returns the merchant id', function () {
    $openpay = app(Openpay::class);

    expect($openpay->getMerchantId())->toBe('test-merchant-id');
});

it('returns the default currency', function () {
    $openpay = app(Openpay::class);

    expect($openpay->getCurrency())->toBe('MXN');
});

it('resolves charge service', function () {
    expect(app(ChargeService::class))->toBeInstanceOf(ChargeService::class);
});

it('resolves customer service', function () {
    expect(app(CustomerService::class))->toBeInstanceOf(CustomerService::class);
});

it('resolves card service', function () {
    expect(app(CardService::class))->toBeInstanceOf(CardService::class);
});

it('resolves plan service', function () {
    expect(app(PlanService::class))->toBeInstanceOf(PlanService::class);
});

it('resolves subscription service', function () {
    expect(app(SubscriptionService::class))->toBeInstanceOf(SubscriptionService::class);
});

it('resolves payout service', function () {
    expect(app(PayoutService::class))->toBeInstanceOf(PayoutService::class);
});

it('provides service accessors from main class', function () {
    $openpay = app(Openpay::class);

    expect($openpay->charges())->toBeInstanceOf(ChargeService::class)
        ->and($openpay->customers())->toBeInstanceOf(CustomerService::class)
        ->and($openpay->cards())->toBeInstanceOf(CardService::class)
        ->and($openpay->plans())->toBeInstanceOf(PlanService::class)
        ->and($openpay->subscriptions())->toBeInstanceOf(SubscriptionService::class)
        ->and($openpay->payouts())->toBeInstanceOf(PayoutService::class);
});
