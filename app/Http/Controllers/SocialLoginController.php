<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialLoginController extends Controller
{
    /**
     * Redirect the user to the provider's authentication page.
     */
    public function redirect(string $provider)
    {
        $this->validateProvider($provider);

        return Socialite::driver($provider)->redirect();
    }

    /**
     * Handle the callback from the provider.
     */
    public function callback(string $provider)
    {
        $this->validateProvider($provider);

        $socialUser = Socialite::driver($provider)->user();

        $user = User::query()
            ->where('provider', $provider)
            ->where('provider_id', $socialUser->getId())
            ->first();

        if (! $user) {
            // Check if a user with this email already exists (linked to another provider or password-based)
            $user = User::query()->where('email', $socialUser->getEmail())->first();

            if ($user) {
                // Link the social provider to the existing account
                $user->update([
                    'provider' => $provider,
                    'provider_id' => $socialUser->getId(),
                    'avatar' => $socialUser->getAvatar(),
                ]);
            } else {
                // Create a brand new user
                $user = User::create([
                    'name' => $socialUser->getName(),
                    'email' => $socialUser->getEmail(),
                    'provider' => $provider,
                    'provider_id' => $socialUser->getId(),
                    'avatar' => $socialUser->getAvatar(),
                ]);
            }
        } else {
            // Update avatar on each login in case it changed
            $user->update(['avatar' => $socialUser->getAvatar()]);
        }

        Auth::login($user, remember: true);

        return redirect()->route('home');
    }

    /**
     * Validate the provider is one we support.
     */
    private function validateProvider(string $provider): void
    {
        if (! in_array($provider, ['google', 'apple'])) {
            abort(404);
        }
    }
}
