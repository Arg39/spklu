<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // login bisa berisi Email atau NIP
            'login'    => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Custom validation messages (Bahasa Indonesia).
     *
     * Ini yang mengubah pesan error seperti:
     * "The login field is required." -> "Email/NIP wajib diisi."
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'login.required'    => 'Email/NIP wajib diisi.',
            'login.string'      => 'Email/NIP harus berupa teks.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.string'   => 'Kata sandi harus berupa teks.',
        ];
    }

    /**
     * Human-friendly attribute names (opsional, untuk pesan default/aturan lain).
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'login'    => 'Email/NIP',
            'password' => 'kata sandi',
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        // Ambil sebagai string biasa (bukan Stringable) agar kompatibel dengan filter_var/Auth
        $login    = (string) $this->input('login');
        $password = (string) $this->input('password');

        // Tentukan apakah input adalah email atau NIP
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'nip';

        // Bangun kredensial untuk Auth::attempt
        $credentials = [
            $field     => $login,
            'password' => $password,
        ];

        if (! Auth::attempt($credentials, $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            // Pesan error dalam Bahasa Indonesia
            throw ValidationException::withMessages([
                'login' => 'Login atau kata sandi salah.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        // Pesan throttle dalam Bahasa Indonesia
        throw ValidationException::withMessages([
            'login' => 'Terlalu banyak percobaan login. Silakan coba lagi dalam ' . $seconds . ' detik (± ' . ceil($seconds / 60) . ' menit).',
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        // Gunakan input login (email atau NIP) sebagai dasar throttle key
        $login = (string) $this->input('login');

        return Str::transliterate(Str::lower($login) . '|' . $this->ip());
    }
}
