<?php

namespace CafaliCom\LaravelOpenpay\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Fired when OpenPay sends a webhook `verification` event.
 *
 * OpenPay's webhook activation is a two-step process:
 *
 * 1. OpenPay POSTs to the webhook URL with `{"type": "verification", "verification_code": "XXXX"}`.
 *    The endpoint must return HTTP 200 (this package does that automatically).
 * 2. The merchant must paste the `verification_code` into the OpenPay
 *    dashboard "Verify" form to complete activation.
 *
 * Until step 2 is done, OpenPay will not deliver any other events to the
 * webhook. This event surfaces the verification_code so the host
 * application can show it to the merchant (admin panel, email, Slack,
 * etc.) without grepping log files.
 */
class VerificationReceived
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly string $verificationCode,
        public readonly ?string $webhookId = null,
        public readonly array $payload = [],
    ) {}
}
