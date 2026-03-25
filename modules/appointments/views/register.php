<div class="card register-form">
    <h2 class="text-center">Create New Account</h2>
    
    <?php if (isset($error) && $error): ?>
        <div class="alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
        
        <div class="form-group">
            <label>Username *</label>
            <input type="text" name="username" required minlength="3">
        </div>
        
        <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email" required>
        </div>
        
        <div class="form-group">
            <label>Full Name (optional)</label>
            <input type="text" name="display_name">
        </div>
        
        <div class="form-group">
            <label>Password * (min 4 characters)</label>
            <input type="password" name="password" required minlength="4">
        </div>
        
        <div class="form-group">
            <label>Confirm Password *</label>
            <input type="password" name="confirm_password" required>
        </div>
        
        <button type="submit" class="btn w-full">Register</button>
    </form>
    <p class="text-center mt-4">
        Already have an account? <a href="?module=appointments&page=login">Login here</a>
    </p>
</div>