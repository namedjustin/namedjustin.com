<main class="login">
    <form action="/admin/login" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
        
        <div class="password-container">
            <label for="password">Password:</label>
            <div class="password-field">
                <input type="password" name="password" id="password" required>
                <p class="error" role="alert"><?= htmlspecialchars($error ?? '', ENT_QUOTES, 'UTF-8') ?></p>
            </div>
            <button type="submit">Login</button>
        </div>
    </form>
</main>
