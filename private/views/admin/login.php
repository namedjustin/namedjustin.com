<?php

declare(strict_types=1);

use App\Core\Paths;
use App\DTO\LoginViewModel;

return static function (LoginViewModel $viewModel): void {
    ?>
    <main class="login">
        <form action="<?= Paths::ROUTE_LOGIN ?>" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($viewModel->csrfToken) ?>">
            
            <div class="password-container">
                <label for="password">Password:</label>
                <div class="password-field">
                    <input type="password" name="password" id="password" required>
                    <?php if ($viewModel->error !== null): ?>
                        <p class="error" role="alert"><?= htmlspecialchars($viewModel->error, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>   
                </div>
                <button type="submit">Login</button>
            </div>
        </form>
    </main>
    <?php
};
