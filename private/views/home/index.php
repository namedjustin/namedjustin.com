<?php

declare(strict_types=1);

use App\DTO\HomeViewModel;

return static function (HomeViewModel $viewModel): void {
    ?>
    <main class="home">
        <p>Welcome. I'm a software developer. Here's what I do.</p>
        <p>Currently working on this website.</p>
    </main>
    <?php
};
