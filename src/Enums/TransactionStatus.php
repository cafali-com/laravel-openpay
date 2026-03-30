<?php

namespace CafaliCom\LaravelOpenpay\Enums;

enum TransactionStatus: string
{
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Refunded = 'refunded';
    case ChargedBack = 'charge_pending';
    case Cancelled = 'cancelled';
    case Failed = 'failed';
}
