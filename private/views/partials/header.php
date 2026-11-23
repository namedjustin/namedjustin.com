<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="description" content="Justin's site" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/x-icon" href="/favicon.ico" />
    <title>NamedJustin</title>
</head>
<body>
    <header class="hero">
        <h1>NamedJustin.com</h1>
            <nav>
                <?php foreach ($navItems as $url => $item): ?>
                    <a
                        class="button <?= $currentRoute === $url ? 'active' : '' ?>"
                        href="<?= htmlspecialchars($url) ?>"
                    >
                        <?= htmlspecialchars($item['label']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>
    </header>
