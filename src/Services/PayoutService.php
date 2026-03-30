<?php

namespace CafaliCom\LaravelOpenpay\Services;

use CafaliCom\LaravelOpenpay\Openpay;
use Openpay\Resources\OpenpayPayout;

class PayoutService
{
    public function __construct(
        protected Openpay $openpay,
    ) {}

    /**
     * Create a payout from the merchant account to a bank account.
     *
     * @param  array{amount: float, description: string, method: string, destination_id?: string, bank_account?: array{clabe: string, holder_name: string}}  $data
     */
    public function create(array $data): OpenpayPayout
    {
        $data['currency'] ??= $this->openpay->getCurrency();

        return $this->openpay->getClient()->payouts->create($data);
    }

    /**
     * Create a payout for a specific customer.
     */
    public function createForCustomer(string $customerId, array $data): OpenpayPayout
    {
        $customer = $this->openpay->getClient()->customers->get($customerId);

        $data['currency'] ??= $this->openpay->getCurrency();

        return $customer->payouts->create($data);
    }

    /**
     * Retrieve a payout by ID.
     */
    public function find(string $payoutId): OpenpayPayout
    {
        return $this->openpay->getClient()->payouts->get($payoutId);
    }

    /**
     * Retrieve a customer's payout.
     */
    public function findForCustomer(string $customerId, string $payoutId): OpenpayPayout
    {
        $customer = $this->openpay->getClient()->customers->get($customerId);

        return $customer->payouts->get($payoutId);
    }

    /**
     * List merchant-level payouts.
     *
     * @param  array{creation?: array, offset?: int, limit?: int}  $filters
     * @return OpenpayPayout[]
     */
    public function list(array $filters = []): array
    {
        return $this->openpay->getClient()->payouts->getList($filters);
    }

    /**
     * List a customer's payouts.
     *
     * @return OpenpayPayout[]
     */
    public function listForCustomer(string $customerId, array $filters = []): array
    {
        $customer = $this->openpay->getClient()->customers->get($customerId);

        return $customer->payouts->getList($filters);
    }
}
