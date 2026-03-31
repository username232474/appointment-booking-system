<?php
// Handle Registration POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrf($_POST['csrf_token'] ?? '');
    
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $display_name = trim($_POST['display_name'] ?? '');
    
    $error = '';
    
    if (strlen($username) < 3) {
        $error = 'Username must be at least 3 characters';
    } elseif (strlen($password) < 4) {
        $error = 'Password must be at least 4 characters';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = 'Username already exists';
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, email, display_name, is_active, created_at) VALUES (?, ?, ?, ?, 1, NOW())");
            $stmt->execute([$username, $password_hash, $email, $display_name]);
            
            header('Location: ?module=appointments&page=login&success=' . urlencode('Registration successful! You can now login.'));
            exit;
        }
    }
}
?>
<div class="card register-form">
    <h2 class="text-center">Create New Account</h2>
    
    <?php if (isset($error) && $error): ?>
        <div class="alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
        
        <div class="form-group">
            <label>Username *</label>
            <input type="text" name="username" required minlength="3" autocomplete="username">
        </div>
        
        <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email" required autocomplete="email">
        </div>
        
        <div class="form-group">
            <label>Full Name (optional)</label>
            <input type="text" name="display_name" autocomplete="name">
        </div>
        
        <div class="form-group">
            <label>Password * (min 4 characters)</label>
            <input type="password" name="password" required minlength="4" autocomplete="new-password">
        </div>
        
        <div class="form-group">
            <label>Confirm Password *</label>
            <input type="password" name="confirm_password" required autocomplete="new-password">
        </div>
        
        <button type="submit" class="btn w-full">Register</button>
    </form>
    
    <p class="text-center mt-4">
        Already have an account? <a href="?module=appointments&page=login">Login here</a>
    </p>
</div>