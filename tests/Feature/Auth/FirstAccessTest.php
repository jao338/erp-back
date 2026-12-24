<?php

namespace Tests\Feature\Auth;

use ERP\Enums\OtpType;
use ERP\Mail\FirstAccessMail;
use ERP\Models\OTPCodes\OTPCodes;
use Illuminate\Support\Facades\Hash;
use ERP\Models\User\User;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class FirstAccessTest extends TestCase
{
    public function test_user_can_request_a_first_access_code(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'first-access@example.com',
        ]);

        $response = $this->postJson('/api/first-access', [
            'email' => $user->email,
        ]);

        $response->assertOk()
            ->assertJson([
                'message' => __('messages.code_sent_via_email'),
            ]);

        $this->assertDatabaseHas('otp_codes', [
            'user_id' => $user->id,
            'type' => OtpType::FIRST_ACCESS->value,
            'used_at' => null,
        ]);

        Mail::assertQueued(FirstAccessMail::class);
    }

    public function test_first_access_rejects_a_verified_user(): void
    {
        $user = User::factory()->create([
            'email' => 'verified@example.com',
        ]);
        $user->update(['verify_at' => now()]);

        $this->postJson('/api/first-access', [
            'email' => $user->email,
        ])->assertStatus(409)
            ->assertJson([
                'status' => 'error',
                'message' => __('messages.user_verified'),
            ]);
    }

    public function test_first_access_rejects_an_unknown_email(): void
    {
        $this->postJson('/api/first-access', [
            'email' => 'unknown@example.com',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);
    }

    public function test_first_access_rejects_a_blocked_user_without_resetting_the_otp(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'blocked-first-access@example.com',
        ]);
        $user->update([
            'blocked' => true,
            'verify_at' => null,
        ]);
        $otp = OTPCodes::create([
            'user_id' => $user->id,
            'code' => Hash::make('12345'),
            'type' => OtpType::FIRST_ACCESS,
            'expires_at' => now()->addMinutes(15),
            'attempts' => 5,
        ]);

        $this->postJson('/api/first-access', [
            'email' => $user->email,
        ])->assertStatus(409)
            ->assertJson([
                'status' => 'error',
                'message' => __('messages.too_many_attempts'),
            ]);

        $this->assertSame(5, $otp->fresh()->attempts);
        $this->assertNull($otp->fresh()->used_at);
        Mail::assertNothingQueued();
    }
}
