<?php

namespace App\Support;

use Closure;

class RegistrationRules
{
    public const WEAK_PASSWORDS = [
        'password',
        'password1',
        'password123',
        '12345678',
        '123456789',
        '1234567890',
        'qwerty123',
        'qwertyui',
        'admin123',
        'nobatino1',
        'zibatime1',
        'aaaaaaaa',
        '00000000',
    ];

    public static function convertDigitsToAscii(string $value): string
    {
        $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $arabic  = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
        $ascii   = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

        return str_replace($arabic, $ascii, str_replace($persian, $ascii, $value));
    }

    public static function normalizePhone(string $raw): string
    {
        $ascii = self::convertDigitsToAscii($raw);
        $cleaned = preg_replace('/[\s\-\(\)\.]+/', '', trim($ascii)) ?? '';

        if (str_starts_with($cleaned, '0098')) {
            $cleaned = '+98' . substr($cleaned, 4);
        } elseif (str_starts_with($cleaned, '0092')) {
            $cleaned = '+92' . substr($cleaned, 4);
        }

        // Normalize +9809... accidental zero after +98 -> +989...
        if (str_starts_with($cleaned, '+9809') && strlen($cleaned) === 14) {
            $cleaned = '+98' . substr($cleaned, 4);
        }

        return $cleaned;
    }

    public static function isValidPhone(string $raw): bool
    {
        $normalized = self::normalizePhone($raw);

        // Iran: +98 followed by 10 digits starting with 9 (e.g. +989123456789)
        if (preg_match('/^\+98(9\d{9})$/', $normalized, $m)) {
            return ! self::isFakeDigitSequence($m[1]);
        }

        // Pakistan (accepted silently if entered): +92 followed by exactly 10 digits starting with 3 (e.g. +923001234567)
        if (preg_match('/^\+92(3\d{9})$/', $normalized, $m)) {
            return ! self::isFakeDigitSequence($m[1]);
        }

        return false;
    }

    public static function isFakeDigitSequence(string $tenDigits): bool
    {
        $rest = substr($tenDigits, 1);

        // Reject all identical digits after prefix (e.g. 9000000000, 9111111111, 3000000000)
        if (preg_match('/^(\d)\1{8}$/', $rest)) {
            return true;
        }

        // Reject trivial 9-digit identical tails like 9111111111 or 9999999999 or 3222222222
        if (preg_match('/(\d)\1{7,}/', $tenDigits)) {
            return true;
        }

        if (in_array($tenDigits, ['9000000000', '9876543210', '3000000000', '3987654321'], true)) {
            return true;
        }

        return false;
    }

    public static function phoneValidationClosure(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            if (! is_string($value) || ! self::isValidPhone($value)) {
                $fail(__('app.invalid_real_phone'));
            }
        };
    }

    public static function isValidEmailFormat(string $email): bool
    {
        $trimmed = strtolower(trim($email));

        return (bool) preg_match('/^[A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,}$/', $trimmed);
    }

    public static function emailValidationClosure(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            if (! is_string($value) || ! self::isValidEmailFormat($value)) {
                $fail(__('app.invalid_real_email'));
                return;
            }

            if (! app()->runningUnitTests()) {
                $domain = substr(strrchr(strtolower(trim($value)), '@') ?: '', 1);
                if ($domain === '' || (! @checkdnsrr($domain, 'MX') && ! @checkdnsrr($domain, 'A'))) {
                    $fail(__('app.invalid_real_email'));
                }
            }
        };
    }

    public static function isStrongPassword(string $password): bool
    {
        if (mb_strlen($password) < 8) {
            return false;
        }
        if (in_array(strtolower($password), self::WEAK_PASSWORDS, true)) {
            return false;
        }
        if (! preg_match('/[A-Za-z]/', $password)) {
            return false;
        }
        if (! preg_match('/\d/', $password)) {
            return false;
        }
        if (! preg_match('/[^A-Za-z0-9\s]/', $password)) {
            return false;
        }

        return true;
    }

    public static function strongPasswordClosure(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            if (! is_string($value) || ! self::isStrongPassword($value)) {
                $fail(__('app.weak_password_requirements'));
            }
        };
    }
}
