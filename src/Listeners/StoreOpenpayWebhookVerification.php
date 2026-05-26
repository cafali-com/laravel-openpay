<?php

namespace CafaliCom\LaravelOpenpay\Listeners;

use CafaliCom\LaravelOpenpay\Events\VerificationReceived;
use CafaliCom\LaravelOpenpay\Models\OpenpayWebhookVerification;

/**
 * Default listener that persists verification codes to the database.
 *
 * Host applications can disable persistence by setting
 * `openpay.persist_verifications` to false. They can still subscribe
 * to the {@see VerificationReceived} event for their own side effects
 * (email, Slack, etc.).
 */
class StoreOpenpayWebhookVerification
{
    public function handle(VerificationReceived $event): void
    {
        if (! config('openpay.persist_verifications', true)) {
            return;
        }

        OpenpayWebhookVerification::create([
            'verification_code' => $event->verificationCode,
            'webhook_id' => $event->webhookId,
            'payload' => $event->payload,
        ]);
    }
}
