<?php

namespace CafaliCom\LaravelOpenpay\Services;

use CafaliCom\LaravelOpenpay\Enums\ChargeMethod;
use CafaliCom\LaravelOpenpay\Openpay;
use Openpay\Resources\OpenpayCharge;

class ChargeService
{
    public function __construct(
        protected Openpay $openpay,
    ) {}

    /**
     * Create a card charge (merchant-level).
     *
     * @param  array{source_id: string, amount: float, description: string, device_session_id: string, currency?: string, customer?: array, metadata?: array, use3d?: bool, redirect_url?: string}  $data
     */
    public function createCardCharge(array $data): OpenpayCharge
    {
        $data['method'] = ChargeMethod::Card->value;
        $data['currency'] ??= $this->openpay->getCurrency();

        return $this->openpay->getClient()->charges->create($data);
    }

    /**
     * Create a card charge for a specific customer.
     */
    public function createCustomerCardCharge(string $customerId, array $data): OpenpayCharge
    {
        $customer = $this->openpay->getClient()->customers->get($customerId);

        $data['method'] = ChargeMethod::Card->value;
        $data['currency'] ??= $this->openpay->getCurrency();

        return $customer->charges->create($data);
    }

    /**
     * Create a Paynet (store/cash) charge.
     * Returns a charge with payment_method->reference for the barcode.
     *
     * @param  array{amount: float, description: string, due_date?: string, currency?: string, customer?: array}  $data
     */
    public function createStoreCharge(array $data): OpenpayCharge
    {
        $data['method'] = ChargeMethod::Store->value;
        $data['currency'] ??= $this->openpay->getCurrency();

        return $this->openpay->getClient()->charges->create($data);
    }

    /**
     * Create a Paynet charge for a specific customer.
     */
    public function createCustomerStoreCharge(string $customerId, array $data): OpenpayCharge
    {
        $customer = $this->openpay->getClient()->customers->get($customerId);

        $data['method'] = ChargeMethod::Store->value;
        $data['currency'] ??= $this->openpay->getCurrency();

        return $customer->charges->create($data);
    }

    /**
     * Create a SPEI (bank transfer) charge.
     * Returns a charge with payment_method->clabe for the CLABE number.
     *
     * @param  array{amount: float, description: string, due_date?: string, currency?: string, customer?: array}  $data
     */
    public function createBankCharge(array $data): OpenpayCharge
    {
        $data['method'] = ChargeMethod::BankAccount->value;
        $data['currency'] ??= $this->openpay->getCurrency();

        return $this->openpay->getClient()->charges->create($data);
    }

    /**
     * Create a SPEI charge for a specific customer.
     */
    public function createCustomerBankCharge(string $customerId, array $data): OpenpayCharge
    {
        $customer = $this->openpay->getClient()->customers->get($customerId);

        $data['method'] = ChargeMethod::BankAccount->value;
        $data['currency'] ??= $this->openpay->getCurrency();

        return $customer->charges->create($data);
    }

    /**
     * Retrieve a charge by ID (merchant-level).
     */
    public function find(string $chargeId): OpenpayCharge
    {
        return $this->openpay->getClient()->charges->get($chargeId);
    }

    /**
     * Retrieve a customer-level charge.
     */
    public function findCustomerCharge(string $customerId, string $chargeId): OpenpayCharge
    {
        $customer = $this->openpay->getClient()->customers->get($customerId);

        return $customer->charges->get($chargeId);
    }

    /**
     * List charges with optional filters.
     *
     * @param  array{creation?: array, offset?: int, limit?: int, amount?: float, status?: string}  $filters
     * @return OpenpayCharge[]
     */
    public function list(array $filters = []): array
    {
        return $this->openpay->getClient()->charges->getList($filters);
    }

    /**
     * Refund a charge.
     *
     * @param  array{description?: string, amount?: float}  $data
     */
    public function refund(string $chargeId, array $data = []): OpenpayCharge
    {
        $charge = $this->find($chargeId);

        return $charge->refund($data);
    }

    /**
     * Refund a customer-level charge.
     */
    public function refundCustomerCharge(string $customerId, string $chargeId, array $data = []): OpenpayCharge
    {
        $charge = $this->findCustomerCharge($customerId, $chargeId);

        return $charge->refund($data);
    }

    /**
     * Capture a pre-authorized charge.
     *
     * @param  array{amount?: float}  $data
     */
    public function capture(string $chargeId, array $data = []): OpenpayCharge
    {
        $charge = $this->find($chargeId);

        return $charge->capture($data);
    }
}
