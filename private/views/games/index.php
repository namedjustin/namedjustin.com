<?php

declare(strict_types=1);

use App\DTO\GamesViewModel;

return static function (GamesViewModel $viewModel): void {
    ?>
    <main class="games">
        <div class="game-item">
            <a href="https://store.steampowered.com/app/3087590/ff_link/">
                <img src="/assets/images/fflink/banner_small.png">
            </a>
            <p class="description">Abstract puzzle game about creating links between nodes through colored arms sticking out of the nodes. 75 handcrafted levels. Each level has unique solution.</p>
        </div>
    </main>
    <?php
};
