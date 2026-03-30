<?php

namespace CafaliCom\LaravelOpenpay\Tests;

use CafaliCom\LaravelOpenpay\Facades\Openpay;
use CafaliCom\LaravelOpenpay\OpenpayServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            OpenpayServiceProvider::class,
        ];
    }

    protected function getPackageAliases($app): array
    {
        return [
            'Openpay' => Openpay::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('openpay.merchant_id', 'test-merchant-id');
        $app['config']->set('openpay.private_key', 'sk_test_xxx');
        $app['config']->set('openpay.public_key', 'pk_test_xxx');
        $app['config']->set('openpay.sandbox', true);
        $app['config']->set('openpay.country', 'mx');
        $app['config']->set('openpay.currency', 'MXN');
    }
}
