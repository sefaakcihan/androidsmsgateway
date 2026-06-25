<?php

declare(strict_types=1);

namespace App\Core;

final class Validator
{
    public static function validate(array $input, array $rules): array
    {
        $errors = [];

        foreach ($rules as $field => $fieldRules) {
            $value = $input[$field] ?? null;

            foreach ($fieldRules as $rule) {
                if ($rule === 'required' && trim((string) $value) === '') {
                    $errors[$field][] = 'Bu alan zorunludur.';
                }

                if ($rule === 'email' && trim((string) $value) !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[$field][] = 'Geçerli bir e-posta adresi girin.';
                }

                if ($rule === 'numeric' && trim((string) $value) !== '' && !is_numeric($value)) {
                    $errors[$field][] = 'Sayısal bir değer girin.';
                }

                if (str_starts_with($rule, 'min:') && mb_strlen((string) $value) < (int) substr($rule, 4)) {
                    $errors[$field][] = 'Minimum karakter sınırı sağlanmadı.';
                }
            }
        }

        return $errors;
    }
}
