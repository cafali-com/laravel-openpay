<?php

namespace CafaliCom\LaravelOpenpay\Events;

use CafaliCom\LaravelOpenpay\Enums\WebhookEvent;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class WebhookReceived
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly WebhookEvent $event,
        public readonly array $payload,
        public readonly ?string $transactionId = null,
    ) {}
}
