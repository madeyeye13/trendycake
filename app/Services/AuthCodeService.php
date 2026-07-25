<?php

namespace App\Services;

use App\Enums\VerificationCodeType;
use App\Mail\EmailVerificationCodeMail;
use App\Mail\PasswordResetCodeMail;
use App\Models\User;
use App\Models\VerificationCode;
use Illuminate\Support\Facades\Mail;

class AuthCodeService
{
    public function generateAndSend(string $email, string $name, VerificationCodeType $type): void
    {
        // Invalidate any previous unused codes of this type for this email
        VerificationCode::where('email', $email)
            ->where('type', $type->value)
            ->whereNull('used_at')
            ->update(['used_at' => now()]);

        $code = (string) random_int(100000, 999999);

        VerificationCode::create([
            'email' => $email,
            'code' => $code,
            'type' => $type->value,
            'expires_at' => now()->addMinutes(15),
        ]);

        $mailable = $type === VerificationCodeType::EmailVerification
            ? new EmailVerificationCodeMail($code, $name)
            : new PasswordResetCodeMail($code, $name);

        Mail::to($email)->queue($mailable);
    }

    /**
     * @return array{valid: bool, message: string}
     */
    public function verify(string $email, string $code, VerificationCodeType $type): array
    {
        $record = VerificationCode::where('email', $email)
            ->where('code', $code)
            ->where('type', $type->value)
            ->whereNull('used_at')
            ->latest()
            ->first();

        if (! $record) {
            return ['valid' => false, 'message' => 'Invalid code. Please check and try again.'];
        }

        if ($record->isExpired()) {
            return ['valid' => false, 'message' => 'This code has expired. Please request a new one.'];
        }

        $record->update(['used_at' => now()]);

        return ['valid' => true, 'message' => 'Verified successfully.'];
    }
}