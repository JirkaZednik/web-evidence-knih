<?php

declare(strict_types=1);

namespace App\Controller;

use App\Http\Response;
use App\Http\Session;
use App\Security\Auth;
use App\View\View;

/**
 * Administrator login and logout. CSRF tokens are checked centrally in public/index.php.
 */
final class AuthController
{
    public function __construct(
        private readonly Auth $auth,
        private readonly Session $session,
        private readonly View $view,
    ) {
    }

    public function showLogin(): string
    {
        if ($this->auth->isLoggedIn()) {
            Response::redirect('/admin');
        }

        return $this->renderLogin(notice: $this->session->pullFlash('notice'));
    }

    public function login(): string
    {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($this->auth->login($username, $password)) {
            Response::redirect('/admin');
        }

        http_response_code(422);

        return $this->renderLogin(error: 'Nesprávné uživatelské jméno nebo heslo.', username: $username);
    }

    public function logout(): never
    {
        $this->auth->logout();
        $this->session->flash('notice', 'Byli jste odhlášeni.');

        Response::redirect('/admin/prihlaseni');
    }

    private function renderLogin(?string $error = null, ?string $notice = null, string $username = ''): string
    {
        return $this->view->partial('admin/login', [
            'title' => 'Přihlášení',
            'error' => $error,
            'notice' => $notice,
            'username' => $username,
        ]);
    }
}
