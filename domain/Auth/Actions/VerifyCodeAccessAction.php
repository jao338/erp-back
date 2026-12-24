<?php

namespace ERP\Auth\Actions;

use ERP\Exceptions\ERPException;
use ERP\Models\OTPCodes\OTPCodes;
use ERP\Models\User\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

final readonly class VerifyCodeAccessAction {

    public function __construct(protected OTPCodes $otp, protected User $user) {}

    public function handle(array $data): void
    {
        $result = DB::transaction(function () use ($data): string {
            $user = $this->user
                ->where('email', $data['email'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($user->blocked) {
                return 'too_many_attempts';
            }

            $otp = $this->otp
                ->where('user_id', $user->id)
                ->whereIsFirstAccess()
                ->whereIsNotUsed()
                ->where('expires_at', '>', now())
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (!$otp) {
                return 'code_not_found';
            }

            if ($otp->attempts >= 5) {
                $user->update(['blocked' => true]);

                return 'too_many_attempts';
            }

            if (!Hash::check((string) $data['code'], $otp->code)) {
                $attempts = $otp->attempts + 1;
                $otp->update(['attempts' => $attempts]);

                if ($attempts >= 5) {
                    $user->update(['blocked' => true]);

                    return 'too_many_attempts';
                }

                return 'code_not_match';
            }

            $now = now();
            $user->update(['verify_at' => $now]);
            $otp->update(['used_at' => $now]);

            return 'verified';
        });

        match ($result) {
            'too_many_attempts' => throw new ERPException(
                __('messages.too_many_attempts'),
                409,
            ),
            'code_not_found' => throw new ERPException(
                __('messages.code_not_found'),
                409,
            ),
            'code_not_match' => throw new ERPException(
                __('messages.code_not_match'),
                409,
            ),
            default => null,
        };
    }
}
