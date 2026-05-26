<?php

namespace CafaliCom\LaravelOpenpay\Commands;

use CafaliCom\LaravelOpenpay\Models\OpenpayWebhookVerification;
use Illuminate\Console\Command;

/**
 * Display pending OpenPay webhook verification codes so the merchant
 * can paste them into the OpenPay dashboard "Verify" form to activate
 * a newly created webhook.
 */
class ShowWebhookVerificationsCommand extends Command
{
    protected $signature = 'openpay:webhook:verifications
        {--all : Include verifications already marked as used}
        {--limit=10 : Maximum number of rows to display}';

    protected $description = 'List OpenPay webhook verification codes received from sandbox or production.';

    public function handle(): int
    {
        $query = OpenpayWebhookVerification::query()->latest('created_at');

        if (! $this->option('all')) {
            $query->pending();
        }

        $rows = $query
            ->limit((int) $this->option('limit'))
            ->get()
            ->map(fn (OpenpayWebhookVerification $row) => [
                'id' => $row->id,
                'verification_code' => $row->verification_code,
                'webhook_id' => $row->webhook_id ?? '-',
                'received_at' => $row->created_at?->format('Y-m-d H:i:s') ?? '-',
                'used_at' => $row->used_at?->format('Y-m-d H:i:s') ?? 'pending',
            ])
            ->toArray();

        if ($rows === []) {
            $this->info('No verification codes found.');
            $this->line('Tip: click "Verificar" on the webhook in OpenPay dashboard, then re-run this command.');

            return self::SUCCESS;
        }

        $this->table(
            ['ID', 'Verification Code', 'Webhook ID', 'Received', 'Used'],
            $rows,
        );

        $latest = $rows[0];

        if ($latest['used_at'] === 'pending') {
            $this->newLine();
            $this->info("Paste this into OpenPay's Verify form: {$latest['verification_code']}");
        }

        return self::SUCCESS;
    }
}
