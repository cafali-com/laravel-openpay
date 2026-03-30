<?php

namespace CafaliCom\LaravelOpenpay\Facades;

use CafaliCom\LaravelOpenpay\Services\CardService;
use CafaliCom\LaravelOpenpay\Services\ChargeService;
use CafaliCom\LaravelOpenpay\Services\CustomerService;
use CafaliCom\LaravelOpenpay\Services\PayoutService;
use CafaliCom\LaravelOpenpay\Services\PlanService;
use CafaliCom\LaravelOpenpay\Services\SubscriptionService;
use Illuminate\Support\Facades\Facade;
use Openpay\Data\OpenpayApi;

/**
 * @method static OpenpayApi getClient()
 * @method static string getPublicKey()
 * @method static string getMerchantId()
 * @method static bool isSandbox()
 * @method static string getCurrency()
 * @method static ChargeService charges()
 * @method static CustomerService customers()
 * @method static CardService cards()
 * @method static PlanService plans()
 * @method static SubscriptionService subscriptions()
 * @method static PayoutService payouts()
 *
 * @see \CafaliCom\LaravelOpenpay\Openpay
 */
class Openpay extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \CafaliCom\LaravelOpenpay\Openpay::class;
    }
}
