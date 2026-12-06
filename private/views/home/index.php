<?php

declare(strict_types=1);

use App\DTO\HomeViewModel;

return static function (HomeViewModel $viewModel): void {
    ?>
    <main class="home">
        <h3>I'm a software engineer. Here are my projects.</h3>
        <hr>
        <div class="home-item">
            <h3>
                <a href="https://namedjustin.com">namedjustin.com</a>
            </h3>
            <div class="description">
                <p>My personal website and portfolio.</p>
                <p>Built with PHP, MySQL (via PDO), HTML, and CSS.</p>
            </div>
            <a href="https://github.com/namedjustin/namedjustin.com">
                <img class="github-icon" src="/assets/images/github/GitHub_Invertocat_Black.svg">
                Source
            </a>
        </div>
        <div class="home-item">
            <h3>
                <a href="https://notes.namedjustin.com">notes.namedjustin.com</a>
            </h3>
            <div class="description">
                <p>An interactive sticky-note workspace.</p>
                <p>Built with Angular, TypeScript, HTML, and CSS.</p>
            </div>
            <a href="https://github.com/namedjustin/sticky-notes">
                <img class="github-icon" src="/assets/images/github/GitHub_Invertocat_Black.svg">
                Source
            </a>
        </div>
    </main>
    <?php
};
