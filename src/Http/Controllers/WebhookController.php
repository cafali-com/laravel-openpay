<?php

namespace CafaliCom\LaravelOpenpay\Http\Controllers;

use CafaliCom\LaravelOpenpay\Enums\WebhookEvent;
use CafaliCom\LaravelOpenpay\Events\ChargeCompleted;
use CafaliCom\LaravelOpenpay\Events\ChargeFailed;
use CafaliCom\LaravelOpenpay\Events\ChargeRefunded;
use CafaliCom\LaravelOpenpay\Events\PayoutCompleted;
use CafaliCom\LaravelOpenpay\Events\PayoutFailed;
use CafaliCom\LaravelOpenpay\Events\SpeiReceived;
use CafaliCom\LaravelOpenpay\Events\SubscriptionChargeFailed;
use CafaliCom\LaravelOpenpay\Events\VerificationReceived;
use CafaliCom\LaravelOpenpay\Events\WebhookReceived;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $payload = $request->all();

        $eventType = $payload['type'] ?? null;
        $transactionData = $payload['transaction'] ?? $payload;

        if (! $eventType) {
            Log::warning('OpenPay webhook received without event type', $payload);

            return response()->json(['status' => 'ignored'], 200);
        }

        // OpenPay's two-step webhook activation: capture the verification
        // code and dispatch a dedicated event so the host application can
        // surface it to the merchant. Then return 200 so OpenPay records
        // the delivery.
        if ($eventType === 'verification' && isset($payload['verification_code'])) {
            VerificationReceived::dispatch(
                $payload['verification_code'],
                $transactionData['id'] ?? null,
                $payload,
            );

            return response()->json(['status' => 'ok'], 200);
        }

        $webhookEvent = WebhookEvent::tryFrom($eventType);

        if (! $webhookEvent) {
            Log::info('OpenPay webhook received with unknown event type', [
                'type' => $eventType,
            ]);

            return response()->json(['status' => 'unknown_event'], 200);
        }

        // Dispatch the generic event (always)
        WebhookReceived::dispatch(
            $webhookEvent,
            $payload,
            $transactionData['id'] ?? null,
        );

        // Dispatch specific events
        $this->dispatchSpecificEvent($webhookEvent, $transactionData);

        return response()->json(['status' => 'ok'], 200);
    }

    protected function dispatchSpecificEvent(WebhookEvent $event, array $data): void
    {
        match ($event) {
            WebhookEvent::ChargeCompleted => ChargeCompleted::dispatch($data),
            WebhookEvent::ChargeFailed => ChargeFailed::dispatch($data),
            WebhookEvent::ChargeRefunded => ChargeRefunded::dispatch($data),
            WebhookEvent::PayoutCompleted => PayoutCompleted::dispatch($data),
            WebhookEvent::PayoutFailed => PayoutFailed::dispatch($data),
            WebhookEvent::SpeiReceived => SpeiReceived::dispatch($data),
            WebhookEvent::SubscriptionChargeFailed => SubscriptionChargeFailed::dispatch($data),
            default => null,
        };
    }
}
