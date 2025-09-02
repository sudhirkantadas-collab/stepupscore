<?php

namespace App\Contracts;

interface SmsServiceInterface
{
    public function sendOtp(string $mobileNumber, string $otp): bool;
}
