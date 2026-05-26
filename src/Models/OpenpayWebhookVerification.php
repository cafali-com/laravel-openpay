<?php

namespace CafaliCom\LaravelOpenpay\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Records each verification_code OpenPay sends when activating a webhook.
 *
 * @property int $id
 * @property string $verification_code
 * @property string|null $webhook_id
 * @property array|null $payload
 * @property Carbon|null $used_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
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

    public function scopePending(Builder $query): Builder
    {
        return $query->whereNull('used_at');
    }

    public function markUsed(): bool
    {
        return $this->forceFill(['used_at' => now()])->save();
    }
}
