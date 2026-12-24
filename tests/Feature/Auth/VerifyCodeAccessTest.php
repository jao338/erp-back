<?php

namespace Tests\Feature\Auth;

use ERP\Enums\OtpType;
use ERP\Models\OTPCodes\OTPCodes;
use ERP\Models\User\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class VerifyCodeAccessTest extends TestCase
{
    public function test_valid_first_access_code_verifies_the_user(): void
    {
        $user = User::factory()->create([
            'email' => 'verify@example.com',
        ]);
        $otp = OTPCodes::create([
            'user_id' => $user->id,
            'code' => Hash::make('12345'),
            'type' => OtpType::FIRST_ACCESS,
            'expires_at' => now()->addMinutes(15),
            'attempts' => 0,
        ]);

        $this->postJson('/api/verify-code-access', [
            'email' => $user->email,
            'code' => 12345,
        ])->assertOk()
            ->assertJson([
                'message' => __('messages.user_verified'),
            ]);

        $this->assertNotNull($user->fresh()->verify_at);
        $this->assertNotNull($otp->fresh()->used_at);
    }

    public function test_invalid_first_access_code_increments_attempts(): void
    {
        $user = User::factory()->create([
            'email' => 'verify@example.com',
        ]);
        $otp = OTPCodes::create([
            'user_id' => $user->id,
            'code' => Hash::make('12345'),
            'type' => OtpType::FIRST_ACCESS,
            'expires_at' => now()->addMinutes(15),
            'attempts' => 0,
        ]);

        $this->postJson('/api/verify-code-access', [
            'email' => $user->email,
            'code' => 54321,
        ])->assertStatus(409)
            ->assertJson([
                'status' => 'error',
                'message' => __('messages.code_not_match'),
            ]);

        $this->assertSame(1, $otp->fresh()->attempts);
        $this->assertNull($user->fresh()->verify_at);
    }

    public function test_verify_code_rejects_an_invalid_payload(): void
    {
        $this->postJson('/api/verify-code-access', [
            'email' => 'not-an-email',
            'code' => 1,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['email', 'code']);
    }

    public function test_fifth_invalid_code_blocks_the_user(): void
    {
        $user = User::factory()->create([
            'email' => 'limit@example.com',
        ]);
        $otp = OTPCodes::create([
            'user_id' => $user->id,
            'code' => Hash::make('12345'),
            'type' => OtpType::FIRST_ACCESS,
            'expires_at' => now()->addMinutes(15),
            'attempts' => 0,
        ]);

        for ($attempt = 1; $attempt <= 4; $attempt++) {
            $this->postJson('/api/verify-code-access', [
                'email' => $user->email,
                'code' => 54321,
            ])->assertStatus(409)
                ->assertJson([
                    'message' => __('messages.code_not_match'),
                ]);
        }

        $this->assertDatabaseHas('otp_codes', [
            'id' => $otp->id,
            'attempts' => 4,
        ]);
        $this->assertDatabaseHas('user', [
            'id' => $user->id,
            'blocked' => false,
        ]);

        $this->postJson('/api/verify-code-access', [
            'email' => $user->email,
            'code' => 54321,
        ])->assertStatus(409)
            ->assertJson([
                'message' => __('messages.too_many_attempts'),
            ]);

        $this->assertDatabaseHas('otp_codes', [
            'id' => $otp->id,
            'attempts' => 5,
        ]);
        $this->assertDatabaseHas('user', [
            'id' => $user->id,
            'blocked' => true,
        ]);
    }

    public function test_blocked_user_cannot_verify_or_login_again(): void
    {
        $user = User::factory()->create([
            'email' => 'blocked@example.com',
            'password' => 'Senha_nada_segura123',
        ]);
        $user->update(['verify_at' => null]);

        $otp = OTPCodes::create([
            'user_id' => $user->id,
            'code' => Hash::make('12345'),
            'type' => OtpType::FIRST_ACCESS,
            'expires_at' => now()->addMinutes(15),
            'attempts' => 5,
        ]);

        $this->postJson('/api/verify-code-access', [
            'email' => $user->email,
            'code' => 12345,
        ])->assertStatus(409)
            ->assertJson([
                'message' => __('messages.too_many_attempts'),
            ]);

        $this->assertDatabaseHas('user', [
            'id' => $user->id,
            'blocked' => true,
        ]);

        $this->assertNull($user->fresh()->verify_at);
        $this->assertNull($otp->fresh()->used_at);

        $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'Senha_nada_segura123',
        ])->assertStatus(422)
            ->assertJson([
                'message' => __('messages.invalid_login'),
            ]);
    }
}
