<?php

declare(strict_types=1);

use App\Core\Format;
use App\Core\Paths;
use App\DTO\BlogPostViewModel;

return static function (BlogPostViewModel $viewModel): void {
    ?>
    <main>
        <article>
            <h1>
                <time datetime="<?= htmlspecialchars($viewModel->postedAt) ?>">
                    <?= htmlspecialchars(Format::longDate($viewModel->postedAt)) ?>
                </time>
                - <?= htmlspecialchars($viewModel->title) ?>
            </h1>

            <div><?= nl2br(htmlspecialchars($viewModel->content)) ?></div>
        </article>

        <a href="<?= Paths::ROUTE_BLOG ?>?page=<?= $viewModel->returnPage ?>">Return</a>
    </main>
    <?php
};
