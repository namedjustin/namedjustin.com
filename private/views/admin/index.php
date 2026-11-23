<main class="login">
    <form action="/admin" method="POST">
        <label class="password-container">
            Password:
            <div class="password-field">
                <input type="password" name="password" required>
                <p class="error" role="alert"><?= htmlspecialchars($error ?? '', ENT_QUOTES, 'UTF-8') ?></p>
            </div>
            <button type="submit">Login</button>
        </label>
    </form>
</main>
