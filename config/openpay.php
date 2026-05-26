<?php

return [

    /*
    |--------------------------------------------------------------------------
    | OpenPay Merchant ID
    |--------------------------------------------------------------------------
    |
    | Your OpenPay merchant identifier. Found in your OpenPay dashboard.
    |
    */

    'merchant_id' => env('OPENPAY_MERCHANT_ID'),

    /*
    |--------------------------------------------------------------------------
    | API Keys
    |--------------------------------------------------------------------------
    |
    | Your OpenPay private and public API keys. The private key is used for
    | server-side operations, while the public key is used for client-side
    | tokenization via Openpay.js.
    |
    */

    'private_key' => env('OPENPAY_PRIVATE_KEY'),

    'public_key' => env('OPENPAY_PUBLIC_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Sandbox Mode
    |--------------------------------------------------------------------------
    |
    | When enabled, all API calls will be made to the OpenPay sandbox
    | environment. Set to false for production transactions.
    |
    */

    'sandbox' => env('OPENPAY_SANDBOX', true),

    /*
    |--------------------------------------------------------------------------
    | Country
    |--------------------------------------------------------------------------
    |
    | The country for your OpenPay account. Determines the API endpoint.
    | Supported: "mx" (Mexico), "co" (Colombia), "pe" (Peru)
    |
    */

    'country' => env('OPENPAY_COUNTRY', 'mx'),

    /*
    |--------------------------------------------------------------------------
    | Webhook Authentication
    |--------------------------------------------------------------------------
    |
    | OpenPay uses HTTP Basic Auth to authenticate webhook requests.
    | Set these credentials in the OpenPay dashboard when creating
    | your webhook ("Usar autenticación de acceso básica").
    |
    */

    'webhook_user' => env('OPENPAY_WEBHOOK_USER'),

    'webhook_password' => env('OPENPAY_WEBHOOK_PASSWORD'),

    /*
    |--------------------------------------------------------------------------
    | Currency
    |--------------------------------------------------------------------------
    |
    | The default currency for charges. Uses ISO 4217 codes.
    |
    */

    'currency' => env('OPENPAY_CURRENCY', 'MXN'),

    /*
    |--------------------------------------------------------------------------
    | Webhook Path
    |--------------------------------------------------------------------------
    |
    | The URI path where OpenPay will send webhook notifications. The full URL
    | will be: https://yourdomain.com/{path}
    |
    */

    'webhook_path' => env('OPENPAY_WEBHOOK_PATH', 'openpay/webhooks'),

    /*
    |--------------------------------------------------------------------------
    | Persist Webhook Verification Codes
    |--------------------------------------------------------------------------
    |
    | OpenPay activates webhooks with a two-step verification protocol:
    | the dashboard sends a `verification` event containing a one-time
    | verification_code that must be pasted back into the dashboard.
    | When this is enabled, the default listener stores each code in the
    | `openpay_webhook_verifications` table so merchants can look them
    | up without grepping log files. Set to false if you'd rather handle
    | the {@see \CafaliCom\LaravelOpenpay\Events\VerificationReceived}
    | event with a custom listener (email, Slack, etc.).
    |
    */

    'persist_verifications' => env('OPENPAY_PERSIST_VERIFICATIONS', true),

];
