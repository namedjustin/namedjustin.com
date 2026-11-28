<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\Paths;
use App\Core\Session;
use App\Core\ViewRenderer;
use App\DTO\BlogPost;
use App\DTO\ComposerViewModel;
use App\DTO\DashboardViewModel;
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
            'newPost' => [
                'GET' => $this->displayNewPost(...),
                'POST' => $this->insertPost(...),
            ],
            'editPost' => [
                'GET' => $this->displayEditPost(...),
                'POST' => $this->updatePost(...),
            ],
            'deletePost' => [
                'POST' => $this->deletePost(...),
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

        $rawPage = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
        $currentPage = is_int($rawPage) && $rawPage > 0 ? $rawPage : 1;

        $totalPosts = $this->blogPostModel->fetchPostCount();
        $totalPages = max(1, (int) ceil($totalPosts / BlogPostModel::POSTS_PER_PAGE));
        $currentPage = (int) min($currentPage, $totalPages);

        $posts = $this->blogPostModel->fetchBlogPostSummaries($currentPage);

        if ($sendBody) {
            $error = $this->session->flashString('dashboard_error');

            $this->viewRenderer->render(
                'admin/dashboard',
                new DashboardViewModel(
                    csrfToken: $this->session->getCsrfToken(),
                    blogPostSummaries: $posts,
                    currentPage: $currentPage,
                    hasPreviousPage: $currentPage > 1,
                    hasNextPage: $currentPage < $totalPages,
                    error: $error,
                ),
            );
        }
    }

    private function displayNewPost(bool $sendBody): void
    {
        $this->requireAuth();
        $this->displayComposer($sendBody);
    }

    private function displayEditPost(bool $sendBody): void
    {
        $this->requireAuth();

        $rawId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $rawId = $this->validateRawId($rawId);

        $post = $this->blogPostModel->fetchBlogPostById($rawId);
        if ($post === null) {
            $this->session->set('dashboard_error', 'The selected blog post no longer exists.');
            header('Location: ' . Paths::ROUTE_ADMIN, true, 303);
            exit;
        }

        $this->displayComposer($sendBody, $post);
    }

    private function displayComposer(bool $sendBody, ?BlogPost $post = null): void
    {
        if ($sendBody) {
            $error = $this->session->flashString('composer_error');

            $this->viewRenderer->render(
                'admin/composer',
                new ComposerViewModel(
                    $this->session->getCsrfToken(),
                    $post,
                    $error,
                ),
            );
        }
    }

    private function insertPost(): void
    {
        $this->requireAuth();
        $this->requireCsrf();

        [$title, $postedAt, $content] = $this->readPostInput(Paths::ROUTE_NEW_POST);

        $result = $this->blogPostModel->insertBlogPost($title, $postedAt, $content);

        if ($result === Database::ERROR_DUPLICATE_ENTRY) {
            $this->session->set('composer_error', 'A blog post already exists for that date.');
            header('Location: ' . Paths::ROUTE_NEW_POST, true, 303);
            exit;
        }

        header('Location: ' . Paths::ROUTE_ADMIN, true, 303);
        exit;
    }

    private function updatePost(): void
    {
        $this->requireAuth();
        $this->requireCsrf();

        $rawId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $rawId = $this->validateRawId($rawId);

        $editUrl = Paths::ROUTE_EDIT_POST . '?id=' . $rawId;
        [$title, $postedAt, $content] = $this->readPostInput($editUrl);

        $result = $this->blogPostModel->updateBlogPost($rawId, $title, $postedAt, $content);

        if ($result === Database::ERROR_DUPLICATE_ENTRY) {
            $this->session->set('composer_error', 'A blog post already exists for that date.');
            header('Location: ' . $editUrl, true, 303);
            exit;
        }

        header('Location: ' . Paths::ROUTE_ADMIN, true, 303);
        exit;
    }

    private function deletePost(): void
    {
        $this->requireAuth();
        $this->requireCsrf();

        $rawId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $rawId = $this->validateRawId($rawId);

        $this->blogPostModel->deleteBlogPost($rawId);

        header('Location: ' . Paths::ROUTE_ADMIN, true, 303);
        exit;
    }

    private function displayLogin(bool $sendBody): void
    {
        if ($this->session->getBool('logged_in')) {
            header('Location: ' . Paths::ROUTE_ADMIN, true, 303);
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
        $this->requireCsrf();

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
            header('Location: ' . Paths::ROUTE_LOGIN, true, 303);
            exit;
        }
    }

    private function requireCsrf(): void
    {
        $submittedToken = filter_input(INPUT_POST, 'csrf_token');
        $submittedToken = is_string($submittedToken) ? $submittedToken : null;
        if (!$this->session->verifyCsrfToken($submittedToken)) {
            throw new RuntimeException('CSRF token mismatch.');
        }
    }

    private function onLoginFailed(string $error): never
    {
        $this->session->set('login_error', $error);
        header('Location: ' . Paths::ROUTE_LOGIN, true, 303);
        exit;
    }

    private function onLoginSuccess(): never
    {
        $this->session->regenerateId();
        $this->session->rotateCsrfToken();
        $this->session->set('logged_in', true);

        header('Location: ' . Paths::ROUTE_ADMIN, true, 303);
        exit;
    }

    /**
     * @return array{string, string, string}
     */
    private function readPostInput(string $redirectUrl): array
    {
        $title = filter_input(INPUT_POST, 'title');
        $postedAt = filter_input(INPUT_POST, 'posted_at');
        $content = filter_input(INPUT_POST, 'content');

        $title = is_string($title) ? trim($title) : '';
        $postedAt = is_string($postedAt) ? trim($postedAt) : '';
        $content = is_string($content) ? trim($content) : '';

        if ($title === '' || $postedAt === '' || $content === '') {
            $this->session->set('composer_error', 'Title, date, and content cannot be empty.');
            header('Location: ' . $redirectUrl, true, 303);
            exit;
        }

        return [$title, $postedAt, $content];
    }

    private function validateRawId(mixed $rawId): int
    {
        if (!is_int($rawId) || $rawId <= 0) {
            http_response_code(400);
            exit;
        }
        return $rawId;
    }
}
