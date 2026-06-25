<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Request;
use App\Core\Session;
use App\Core\Validator;
use App\Models\EmailVerificationModel;
use App\Models\UserModel;
use App\Services\Mailer;
use App\Services\TokenService;

final class ProfileController extends Controller
{
    public function edit(): void
    {
        $user = Auth::requireUser();

        $this->render('profile.edit', [
            'csrf' => Csrf::token(),
            'user' => $user,
        ]);
    }

    public function update(Request $request): void
    {
        $this->requireCsrf($request);
        $user = Auth::requireUser();
        Session::flash('old', $request->all());

        $input = [
            'name' => trim((string) $request->input('name')),
            'email' => mb_strtolower(trim((string) $request->input('email'))),
        ];

        $errors = Validator::validate($input, [
            'name' => ['required', 'min:3'],
            'email' => ['required', 'email'],
        ]);

        $userModel = new UserModel();

        if ($userModel->existsWithEmailExcept($input['email'], (int) $user['id'])) {
            $errors['email'][] = 'Bu e-posta adresi başka bir hesapta kullanılıyor.';
        }

        if ($errors !== []) {
            Session::flash('errors', $errors);
            $this->redirect('/profile');
        }

        $oldEmail = mb_strtolower((string) ($user['email'] ?? ''));
        $emailChanged = $oldEmail !== $input['email'];
        $emailVerifiedAt = $user['email_verified_at'] ?? null;

        if ($emailChanged && ($user['role'] ?? 'user') !== 'admin') {
            $emailVerifiedAt = null;
        }

        $userModel->updateProfile((int) $user['id'], [
            'name' => $input['name'],
            'email' => $input['email'],
            'email_verified_at' => $emailVerifiedAt,
        ]);

        if ($emailChanged && ($user['role'] ?? 'user') !== 'admin') {
            $token = (new TokenService())->randomToken();
            (new EmailVerificationModel())->create((int) $user['id'], $token);

            (new Mailer())->send(
                $input['email'],
                'E-posta doğrulama',
                'Yeni e-posta adresinizi doğrulamak için bağlantı: <a href="' . route_url('/verify-email/' . $token) . '">Doğrula</a>'
            );

            Session::flash('success', 'Profil güncellendi. Yeni e-posta adresiniz için doğrulama bağlantısı gönderildi.');
            $this->redirect('/profile');
        }

        Session::flash('success', 'Profil bilgileriniz güncellendi.');
        $this->redirect('/profile');
    }

    public function password(): void
    {
        $user = Auth::requireUser();

        $this->render('profile.password', [
            'csrf' => Csrf::token(),
            'user' => $user,
        ]);
    }

    public function updatePassword(Request $request): void
    {
        $this->requireCsrf($request);
        $user = Auth::requireUser();

        $errors = Validator::validate($request->all(), [
            'current_password' => ['required', 'min:6'],
            'password' => ['required', 'min:6'],
            'password_confirmation' => ['required', 'min:6'],
        ]);

        if (!password_verify((string) $request->input('current_password'), (string) $user['password_hash'])) {
            $errors['current_password'][] = 'Mevcut şifre hatalı.';
        }

        if ((string) $request->input('password') !== (string) $request->input('password_confirmation')) {
            $errors['password_confirmation'][] = 'Yeni şifre tekrarı eşleşmiyor.';
        }

        if ((string) $request->input('current_password') === (string) $request->input('password')) {
            $errors['password'][] = 'Yeni şifre mevcut şifreden farklı olmalıdır.';
        }

        if ($errors !== []) {
            Session::flash('errors', $errors);
            $this->redirect('/profile/password');
        }

        (new UserModel())->updatePassword(
            (int) $user['id'],
            password_hash((string) $request->input('password'), PASSWORD_DEFAULT)
        );

        Session::flash('success', 'Şifreniz güncellendi.');
        $this->redirect('/profile/password');
    }
}
