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

        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
    }

    protected function defineDatabaseMigrations(): void
    {
        // Spatie convention: migrations ship as `.php.stub` files, so
        // `loadMigrationsFrom` skips them. Include manually for tests.
        $migration = include __DIR__.'/../database/migrations/create_openpay_webhook_verifications_table.php.stub';
        $migration->up();
    }
}
