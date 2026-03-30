<?php

namespace CafaliCom\LaravelOpenpay;

use CafaliCom\LaravelOpenpay\Services\CardService;
use CafaliCom\LaravelOpenpay\Services\ChargeService;
use CafaliCom\LaravelOpenpay\Services\CustomerService;
use CafaliCom\LaravelOpenpay\Services\PayoutService;
use CafaliCom\LaravelOpenpay\Services\PlanService;
use CafaliCom\LaravelOpenpay\Services\SubscriptionService;
use Openpay\Data\OpenpayApi;

class Openpay
{
    protected OpenpayApi $client;

    public function __construct(
        protected string $merchantId,
        protected string $privateKey,
        protected string $publicKey,
        protected string $country = 'mx',
        protected bool $sandbox = true,
        protected string $currency = 'MXN',
    ) {
        $this->client = \Openpay::getInstance(
            $this->merchantId,
            $this->privateKey,
            strtoupper($this->country),
            null,
        );

        \Openpay\Data\Openpay::setProductionMode(! $this->sandbox);
    }

    /**
     * Get the underlying OpenPay SDK API instance.
     */
    public function getClient(): OpenpayApi
    {
        return $this->client;
    }

    /**
     * Get the public key for client-side tokenization.
     */
    public function getPublicKey(): string
    {
        return $this->publicKey;
    }

    /**
     * Get the merchant ID.
     */
    public function getMerchantId(): string
    {
        return $this->merchantId;
    }

    /**
     * Check if sandbox mode is enabled.
     */
    public function isSandbox(): bool
    {
        return $this->sandbox;
    }

    /**
     * Get the default currency.
     */
    public function getCurrency(): string
    {
        return $this->currency;
    }

    /**
     * Get the charge service.
     */
    public function charges(): ChargeService
    {
        return app(ChargeService::class);
    }

    /**
     * Get the customer service.
     */
    public function customers(): CustomerService
    {
        return app(CustomerService::class);
    }

    /**
     * Get the card service.
     */
    public function cards(): CardService
    {
        return app(CardService::class);
    }

    /**
     * Get the plan service.
     */
    public function plans(): PlanService
    {
        return app(PlanService::class);
    }

    /**
     * Get the subscription service.
     */
    public function subscriptions(): SubscriptionService
    {
        return app(SubscriptionService::class);
    }

    /**
     * Get the payout service.
     */
    public function payouts(): PayoutService
    {
        return app(PayoutService::class);
    }
}
