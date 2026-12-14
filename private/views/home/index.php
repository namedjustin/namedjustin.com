<?php

declare(strict_types=1);

use App\DTO\HomeViewModel;
use App\Core\Format;

return static function (HomeViewModel $viewModel): void {
    ?>
    <main class="home">
        <h3><?= Format::escapeHtml($viewModel->content->intro) ?></h3>
        <hr>
        <?php foreach ($viewModel->content->projects as $project): ?>
            <div class="home-item">
                <h3>
                    <a href="<?= Format::escapeHtml($project->url) ?>">
                        <?= Format::escapeHtml($project->title) ?>
                    </a>
                </h3>
                <div class="description">
                    <?php foreach (explode("\n", str_replace("\r", '', $project->description)) as $paragraph): ?>
                        <?php if ($paragraph !== ''): ?>
                            <p><?= Format::escapeHtml($paragraph) ?></p>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <?php if ($project->sourceUrl !== ''): ?>
                    <a href="<?= Format::escapeHtml($project->sourceUrl) ?>">
                        <img class="github-icon" src="/assets/images/github/GitHub_Invertocat_Black.svg" alt="">
                        Source
                    </a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </main>
    <?php
};
