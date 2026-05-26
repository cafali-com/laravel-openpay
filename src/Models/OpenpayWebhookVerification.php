<?php

namespace CafaliCom\LaravelOpenpay\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Records each verification_code OpenPay sends when activating a webhook.
 *
 * @property int $id
 * @property string $verification_code
 * @property string|null $webhook_id
 * @property array|null $payload
 * @property \Illuminate\Support\Carbon|null $used_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class OpenpayWebhookVerification extends Model
{
    protected $table = 'openpay_webhook_verifications';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'used_at' => 'datetime',
        ];
    }

    public function scopePending($query)
    {
        return $query->whereNull('used_at');
    }

    public function markUsed(): bool
    {
        return $this->forceFill(['used_at' => now()])->save();
    }
}
