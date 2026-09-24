<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use AmdadulHaq\BdSms\Facades\Sms;

class OtpService
{
    /**
     * Generate and send an OTP to a phone number.
     */
    public function send(string $phoneNumber): bool
    {
        // Generate a 6-digit code
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Build the cache key
        $cacheKey = $this->cacheKey($phoneNumber);

        // Store hashed code in cache with 5-minute expiry
        Cache::put($cacheKey, [
            'code' => hash('sha256', $code),
            'attempts' => 0,
            'created_at' => now(),
        ], now()->addMinutes(5));

        // Build the SMS message
        $message = "Your verification code is: {$code}. Valid for 5 minutes.";

        try {
            Sms::send($phoneNumber, $message);
            return true;
        } catch (\Exception $e) {
            // Clean up cache if SMS failed
            Cache::forget($cacheKey);
            \Log::error("OTP send failed: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Verify an OTP code for a phone number.
     */
    public function verify(string $phoneNumber, string $code): bool
    {
        $cacheKey = $this->cacheKey($phoneNumber);
        $data = Cache::get($cacheKey);

        // No code exists or expired
        if (!$data) {
            return false;
        }

        // Prevent brute-force: too many wrong attempts
        if ($data['attempts'] >= 5) {
            Cache::forget($cacheKey);
            return false;
        }

        // Increment attempt counter
        $data['attempts']++;
        Cache::put($cacheKey, $data, now()->addMinutes(5));

        // Compare hashed codes
        if (hash('sha256', $code) === $data['code']) {
            Cache::forget($cacheKey);
            return true;
        }

        return false;
    }

    /**
     * Generate a consistent cache key for a phone number.
     */
    protected function cacheKey(string $phoneNumber): string
    {
        return 'otp:' . hash('sha256', $phoneNumber);
    }
}