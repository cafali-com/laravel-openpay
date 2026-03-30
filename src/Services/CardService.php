<?php

namespace CafaliCom\LaravelOpenpay\Services;

use CafaliCom\LaravelOpenpay\Openpay;
use Openpay\Resources\OpenpayCard;

class CardService
{
    public function __construct(
        protected Openpay $openpay,
    ) {}

    /**
     * Register a card to the merchant account.
     *
     * @param  array{token_id?: string, card_number?: string, holder_name?: string, expiration_year?: string, expiration_month?: string, cvv2?: string, device_session_id?: string, address?: array}  $data
     */
    public function create(array $data): OpenpayCard
    {
        return $this->openpay->getClient()->cards->add($data);
    }

    /**
     * Register a card to a specific customer.
     */
    public function createForCustomer(string $customerId, array $data): OpenpayCard
    {
        $customer = $this->openpay->getClient()->customers->get($customerId);

        return $customer->cards->add($data);
    }

    /**
     * Retrieve a merchant-level card.
     */
    public function find(string $cardId): OpenpayCard
    {
        return $this->openpay->getClient()->cards->get($cardId);
    }

    /**
     * Retrieve a customer's card.
     */
    public function findForCustomer(string $customerId, string $cardId): OpenpayCard
    {
        $customer = $this->openpay->getClient()->customers->get($customerId);

        return $customer->cards->get($cardId);
    }

    /**
     * List merchant-level cards.
     *
     * @param  array{creation?: array, offset?: int, limit?: int}  $filters
     * @return OpenpayCard[]
     */
    public function list(array $filters = []): array
    {
        return $this->openpay->getClient()->cards->getList($filters);
    }

    /**
     * List a customer's cards.
     *
     * @return OpenpayCard[]
     */
    public function listForCustomer(string $customerId, array $filters = []): array
    {
        $customer = $this->openpay->getClient()->customers->get($customerId);

        return $customer->cards->getList($filters);
    }

    /**
     * Delete a merchant-level card.
     */
    public function delete(string $cardId): void
    {
        $card = $this->find($cardId);
        $card->delete();
    }

    /**
     * Delete a customer's card.
     */
    public function deleteForCustomer(string $customerId, string $cardId): void
    {
        $card = $this->findForCustomer($customerId, $cardId);
        $card->delete();
    }
}
