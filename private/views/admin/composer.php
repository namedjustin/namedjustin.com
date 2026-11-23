<main>
    <form action="" method="POST" class="composer">
        <label>
            Title
            <input type="text" name="title" value="<?= htmlspecialchars($title ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
        </label>
        <label>
            Date
            <input type="date" name="date" value="<?= htmlspecialchars($date ?? date('Y-m-d'), ENT_QUOTES, 'UTF-8') ?>" required>
        </label>
        <label class="content-container">
            Content
            <textarea name="content"><?= htmlspecialchars($content ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
        </label>
        <button type="submit">Submit</button>
    </form>
</main>
