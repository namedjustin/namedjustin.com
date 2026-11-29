<?php

declare(strict_types=1);

use App\DTO\HomeViewModel;

return static function (HomeViewModel $viewModel): void {
    ?>
    <main class="home">
        <h3>I'm a software developer. Here are my projects.</h3>
        <hr>
        <div class="home-item">
            <h3>NamedJustin.com</h3>
            <div class="description">
                <p>My personal website and portfolio.</p>
                <p>Built with PHP, MySQL (via PDO), HTML, and CSS.</p>
            </div>
        </div>
    </main>
    <?php
};
