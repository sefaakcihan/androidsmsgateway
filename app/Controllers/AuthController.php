<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\Request;
use App\Core\Session;
use App\Core\Validator;
use App\Models\EmailVerificationModel;
use App\Models\PasswordResetModel;
use App\Models\UserAgreementAcceptanceModel;
use App\Models\UserModel;
use App\Services\Mailer;
use App\Services\TokenService;

final class AuthController extends Controller
{
    public function showLogin(): void
    {
        $this->render('auth.login', ['csrf' => Csrf::token()], 'layouts/guest');
    }

    public function login(Request $request): void
    {
        $this->requireCsrf($request);
        Session::flash('old', $request->all());

        $errors = Validator::validate($request->all(), [
            'email' => ['required', 'email'],
            'password' => ['required', 'min:6'],
        ]);

        if ($errors !== []) {
            Session::flash('errors', $errors);
            $this->redirect('/login');
        }

        $user = (new UserModel())->findByEmail((string) $request->input('email'));

        if ($user === null || !password_verify((string) $request->input('password'), (string) $user['password_hash'])) {
            Session::flash('error', 'E-posta veya parola hatalı.');
            $this->redirect('/login');
        }

        if (($user['status'] ?? '') !== 'active') {
            Session::flash('error', 'Hesabınız askıya alınmış.');
            $this->redirect('/login');
        }

        if (($user['role'] ?? 'user') !== 'admin' && empty($user['email_verified_at'])) {
            Session::flash('error', 'Giriş için önce e-posta adresinizi doğrulamanız gerekiyor.');
            $this->redirect('/login');
        }

        Auth::login((int) $user['id']);
        $this->redirect('/');
    }

    public function showRegister(): void
    {
        $this->render('auth.register', ['csrf' => Csrf::token()], 'layouts/guest');
    }

    public function register(Request $request): void
    {
        $this->requireCsrf($request);
        Session::flash('old', $request->all());

        $errors = Validator::validate($request->all(), [
            'name' => ['required', 'min:3'],
            'email' => ['required', 'email'],
            'password' => ['required', 'min:6'],
        ]);

        if ((string) $request->input('password') !== (string) $request->input('password_confirmation')) {
            $errors['password_confirmation'][] = 'Parola tekrarı eşleşmiyor.';
        }

        if ((string) $request->input('accept_terms') !== '1') {
            $errors['accept_terms'][] = 'Kullanıcı sözleşmesini kabul etmelisiniz.';
        }

        $userModel = new UserModel();

        if ($userModel->findByEmail((string) $request->input('email')) !== null) {
            $errors['email'][] = 'Bu e-posta adresi zaten kayıtlı.';
        }

        if ($errors !== []) {
            Session::flash('errors', $errors);
            $this->redirect('/register');
        }

        $userId = $userModel->create([
            'name' => trim((string) $request->input('name')),
            'email' => mb_strtolower((string) $request->input('email')),
            'password_hash' => password_hash((string) $request->input('password'), PASSWORD_DEFAULT),
        ]);

        (new UserAgreementAcceptanceModel())->create([
            'user_id' => $userId,
            'document_key' => 'user_terms',
            'document_version' => (string) config('legal.terms_version', '1.0'),
            'accepted_at' => date('Y-m-d H:i:s'),
            'ip_address' => $request->ip(),
            'user_agent' => mb_substr($request->userAgent(), 0, 255),
        ]);

        $token = (new TokenService())->randomToken();
        (new EmailVerificationModel())->create($userId, $token);

        (new Mailer())->send(
            (string) $request->input('email'),
            'E-posta doğrulama',
            'Hesabınızı doğrulamak için bağlantı: <a href="' . route_url('/verify-email/' . $token) . '">Doğrula</a>'
        );

        Session::flash('success', 'Kayıt tamamlandı. Doğrulama bağlantısı e-posta adresinize gönderildi.');
        $this->redirect('/login');
    }

    public function showForgot(): void
    {
        $this->render('auth.forgot-password', ['csrf' => Csrf::token()], 'layouts/guest');
    }

    public function sendResetLink(Request $request): void
    {
        $this->requireCsrf($request);
        $user = (new UserModel())->findByEmail((string) $request->input('email'));

        if ($user !== null) {
            $token = (new TokenService())->randomToken();
            (new PasswordResetModel())->create((int) $user['id'], $token);
            (new Mailer())->send(
                (string) $user['email'],
                'Parola sıfırlama',
                'Parolanızı sıfırlamak için bağlantı: <a href="' . route_url('/reset-password/' . $token) . '">Sıfırla</a>'
            );
        }

        Session::flash('success', 'Eğer hesap mevcutsa parola sıfırlama bağlantısı gönderildi.');
        $this->redirect('/login');
    }

    public function showReset(Request $request, string $token): void
    {
        $this->render('auth.reset-password', [
            'csrf' => Csrf::token(),
            'token' => $token,
        ], 'layouts/guest');
    }

    public function reset(Request $request): void
    {
        $this->requireCsrf($request);
        $record = (new PasswordResetModel())->findActive((string) $request->input('token'));

        if ($record === null) {
            Session::flash('error', 'Sıfırlama bağlantısı geçersiz veya süresi dolmuş.');
            $this->redirect('/login');
        }

        if ((string) $request->input('password') !== (string) $request->input('password_confirmation')) {
            Session::flash('error', 'Parola tekrarı eşleşmiyor.');
            $this->redirect('/reset-password/' . $request->input('token'));
        }

        $statement = Database::connection()->prepare(
            'UPDATE users SET password_hash = :password_hash, updated_at = NOW() WHERE id = :id'
        );
        $statement->execute([
            'password_hash' => password_hash((string) $request->input('password'), PASSWORD_DEFAULT),
            'id' => $record['user_id'],
        ]);

        (new PasswordResetModel())->consume((int) $record['id']);
        Session::flash('success', 'Parolanız güncellendi.');
        $this->redirect('/login');
    }

    public function verify(Request $request, string $token): void
    {
        $record = (new EmailVerificationModel())->findActive($token);

        if ($record === null) {
            Session::flash('error', 'Doğrulama bağlantısı geçersiz veya kullanılmış.');
            $this->redirect('/login');
        }

        (new UserModel())->markEmailVerified((int) $record['user_id']);
        (new EmailVerificationModel())->consume((int) $record['id']);

        Session::flash('success', 'E-posta adresiniz doğrulandı.');
        $this->redirect('/login');
    }

    public function logout(Request $request): void
    {
        $this->requireCsrf($request);
        Auth::logout();
        Session::flash('success', 'Oturum kapatıldı.');
        $this->redirect('/login');
    }
}
