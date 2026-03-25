<div class="card login-form">
    <h2 class="text-center">Login</h2>
    <?php if (isset($loginError) && $loginError): ?>
        <div class="alert-error"><?= htmlspecialchars($loginError) ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn w-full">Login</button>
    </form>
    <p class="text-center mt-4">
        Don't have an account? <a href="?module=appointments&page=register">Register here</a>
    </p>
</div>