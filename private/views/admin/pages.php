<?php

declare(strict_types=1);

use App\Core\Paths;
use App\Core\Format;
use App\DTO\SitePagesViewModel;

return static function (SitePagesViewModel $viewModel): void {
    ?>
    <main class="site-pages-editor">
        <h2>Edit Home &amp; Games Pages</h2>
        <p><a href="<?= Paths::ROUTE_ADMIN ?>">Back to dashboard</a></p>
        <?php if ($viewModel->error !== null): ?>
            <p class="error"><?= Format::escapeHtml($viewModel->error) ?></p>
        <?php endif; ?>
        <?php if ($viewModel->success !== null): ?>
            <p class="success"><?= Format::escapeHtml($viewModel->success) ?></p>
        <?php endif; ?>

        <form action="<?= Paths::ROUTE_EDIT_PAGES ?>" method="POST">
            <input type="hidden" name="csrf_token" value="<?= Format::escapeHtml($viewModel->csrfToken) ?>">
            <section>
                <h3>Home page</h3>
                <label for="home-intro">Introduction</label>
                <input
                    id="home-intro"
                    name="home_intro"
                    type="text"
                    maxlength="500"
                    value="<?= Format::escapeHtml($viewModel->home->intro) ?>"
                    required
                >

                <h4>Projects</h4>
                <div class="page-entry-list" data-next-index="<?= count($viewModel->home->projects) ?>" data-template="home-project-template">
                    <?php foreach ($viewModel->home->projects as $index => $project): ?>
                        <fieldset class="page-entry">
                            <legend>Project</legend>
                            <button class="remove-entry" type="button">Remove project</button>
                            <label>Title
                                <input name="home_projects[<?= $index ?>][title]" type="text" maxlength="255" value="<?= Format::escapeHtml($project->title) ?>" required>
                            </label>
                            <label>Link URL
                                <input name="home_projects[<?= $index ?>][url]" type="url" value="<?= Format::escapeHtml($project->url) ?>" required>
                            </label>
                            <label>Description (one paragraph per line)
                                <textarea name="home_projects[<?= $index ?>][description]" maxlength="5000" required><?= Format::escapeHtml($project->description) ?></textarea>
                            </label>
                            <label>Source URL (optional)
                                <input name="home_projects[<?= $index ?>][source_url]" type="url" value="<?= Format::escapeHtml($project->sourceUrl) ?>">
                            </label>
                        </fieldset>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="add-entry" data-target="home-projects">Add project</button>
            </section>

            <section>
                <h3>Games page</h3>
                <div class="page-entry-list" data-next-index="<?= count($viewModel->games->games) ?>" data-template="game-template">
                    <?php foreach ($viewModel->games->games as $index => $game): ?>
                        <fieldset class="page-entry">
                            <legend>Game</legend>
                            <button class="remove-entry" type="button">Remove game</button>
                            <label>Link URL
                                <input name="games[<?= $index ?>][url]" type="url" value="<?= Format::escapeHtml($game->url) ?>" required>
                            </label>
                            <label>Image path or URL
                                <input name="games[<?= $index ?>][image]" type="text" value="<?= Format::escapeHtml($game->image) ?>" required>
                            </label>
                            <label>Description
                                <textarea name="games[<?= $index ?>][description]" maxlength="5000" required><?= Format::escapeHtml($game->description) ?></textarea>
                            </label>
                        </fieldset>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="add-entry" data-target="games">Add game</button>
            </section>

            <button type="submit">Save page content</button>
        </form>

        <template id="home-project-template">
            <fieldset class="page-entry">
                <legend>Project</legend>
                <button class="remove-entry" type="button">Remove project</button>
                <label>Title
                    <input name="home_projects[__INDEX__][title]" type="text" maxlength="255" required>
                </label>
                <label>Link URL
                    <input name="home_projects[__INDEX__][url]" type="url" required>
                </label>
                <label>Description (one paragraph per line)
                    <textarea name="home_projects[__INDEX__][description]" maxlength="5000" required></textarea>
                </label>
                <label>Source URL (optional)
                    <input name="home_projects[__INDEX__][source_url]" type="url">
                </label>
            </fieldset>
        </template>
        <template id="game-template">
            <fieldset class="page-entry">
                <legend>Game</legend>
                <button class="remove-entry" type="button">Remove game</button>
                <label>Link URL
                    <input name="games[__INDEX__][url]" type="url" required>
                </label>
                <label>Image path or URL
                    <input name="games[__INDEX__][image]" type="text" required>
                </label>
                <label>Description
                    <textarea name="games[__INDEX__][description]" maxlength="5000" required></textarea>
                </label>
            </fieldset>
        </template>
        <script>
            document.querySelectorAll('.add-entry').forEach((button) => {
                button.addEventListener('click', () => {
                    const list = document.querySelector(`[data-template="${button.dataset.target === 'games' ? 'game-template' : 'home-project-template'}"]`);
                    const template = document.getElementById(list.dataset.template);
                    const index = Number(list.dataset.nextIndex);
                    const fragment = template.content.cloneNode(true);
                    fragment.querySelectorAll('[name]').forEach((input) => {
                        input.name = input.name.replaceAll('__INDEX__', String(index));
                    });
                    list.dataset.nextIndex = String(index + 1);
                    list.append(fragment);
                });
            });
            document.querySelectorAll('.page-entry-list').forEach((list) => {
                list.addEventListener('click', (event) => {
                    if (event.target.matches('.remove-entry')) {
                        event.target.closest('.page-entry').remove();
                    }
                });
            });
        </script>
    </main>
    <?php
};
