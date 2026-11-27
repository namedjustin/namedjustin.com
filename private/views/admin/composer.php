<?php

declare(strict_types=1);

use App\DTO\ComposerViewModel;

return static function (ComposerViewModel $viewModel): void {
    ?>
    <main>
        <?php if ($viewModel->error !== null): ?>
            <p class="error"><?= htmlspecialchars($viewModel->error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <form action="" method="POST" class="composer">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($viewModel->csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <label>
                Title
                <input type="text" name="title" value="<?= htmlspecialchars($viewModel->blogPost?->title ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </label>
            <label>
                Date
                <input type="date" name="posted_at" value="<?= htmlspecialchars($viewModel->blogPost?->postedAt ?? date('Y-m-d'), ENT_QUOTES, 'UTF-8') ?>" required>
            </label>
            <label class="content-container">
                Content
                <textarea name="content"><?= htmlspecialchars($viewModel->blogPost?->content ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
            </label>
            <button type="submit">Submit</button>
        </form>
    </main>
    <?php
};
