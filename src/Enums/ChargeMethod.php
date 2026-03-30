<?php

namespace CafaliCom\LaravelOpenpay\Enums;

enum ChargeMethod: string
{
    case Card = 'card';
    case Store = 'store';
    case BankAccount = 'bank_account';
}
