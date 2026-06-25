<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function render(string $view, array $data = [], string $layout = 'layouts/app'): void
    {
        View::render($view, $data, $layout);
    }

    protected function redirect(string $path): void
    {
        Response::redirect($path);
    }

    protected function json(array $payload, int $status = 200): void
    {
        Response::json($payload, $status);
    }

    protected function requireCsrf(Request $request): void
    {
        if (!Csrf::validate((string) $request->input('_token', ''))) {
            Session::flash('error', 'Güvenlik doğrulaması başarısız oldu.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? '/');
        }
    }
}
