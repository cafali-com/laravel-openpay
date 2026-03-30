<?php

namespace CafaliCom\LaravelOpenpay\Traits;

use CafaliCom\LaravelOpenpay\Openpay;
use CafaliCom\LaravelOpenpay\Services\CardService;
use CafaliCom\LaravelOpenpay\Services\ChargeService;
use CafaliCom\LaravelOpenpay\Services\SubscriptionService;
use Openpay\Resources\OpenpayCard;
use Openpay\Resources\OpenpayCharge;
use Openpay\Resources\OpenpayCustomer;
use Openpay\Resources\OpenpaySubscription;

trait Billable
{
    /**
     * Get the OpenPay customer ID column name.
     */
    public function openpayIdColumn(): string
    {
        return 'openpay_id';
    }

    /**
     * Get the model's OpenPay customer ID.
     */
    public function openpayId(): ?string
    {
        return $this->{$this->openpayIdColumn()};
    }

    /**
     * Determine if the model has an OpenPay customer ID.
     */
    public function hasOpenpayId(): bool
    {
        return ! is_null($this->openpayId());
    }

    /**
     * Create the model as a customer in OpenPay, or return existing.
     *
     * @param  array{phone_number?: string, address?: array}  $extra
     */
    public function createAsOpenpayCustomer(array $extra = []): OpenpayCustomer
    {
        if ($this->hasOpenpayId()) {
            return $this->asOpenpayCustomer();
        }

        $data = array_merge([
            'name' => $this->openpayName(),
            'last_name' => $this->openpayLastName(),
            'email' => $this->openpayEmail(),
        ], $extra);

        $customer = app(Openpay::class)->getClient()->customers->add($data);

        $this->{$this->openpayIdColumn()} = $customer->id;
        $this->save();

        return $customer;
    }

    /**
     * Get the OpenPay customer instance.
     */
    public function asOpenpayCustomer(): OpenpayCustomer
    {
        return app(Openpay::class)->getClient()->customers->get($this->openpayId());
    }

    /**
     * Update the model's OpenPay customer information.
     *
     * @param  array{name?: string, last_name?: string, email?: string, phone_number?: string}  $data
     */
    public function updateOpenpayCustomer(array $data = []): OpenpayCustomer
    {
        $customer = $this->asOpenpayCustomer();

        foreach ($data as $key => $value) {
            $customer->$key = $value;
        }

        $customer->save();

        return $customer;
    }

    // ─── Cards ───────────────────────────────────────────────

    /**
     * Add a card to this customer using a token from Openpay.js.
     *
     * @param  array{token_id: string, device_session_id: string}  $data
     */
    public function addCard(array $data): OpenpayCard
    {
        return app(CardService::class)->createForCustomer($this->openpayId(), $data);
    }

    /**
     * List this customer's cards.
     *
     * @return OpenpayCard[]
     */
    public function cards(array $filters = []): array
    {
        return app(CardService::class)->listForCustomer($this->openpayId(), $filters);
    }

    /**
     * Delete a card from this customer.
     */
    public function deleteCard(string $cardId): void
    {
        app(CardService::class)->deleteForCustomer($this->openpayId(), $cardId);
    }

    // ─── Charges ─────────────────────────────────────────────

    /**
     * Charge this customer's card.
     *
     * @param  array{source_id: string, amount: float, description: string, device_session_id: string}  $data
     */
    public function charge(array $data): OpenpayCharge
    {
        return app(ChargeService::class)->createCustomerCardCharge($this->openpayId(), $data);
    }

    /**
     * Create a Paynet (store/cash) charge for this customer.
     *
     * @param  array{amount: float, description: string, due_date?: string}  $data
     */
    public function chargeAtStore(array $data): OpenpayCharge
    {
        return app(ChargeService::class)->createCustomerStoreCharge($this->openpayId(), $data);
    }

    /**
     * Create a SPEI (bank transfer) charge for this customer.
     *
     * @param  array{amount: float, description: string, due_date?: string}  $data
     */
    public function chargeViaSpei(array $data): OpenpayCharge
    {
        return app(ChargeService::class)->createCustomerBankCharge($this->openpayId(), $data);
    }

    // ─── Subscriptions ───────────────────────────────────────

    /**
     * Subscribe this customer to a plan.
     *
     * @param  array{plan_id: string, card_id?: string, source_id?: string, trial_end_date?: string}  $data
     */
    public function subscribe(array $data): OpenpaySubscription
    {
        return app(SubscriptionService::class)->create($this->openpayId(), $data);
    }

    /**
     * List this customer's subscriptions.
     *
     * @return OpenpaySubscription[]
     */
    public function subscriptions(array $filters = []): array
    {
        return app(SubscriptionService::class)->list($this->openpayId(), $filters);
    }

    /**
     * Cancel a subscription.
     */
    public function cancelSubscription(string $subscriptionId): void
    {
        app(SubscriptionService::class)->cancel($this->openpayId(), $subscriptionId);
    }

    // ─── Name/Email Resolution ───────────────────────────────

    /**
     * Get the first name for OpenPay. Override in your model if needed.
     */
    public function openpayName(): string
    {
        return $this->name ?? $this->first_name ?? '';
    }

    /**
     * Get the last name for OpenPay. Override in your model if needed.
     */
    public function openpayLastName(): string
    {
        return $this->last_name ?? '';
    }

    /**
     * Get the email for OpenPay. Override in your model if needed.
     */
    public function openpayEmail(): string
    {
        return $this->email ?? '';
    }
}
