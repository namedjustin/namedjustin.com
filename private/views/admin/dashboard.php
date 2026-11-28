<?php

declare(strict_types=1);

use App\Core\Paths;
use App\DTO\DashboardViewModel;

return static function (DashboardViewModel $viewModel): void {
    ?>
    <main class="dashboard">
        <?php if ($viewModel->error !== null): ?>
            <p class="error"><?= htmlspecialchars($viewModel->error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <form>
            <ul class="admin-blog-summaries">
                <?php foreach ($viewModel->blogPostSummaries as $blogPostSummary): ?>
                    <li>
                        <label>
                            <input type="radio" name="id" value="<?= $blogPostSummary->id ?>" required>
                            <time><?= htmlspecialchars($blogPostSummary->postedAt) ?>: </time>
                            <span><?= htmlspecialchars($blogPostSummary->title) ?></span>
                        </label>
                    </li>
                <?php endforeach; ?>
            </ul>
            <aside class="admin-controls">
                <div class="post-buttons-container">
                    <a class="page-button" href="<?= Paths::ROUTE_NEW_POST ?>">New Post</a>
                    <button
                        type="submit"
                        class="page-button"
                        formaction="<?= Paths::ROUTE_EDIT_POST ?>"
                        formmethod="GET"
                    >
                        Edit Post
                    </button>
                    <button
                        type="submit"
                        class="page-button"
                        name="csrf_token"
                        value="<?= htmlspecialchars($viewModel->csrfToken) ?>"
                        formaction="<?= Paths::ROUTE_DELETE_POST ?>"
                        formmethod="POST"
                    >
                        Delete Post
                    </button>
                </div>
                <div class="post-buttons-container">
                    <?php if ($viewModel->hasPreviousPage): ?>
                        <a class="page-button" href="<?= Paths::ROUTE_ADMIN ?>?page=<?= $viewModel->currentPage - 1 ?>">Previous Page</a>
                    <?php else: ?>
                        <button class="page-button" type="button" disabled>Previous Page</button>
                    <?php endif; ?>

                    <?php if ($viewModel->hasNextPage): ?>
                        <a class="page-button" href="<?= Paths::ROUTE_ADMIN ?>?page=<?= $viewModel->currentPage + 1 ?>">Next Page</a>
                    <?php else: ?>
                        <button class="page-button" type="button" disabled>Next Page</button>
                    <?php endif; ?>
                </div>
            </aside>
        </form>
    </main>
    <?php
};
