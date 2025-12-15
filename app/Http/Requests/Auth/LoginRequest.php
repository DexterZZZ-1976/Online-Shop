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
     * (BARU) Menyiapkan input sebelum validasi.
     * Kita tentukan field mana yang akan dipakai untuk login (email/username).
     */
    protected function prepareForValidation()
    {
        // Cek apakah input 'login' adalah email
        $loginField = filter_var($this->input('login'), FILTER_VALIDATE_EMAIL) 
            ? 'email' 
            : 'username';

        // Tambahkan 'login_field' dan 'login_value' ke request
        $this->merge([
            'login_field' => $loginField,
            'login_value' => $this->input('login'),
        ]);
    }

    public function rules(): array
    {
        // Ubah validasi 'email' menjadi 'login'
        return [
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        // (MODIFIKASI) Gunakan 'login_field' dan 'login_value' yang sudah kita siapkan
        $credentials = [
            $this->login_field => $this->login_value,
            'password' => $this->password,
        ];

        if (! Auth::attempt($credentials, $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                // Ganti key error dari 'email' ke 'login'
                'login' => __('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    // ... (Sisa method ensureIsNotRateLimited dan throttleKey biarkan seperti aslinya) ...
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }
        event(new Lockout($this));
        $seconds = RateLimiter::availableIn($this->throttleKey());
        throw ValidationException::withMessages([
            'login' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->input('login')).'|'.$this->ip());
    }
}