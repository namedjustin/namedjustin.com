<?php

declare(strict_types=1);

use App\Core\Format;
use App\Core\Paths;
use App\DTO\BlogIndexViewModel;

return static function (BlogIndexViewModel $viewModel): void {
    ?>
    <main>
        <ul>
            <?php foreach ($viewModel->blogPostSummaries as $blogPostSummary): ?>
                <li>
                    <a href="<?= Paths::ROUTE_BLOG_POST ?>?id=<?= $blogPostSummary->id ?>&amp;page=<?= $viewModel->currentPage ?>">
                        <time datetime="<?= htmlspecialchars($blogPostSummary->postedAt) ?>">
                            <?= htmlspecialchars(Format::longDate($blogPostSummary->postedAt)) ?>
                        </time>
                        - <?= htmlspecialchars($blogPostSummary->title) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <div>
            <?php if ($viewModel->hasPreviousPage): ?>
                <a href="<?= Paths::ROUTE_BLOG ?>?page=<?= $viewModel->currentPage - 1 ?>">Previous Page</a>
            <?php else: ?>
                <button type="button" disabled>Previous Page</button>
            <?php endif; ?>

            <?php if ($viewModel->hasNextPage): ?>
                <a href="<?= Paths::ROUTE_BLOG ?>?page=<?= $viewModel->currentPage + 1 ?>">Next Page</a>
            <?php else: ?>
                <button type="button" disabled>Next Page</button>
            <?php endif; ?>
        </div>
    </main>
    <?php
};
