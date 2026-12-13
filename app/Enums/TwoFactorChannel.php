<?php

namespace App\Enums;

enum TwoFactorChannel: string
{
    case EMAIL = 'email';
    case SMS = 'sms';
}