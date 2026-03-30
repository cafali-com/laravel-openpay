<?php

namespace CafaliCom\LaravelOpenpay\Services;

use CafaliCom\LaravelOpenpay\Openpay;
use Openpay\Resources\OpenpayPlan;

class PlanService
{
    public function __construct(
        protected Openpay $openpay,
    ) {}

    /**
     * Create a subscription plan.
     *
     * @param  array{amount: float, status_after_retry: string, retry_times: int, name: string, repeat_unit: string, repeat_every: int, trial_days?: int, currency?: string}  $data
     */
    public function create(array $data): OpenpayPlan
    {
        $data['currency'] ??= $this->openpay->getCurrency();

        return $this->openpay->getClient()->plans->add($data);
    }

    /**
     * Retrieve a plan by ID.
     */
    public function find(string $planId): OpenpayPlan
    {
        return $this->openpay->getClient()->plans->get($planId);
    }

    /**
     * List plans with optional filters.
     *
     * @param  array{creation?: array, offset?: int, limit?: int}  $filters
     * @return OpenpayPlan[]
     */
    public function list(array $filters = []): array
    {
        return $this->openpay->getClient()->plans->getList($filters);
    }

    /**
     * Update a plan.
     *
     * @param  array{name?: string, amount?: float, trial_days?: int}  $data
     */
    public function update(string $planId, array $data): OpenpayPlan
    {
        $plan = $this->find($planId);

        foreach ($data as $key => $value) {
            $plan->$key = $value;
        }

        $plan->save();

        return $plan;
    }

    /**
     * Delete a plan.
     */
    public function delete(string $planId): void
    {
        $plan = $this->find($planId);
        $plan->delete();
    }
}
