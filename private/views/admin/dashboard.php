<?php

declare(strict_types=1);

use App\Core\Paths;
use App\DTO\DashboardViewModel;

return static function (DashboardViewModel $viewModel): void {
    ?>
    <main>
        <form>
            <ul>
                <?php foreach ($viewModel->blogPostSummaries as $blogPostSummary): ?>
                    <li>
                        <label>
                            <input type="radio" name="id" value="<?= $blogPostSummary->id ?>" required>
                            <span><?= htmlspecialchars($blogPostSummary->title) ?></span>
                            <time><?= htmlspecialchars($blogPostSummary->postedAt) ?></time>
                        </label>
                    </li>
                <?php endforeach; ?>
            </ul>
            <aside>
                <div>
                    <a href="<?= Paths::ROUTE_NEW_POST ?>">New Post</a>
                    <button
                        type="submit"
                        formaction="<?= Paths::ROUTE_EDIT_POST ?>"
                        formmethod="GET"
                    >
                        Edit Post
                    </button>
                    <button
                        type="submit"
                        name="csrf_token"
                        value="<?= htmlspecialchars($viewModel->csrfToken) ?>"
                        formaction="<?= Paths::ROUTE_DELETE_POST ?>"
                        formmethod="POST"
                    >
                        Delete Post
                    </button>
                </div>
                <div>
                    <?php if ($viewModel->hasPreviousPage): ?>
                        <a href="<?= Paths::ROUTE_ADMIN ?>?page=<?= $viewModel->currentPage - 1 ?>">Previous Page</a>
                    <?php else: ?>
                        <button type="button" disabled>Previous Page</button>
                    <?php endif; ?>

                    <?php if ($viewModel->hasNextPage): ?>
                        <a href="<?= Paths::ROUTE_ADMIN ?>?page=<?= $viewModel->currentPage + 1 ?>">Next Page</a>
                    <?php else: ?>
                        <button type="button" disabled>Next Page</button>
                    <?php endif; ?>
                </div>
            </aside>
        </form>
    </main>
    <?php
};
