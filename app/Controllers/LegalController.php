<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Request;

final class LegalController extends Controller
{
    public function terms(Request $request): void
    {
        $user = Auth::user();
        $data = [
            'termsTitle' => (string) config('legal.terms_title', 'Kullanıcı Sözleşmesi'),
            'termsVersion' => (string) config('legal.terms_version', '1.0'),
            'termsEffectiveDate' => (string) config('legal.terms_effective_date', date('Y-m-d')),
        ];

        if ($user !== null) {
            $this->render('legal.terms', $data + [
                'csrf' => Csrf::token(),
                'user' => $user,
            ]);
            return;
        }

        $this->render('legal.terms', $data, 'layouts/guest');
    }
}
