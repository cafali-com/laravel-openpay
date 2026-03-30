<?php

namespace CafaliCom\LaravelOpenpay\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ChargeRefunded
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly array $charge,
    ) {}
}
