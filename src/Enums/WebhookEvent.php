<?php

namespace CafaliCom\LaravelOpenpay\Enums;

enum WebhookEvent: string
{
    case ChargeCreated = 'charge.created';
    case ChargeCompleted = 'charge.completed';
    case ChargeFailed = 'charge.failed';
    case ChargeRefunded = 'charge.refunded';
    case ChargeCancelled = 'charge.cancelled';
    case ChargeRescored = 'charge.rescored';

    case PayoutCreated = 'payout.created';
    case PayoutCompleted = 'payout.completed';
    case PayoutFailed = 'payout.failed';

    case TransferCompleted = 'transfer.completed';

    case FeeCompleted = 'fee.completed';
    case FeeRefunded = 'fee.refunded';

    case SpeiReceived = 'spei.received';

    case ChargebackCreated = 'chargeback.created';
    case ChargebackRejected = 'chargeback.rejected';
    case ChargebackAccepted = 'chargeback.accepted';

    case SubscriptionChargeCompleted = 'subscription.charge.completed';
    case SubscriptionChargeFailed = 'subscription.charge.failed';
    case SubscriptionCancelled = 'subscription.cancelled';

    case VerificationCompleted = 'verification.accepted';
}
