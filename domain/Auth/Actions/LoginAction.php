<?php

namespace ERP\Auth\Actions;

use ERP\Exceptions\ERPException;
use ERP\Models\User\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

final readonly class LoginAction {

    public function __construct(protected User $model) {}

    public function handle(array $data): User
    {
        $email    = $data['email'];
        $password = $data['password'];

        $user = User::where('email', $email)->first();

        throw_if(!$user || !Hash::check($password, $user->password), new ERPException(__('messages.invalid_login')));
        throw_if($user->blocked, new ERPException(__('messages.invalid_login')));
        throw_if(!$user->verify_at, new ERPException(__('messages.without_access')));

        Auth::login($user);

        $this->setToken($user);

        return $user;
    }

    private function setToken(User $user): void
    {
        if ( ! requestFromFrontend()) {
            $token = $user->createToken('token-api')->plainTextToken;

            $user->setActiveToken($token);
        }
    }
}
