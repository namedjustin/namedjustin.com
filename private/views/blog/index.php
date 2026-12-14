<?php

declare(strict_types=1);

use App\Core\Format;
use App\Core\Paths;
use App\DTO\BlogIndexViewModel;

return static function (BlogIndexViewModel $viewModel): void {
    ?>
    <main class= "blog">
        <div class="page-buttons-container">
            <?php if ($viewModel->hasPreviousPage): ?>
                <a class="page-button" href="<?= Paths::ROUTE_BLOG ?>?page=<?= $viewModel->currentPage - 1 ?>">Previous Page</a>
            <?php else: ?>
                <span class="page-button disabled" >Previous Page</span>
            <?php endif; ?>

            <?php if ($viewModel->hasNextPage): ?>
                <a class="page-button" href="<?= Paths::ROUTE_BLOG ?>?page=<?= $viewModel->currentPage + 1 ?>">Next Page</a>
            <?php else: ?>
                <span class="page-button disabled" >Next Page</span>
            <?php endif; ?>
        </div>

        <ul class="blog-posts-container">
            <?php foreach ($viewModel->blogPostSummaries as $blogPostSummary): ?>
                <li class="blog-post-container">
                    <a class="blog-post-button" href="<?= Paths::ROUTE_BLOG_POST ?>?id=<?= $blogPostSummary->id ?>&amp;page=<?= $viewModel->currentPage ?>">
                        <p class="blog-post-title"><?= Format::escapeHtml($blogPostSummary->title) ?></p>
                        <span class="blog-post-separator">-</span>
                        <time class="blog-post-date" datetime="<?= Format::escapeHtml($blogPostSummary->postedAt) ?>">
                            <?= Format::escapeHtml(Format::longDate($blogPostSummary->postedAt)) ?>
                        </time>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </main>
    <?php
};
