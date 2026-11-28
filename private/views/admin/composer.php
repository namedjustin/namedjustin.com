<?php

declare(strict_types=1);

use App\DTO\ComposerViewModel;

return static function (ComposerViewModel $viewModel): void {
    ?>
    <main class="composer">
        <?php if ($viewModel->error !== null): ?>
            <p class="error"><?= htmlspecialchars($viewModel->error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <form action="" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($viewModel->csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            
            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="<?= htmlspecialchars($viewModel->blogPost?->title ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            
            <label for="posted_at">Date</label>
            <input type="date" id="posted_at" name="posted_at" value="<?= htmlspecialchars($viewModel->blogPost?->postedAt ?? date('Y-m-d'), ENT_QUOTES, 'UTF-8') ?>" required>
            
            <label for="content">Content</label>
            <textarea id="content" name="content"><?= htmlspecialchars($viewModel->blogPost?->content ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
            <button type="submit">Submit</button>
        </form>
    </main>
    <?php
};
