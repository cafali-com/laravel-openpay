<?php

use CafaliCom\LaravelOpenpay\Traits\Billable;
use Illuminate\Database\Eloquent\Model;

// Create a fake model for testing
class BillableUser extends Model
{
    use Billable;

    protected $guarded = [];

    public $timestamps = false;
}

it('returns the openpay id column name', function () {
    $user = new BillableUser;

    expect($user->openpayIdColumn())->toBe('openpay_id');
});

it('checks if model has openpay id', function () {
    $user = new BillableUser;

    expect($user->hasOpenpayId())->toBeFalse();

    $user->openpay_id = 'cust_abc123';

    expect($user->hasOpenpayId())->toBeTrue();
});

it('returns openpay id', function () {
    $user = new BillableUser(['openpay_id' => 'cust_test_123']);

    expect($user->openpayId())->toBe('cust_test_123');
});

it('resolves name from model attributes', function () {
    $user = new BillableUser(['name' => 'Carlos', 'email' => 'carlos@test.com']);

    expect($user->openpayName())->toBe('Carlos')
        ->and($user->openpayEmail())->toBe('carlos@test.com')
        ->and($user->openpayLastName())->toBe('');
});

it('resolves last name when available', function () {
    $user = new BillableUser(['name' => 'Carlos', 'last_name' => 'Lopez']);

    expect($user->openpayLastName())->toBe('Lopez');
});
