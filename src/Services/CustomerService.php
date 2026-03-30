<?php

namespace CafaliCom\LaravelOpenpay\Services;

use CafaliCom\LaravelOpenpay\Openpay;
use Openpay\Resources\OpenpayCustomer;

class CustomerService
{
    public function __construct(
        protected Openpay $openpay,
    ) {}

    /**
     * Create a new customer in OpenPay.
     *
     * @param  array{name: string, last_name?: string, email: string, phone_number?: string, address?: array}  $data
     */
    public function create(array $data): OpenpayCustomer
    {
        return $this->openpay->getClient()->customers->add($data);
    }

    /**
     * Retrieve a customer by ID.
     */
    public function find(string $customerId): OpenpayCustomer
    {
        return $this->openpay->getClient()->customers->get($customerId);
    }

    /**
     * List customers with optional filters.
     *
     * @param  array{creation?: array, offset?: int, limit?: int}  $filters
     * @return OpenpayCustomer[]
     */
    public function list(array $filters = []): array
    {
        return $this->openpay->getClient()->customers->getList($filters);
    }

    /**
     * Update a customer's information.
     *
     * @param  array{name?: string, last_name?: string, email?: string, phone_number?: string, address?: array}  $data
     */
    public function update(string $customerId, array $data): OpenpayCustomer
    {
        $customer = $this->find($customerId);

        foreach ($data as $key => $value) {
            $customer->$key = $value;
        }

        $customer->save();

        return $customer;
    }

    /**
     * Delete a customer.
     */
    public function delete(string $customerId): void
    {
        $customer = $this->find($customerId);
        $customer->delete();
    }
}
