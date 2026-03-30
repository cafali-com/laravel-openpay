<?php

namespace CafaliCom\LaravelOpenpay\Services;

use CafaliCom\LaravelOpenpay\Openpay;
use Openpay\Resources\OpenpaySubscription;

class SubscriptionService
{
    public function __construct(
        protected Openpay $openpay,
    ) {}

    /**
     * Subscribe a customer to a plan.
     *
     * @param  array{plan_id: string, card_id?: string, source_id?: string, trial_end_date?: string}  $data
     */
    public function create(string $customerId, array $data): OpenpaySubscription
    {
        $customer = $this->openpay->getClient()->customers->get($customerId);

        return $customer->subscriptions->add($data);
    }

    /**
     * Retrieve a customer's subscription.
     */
    public function find(string $customerId, string $subscriptionId): OpenpaySubscription
    {
        $customer = $this->openpay->getClient()->customers->get($customerId);

        return $customer->subscriptions->get($subscriptionId);
    }

    /**
     * List a customer's subscriptions.
     *
     * @return OpenpaySubscription[]
     */
    public function list(string $customerId, array $filters = []): array
    {
        $customer = $this->openpay->getClient()->customers->get($customerId);

        return $customer->subscriptions->getList($filters);
    }

    /**
     * Update a subscription (e.g., change card or cancel at period end).
     *
     * @param  array{card_id?: string, trial_end_date?: string}  $data
     */
    public function update(string $customerId, string $subscriptionId, array $data): OpenpaySubscription
    {
        $subscription = $this->find($customerId, $subscriptionId);

        foreach ($data as $key => $value) {
            $subscription->$key = $value;
        }

        $subscription->save();

        return $subscription;
    }

    /**
     * Cancel a subscription immediately.
     */
    public function cancel(string $customerId, string $subscriptionId): void
    {
        $subscription = $this->find($customerId, $subscriptionId);
        $subscription->delete();
    }
}
