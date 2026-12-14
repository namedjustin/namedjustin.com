<?php

declare(strict_types=1);

use App\DTO\ComposerViewModel;
use App\Core\Format;

return static function (ComposerViewModel $viewModel): void {
    ?>
    <main class="composer">
        <?php if ($viewModel->error !== null): ?>
            <p class="error"><?= Format::escapeHtml($viewModel->error) ?></p>
        <?php endif; ?>
        <form action="" method="POST">
            <input type="hidden" name="csrf_token" value="<?= Format::escapeHtml($viewModel->csrfToken) ?>">
            
            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="<?= Format::escapeHtml($viewModel->blogPost?->title ?? '') ?>" required>
            
            <label for="posted_at">Date</label>
            <input type="date" id="posted_at" name="posted_at" value="<?= Format::escapeHtml($viewModel->blogPost?->postedAt ?? date('Y-m-d')) ?>" required>
            
            <label for="content">Content</label>
            <textarea id="content" name="content"><?= Format::escapeHtml($viewModel->blogPost?->content ?? '') ?></textarea>
            <button type="submit">Submit</button>
        </form>
    </main>
    <?php
};
