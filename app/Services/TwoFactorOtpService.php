<?php

namespace App\Services;

use App\Models\LoginOtp;
use App\Models\User;
use App\Notifications\LoginOtpNotification;
use Illuminate\Support\Facades\Hash;

class TwoFactorOtpService
{
    public const MAX_ATTEMPTS = 5;

    public function issue(User $user): string
    {
        LoginOtp::where('user_id', $user->id)
            ->whereNull('verified_at')
            ->delete();

        $code = (string) random_int(100000, 999999);

        LoginOtp::create([
            'user_id' => $user->id,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(10),
        ]);

        $user->notify(new LoginOtpNotification($code));

        return $code;
    }

    public function verify(User $user, string $code): bool
    {
        $otp = LoginOtp::where('user_id', $user->id)
            ->whereNull('verified_at')
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (! $otp || $otp->attempts >= self::MAX_ATTEMPTS) {
            return false;
        }

        $otp->increment('attempts');

        if (! Hash::check($code, $otp->code_hash)) {
            return false;
        }

        $otp->update(['verified_at' => now()]);

        return true;
    }
}
