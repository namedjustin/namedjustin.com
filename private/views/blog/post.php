<?php

declare(strict_types=1);

use App\Core\Format;
use App\Core\Paths;
use App\DTO\BlogPostViewModel;

return static function (BlogPostViewModel $viewModel): void {
    ?>
    <main class= "blog">
        <div class="page-buttons-container">
            <a class="page-button" href="<?= Paths::ROUTE_BLOG ?>?page=<?= $viewModel->returnPage ?>">Return</a>
        </div>
        <article class="blog-posts-container">
            <div class="blog-post-container">
                <a class="blog-post-button with-content" href="<?= Paths::ROUTE_BLOG ?>?page=<?= $viewModel->returnPage ?>">
                    <p class="blog-post-title"><?= htmlspecialchars($viewModel->title) ?></p>
                    <span class="blog-post-separator">-</span>
                    <time class="blog-post-date" datetime="<?= htmlspecialchars($viewModel->postedAt) ?>">
                        <?= htmlspecialchars(Format::longDate($viewModel->postedAt)) ?>
                    </time>
                </a>
            </div>
            <div class="blog-post-content"><?= nl2br(htmlspecialchars($viewModel->content)) ?></div>
        </article>
    </main>
    <?php
};
