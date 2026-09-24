<?php

namespace App\Livewire;

use App\Services\OtpService;
use Livewire\Component;

class PhoneVerification extends Component
{
    public string $phone = '';
    public string $code = '';
    public bool $otpSent = false;
    public bool $verified = false;
    public string $error = '';
    public string $success = '';

    public function sendOtp(OtpService $otpService): void
    {
        $this->validate(['phone' => 'required|string|min:10']);

        if ($otpService->send($this->phone)) {
            $this->otpSent = true;
            $this->success = 'Verification code sent!';
            $this->error = '';
        } else {
            $this->error = 'Failed to send code. Please try again.';
        }
    }

    public function verifyOtp(OtpService $otpService): void
    {
        $this->validate(['code' => 'required|digits:6']);

        if ($otpService->verify($this->phone, $this->code)) {
            $this->verified = true;
            $this->success = 'Phone verified successfully!';
            $this->error = '';
            $this->dispatch('phone-verified', phone: $this->phone);
        } else {
            $this->error = 'Invalid or expired code.';
        }
    }

    public function resetForm(): void
    {
        $this->reset(['phone', 'code', 'otpSent', 'verified', 'error', 'success']);
    }

    public function render()
    {
        return view('livewire.phone-verification');
    }
}