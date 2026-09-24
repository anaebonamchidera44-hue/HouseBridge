<div class="max-w-md mx-auto p-4">
    {{-- Success message --}}
    @if ($success)
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
            {{ $success }}
        </div>
    @endif

    {{-- Error message --}}
    @if ($error)
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
            {{ $error }}
        </div>
    @endif

    @if (!$verified)
        {{-- STEP 1: Phone number input --}}
        @if (!$otpSent)
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Phone Number</label>
                <input
                    type="tel"
                    wire:model="phone"
                    placeholder="+2348012345678"
                    class="w-full border rounded px-3 py-2"
                >
                @error('phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <button
                wire:click="sendOtp"
                wire:loading.attr="disabled"
                class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 disabled:opacity-50"
            >
                <span wire:loading.remove>Send Verification Code</span>
                <span wire:loading>Sending...</span>
            </button>
        @endif

        {{-- STEP 2: OTP code input --}}
        @if ($otpSent)
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Enter 6-digit Code</label>
                <input
                    type="text"
                    wire:model="code"
                    maxlength="6"
                    inputmode="numeric"
                    placeholder="000000"
                    class="w-full border rounded px-3 py-2 text-center text-2xl tracking-widest"
                >
                @error('code') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <button
                wire:click="verifyOtp"
                wire:loading.attr="disabled"
                class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700 disabled:opacity-50"
            >
                <span wire:loading.remove>Verify Code</span>
                <span wire:loading>Verifying...</span>
            </button>

            <button
                wire:click="$set('otpSent', false)"
                class="w-full mt-2 text-sm text-gray-600 underline"
            >
                Change phone number
            </button>
        @endif
    @else
        {{-- STEP 3: Verified state --}}
        <div class="text-center p-4 bg-green-50 rounded">
            <p class="text-green-700 font-medium">✓ Phone verified</p>
            <p class="text-sm text-gray-600">{{ $phone }}</p>
        </div>
    @endif
</div>