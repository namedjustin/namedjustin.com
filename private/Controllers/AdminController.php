<?php

namespace NamedJustin\Controllers;

use NamedJustin\Core\ViewContext;
use NamedJustin\Models\LoginModel;
use NamedJustin\Enums\LoginResult;
use PDO;
use RuntimeException;

class AdminController extends BaseController
{
    private LoginModel $loginModel;

    public function __construct(ViewContext $context, PDO $db)
    {
        parent::__construct($context);

        $this->loginModel = new LoginModel($db);
    }

    public function handleRequest(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = $_POST['password'] ?? '';

            $loginResult = $this->loginModel->verifyCredentials($password);

            switch ($loginResult) {
                case LoginResult::Locked:
                    $error = 'Locked, try again later.';
                    $this->renderView('admin/index', ['error' => $error]);
                    return;
                case LoginResult::IncorrectPassword:
                    $error = 'Incorrect password.';
                    $this->renderView('admin/index', ['error' => $error]);
                    return;
                case LoginResult::Success:
                    session_regenerate_id(true);
                    $_SESSION['loggedIn'] = true;

                    header('Location: /admin/composer');
                    exit;
                default:
                    throw new RuntimeException('Unexpected login result.');
            }
        }
        if (!($_SESSION['loggedIn'] ?? false)) {
            $this->renderView('admin/index');
            return;
        }
        $this->renderView('admin/composer');
    }
}
