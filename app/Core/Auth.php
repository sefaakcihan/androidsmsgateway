<?php

declare(strict_types=1);

namespace App\Core;

use App\Models\ApiTokenModel;
use App\Models\UserModel;

final class Auth
{
    public static function user(): ?array
    {
        $userId = Session::get('user_id');

        if (!is_int($userId) && !ctype_digit((string) $userId)) {
            return null;
        }

        return (new UserModel())->find((int) $userId);
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function login(int $userId): void
    {
        Session::put('user_id', $userId);
    }

    public static function logout(): void
    {
        Session::forget('user_id');
    }

    public static function requireUser(): array
    {
        $user = self::user();

        if ($user === null) {
            Session::flash('error', 'Oturum süreniz dolmuş olabilir.');
            Response::redirect('/login');
        }

        if (($user['status'] ?? 'active') !== 'active') {
            self::logout();
            Session::flash('error', 'Hesabınız pasif durumda.');
            Response::redirect('/login');
        }

        return $user;
    }

    public static function requireAdmin(): array
    {
        $user = self::requireUser();

        if (($user['role'] ?? 'user') !== 'admin') {
            http_response_code(403);
            exit('Forbidden');
        }

        return $user;
    }

    public static function resolveApiIdentity(?string $token): ?array
    {
        if (!is_string($token) || $token === '') {
            return null;
        }

        $record = (new ApiTokenModel())->findByPlainText($token);

        if ($record === null) {
            return null;
        }

        return $record;
    }
}
