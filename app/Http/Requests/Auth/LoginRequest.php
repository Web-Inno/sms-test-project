<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * The resolved rate limiting throttle key.
     */
    protected ?string $throttleKey = null;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'school_id' => ['required_without:email', 'nullable', 'string'],
            'email' => ['required_without:school_id', 'nullable', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $credentials = $this->filled('school_id')
            ? ['school_id' => $this->input('school_id'), 'password' => $this->input('password')]
            : ['email' => $this->input('email'), 'password' => $this->input('password')];

        $errorField = $this->filled('school_id') ? 'school_id' : 'email';

        if (! Auth::attempt($credentials, $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                $errorField => trans('auth.failed'),
            ]);
        }

        $user = Auth::user();
        if ($user && ! $user->isActive()) {
            Auth::logout();

            throw ValidationException::withMessages([
                $errorField => 'Your account is inactive. Please contact administration.',
            ]);
        }

        $user?->forceFill(['last_login_at' => now()])->save();

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        if ($this->throttleKey !== null) {
            return $this->throttleKey;
        }

        $identifier = $this->input('school_id') ?: $this->input('email');
        $field = $this->filled('school_id') ? 'school_id' : 'email';

        $user = is_string($identifier) && $identifier !== ''
            ? Auth::getProvider()->retrieveByCredentials([$field => $identifier])
            : null;

        return $this->throttleKey = $user
            ? 'user:'.$user->getAuthIdentifier().'|'.$this->ip()
            : Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
