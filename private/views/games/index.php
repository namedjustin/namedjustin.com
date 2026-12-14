<?php

declare(strict_types=1);

use App\DTO\GamesViewModel;
use App\Core\Format;

return static function (GamesViewModel $viewModel): void {
    ?>
    <main class="games">
        <?php foreach ($viewModel->content->games as $game): ?>
            <div class="game-item">
                <a href="<?= Format::escapeHtml($game->url) ?>">
                    <img src="<?= Format::escapeHtml($game->image) ?>" alt="">
                </a>
                <p class="description"><?= Format::escapeHtml($game->description) ?></p>
            </div>
        <?php endforeach; ?>
    </main>
    <?php
};
