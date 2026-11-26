<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Session;
use App\Core\ViewRenderer;
use App\DTO\ComposerViewModel;
use App\DTO\LoginViewModel;
use App\Enums\LoginResult;
use App\Models\BlogPostModel;
use App\Models\LoginModel;
use Override;
use RuntimeException;

final readonly class AdminController extends BaseController
{
    public function __construct(
        private ViewRenderer $viewRenderer,
        private BlogPostModel $blogPostModel,
        private LoginModel $loginModel,
        private Session $session,
    ) {}

    #[Override]
    protected function actions(): array
    {
        return [
            'dashboard' => [
                'GET' => $this->displayDashboard(...),
            ],
            'composer' => [
                'GET' => $this->displayComposer(...),
                'POST' => $this->saveBlogPost(...),
            ],
            'deletePost' => [
                'POST' => $this->deleteBlogPost(...),
            ],
            'login' => [
                'GET' => $this->displayLogin(...),
                'POST' => $this->authenticate(...),
            ],
        ];
    }

    private function displayDashboard(bool $sendBody): void
    {
        $this->requireAuth();
        // Not ready yet (no view to display)
    }

    private function displayComposer(bool $sendBody): void
    {
        $this->requireAuth();

        if ($sendBody) {
            $this->viewRenderer->render(
                'admin/composer',
                // The ComposerViewData params should be related to the blog post.
                // If it's a new blog post, there shouldn't really be any params.
                // If it's an existing blog post, the params should be the title, date, and content of it.
                // I could create a BlogPostViewModel and pass that instead of the three params.
                // Plus, this needs a csrfToken.
                new ComposerViewModel(null, null, null),
            );
        }
    }

    private function saveBlogPost(): void
    {
        $this->requireAuth();
        // Not ready yet (did not create BlogPostModel yet)
    }

    private function deleteBlogPost(): void
    {
        $this->requireAuth();
        // Not ready yet (did not create BlogPostModel yet)
    }

    private function displayLogin(bool $sendBody): void
    {
        if ($this->session->getBool('logged_in')) {
            header('Location: /admin', true, 303);
            exit;
        }

        $csrfToken = $this->session->getCsrfToken();

        if ($sendBody) {
            $error = $this->session->flashString('login_error');

            $this->viewRenderer->render(
                'admin/login',
                new LoginViewModel(
                    $csrfToken,
                    $error,
                ),
            );
        }
    }

    private function authenticate(): void
    {
        $submittedToken = filter_input(INPUT_POST, 'csrf_token');
        $submittedToken = is_string($submittedToken) ? $submittedToken : null;
        if (!$this->session->verifyCsrfToken($submittedToken)) {
            throw new RuntimeException('CSRF token mismatch.');
        }

        $password = filter_input(INPUT_POST, 'password');
        $password = is_string($password) ? $password : '';

        $loginResult = $this->loginModel->verifyCredentials($password);

        match ($loginResult) {
            LoginResult::Locked => $this->onLoginFailed('Locked, try again later.'),
            LoginResult::IncorrectPassword => $this->onLoginFailed('Incorrect password.'),
            LoginResult::Success => $this->onLoginSuccess(),
        };
    }

    private function requireAuth(): void
    {
        if (!$this->session->getBool('logged_in')) {
            header('Location: /admin/login', true, 303);
            exit;
        }
    }

    private function onLoginFailed(string $error): never
    {
        $this->session->set('login_error', $error);
        header('Location: /admin/login', true, 303);
        exit;
    }

    private function onLoginSuccess(): never
    {
        $this->session->regenerateId();
        $this->session->rotateCsrfToken();
        $this->session->set('logged_in', true);

        header('Location: /admin', true, 303);
        exit;
    }
}
