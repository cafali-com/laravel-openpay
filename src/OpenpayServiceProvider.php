<?php

namespace CafaliCom\LaravelOpenpay;

use CafaliCom\LaravelOpenpay\Commands\ShowWebhookVerificationsCommand;
use CafaliCom\LaravelOpenpay\Events\VerificationReceived;
use CafaliCom\LaravelOpenpay\Listeners\StoreOpenpayWebhookVerification;
use CafaliCom\LaravelOpenpay\Services\CardService;
use CafaliCom\LaravelOpenpay\Services\ChargeService;
use CafaliCom\LaravelOpenpay\Services\CustomerService;
use CafaliCom\LaravelOpenpay\Services\PayoutService;
use CafaliCom\LaravelOpenpay\Services\PlanService;
use CafaliCom\LaravelOpenpay\Services\SubscriptionService;
use Illuminate\Support\Facades\Event;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class OpenpayServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('laravel-openpay')
            ->hasConfigFile()
            ->hasRoute('webhooks')
            ->hasMigration('create_openpay_webhook_verifications_table')
            ->hasCommand(ShowWebhookVerificationsCommand::class);
    }

    public function packageRegistered(): void
    {
        $this->app->singleton(Openpay::class, function ($app) {
            $config = $app['config']['openpay'];

            return new Openpay(
                merchantId: $config['merchant_id'] ?? '',
                privateKey: $config['private_key'] ?? '',
                publicKey: $config['public_key'] ?? '',
                country: $config['country'] ?? 'mx',
                sandbox: $config['sandbox'] ?? true,
                currency: $config['currency'] ?? 'MXN',
            );
        });

        // Register services as singletons
        $this->app->singleton(ChargeService::class, fn ($app) => new ChargeService($app->make(Openpay::class)));
        $this->app->singleton(CustomerService::class, fn ($app) => new CustomerService($app->make(Openpay::class)));
        $this->app->singleton(CardService::class, fn ($app) => new CardService($app->make(Openpay::class)));
        $this->app->singleton(PlanService::class, fn ($app) => new PlanService($app->make(Openpay::class)));
        $this->app->singleton(SubscriptionService::class, fn ($app) => new SubscriptionService($app->make(Openpay::class)));
        $this->app->singleton(PayoutService::class, fn ($app) => new PayoutService($app->make(Openpay::class)));
    }

    public function packageBooted(): void
    {
        // Default listener that persists verification codes. Host apps
        // can opt out via `openpay.persist_verifications = false`.
        Event::listen(VerificationReceived::class, StoreOpenpayWebhookVerification::class);
    }
}
