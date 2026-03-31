<?php
// Handle Login POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrf($_POST['csrf_token'] ?? '');
    
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['is_admin'] = ($user['username'] === 'admin') ? true : false;
        header('Location: ?module=appointments&page=home');
        exit;
    } else {
        $loginError = 'Invalid username or password';
    }
}

// Check for success message from registration
$success = $_GET['success'] ?? '';
?>
<div class="card login-form">
    <h2 class="text-center">Login</h2>
    
    <?php if ($success): ?>
        <div class="alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    
    <?php if (isset($loginError) && $loginError): ?>
        <div class="alert-error"><?= htmlspecialchars($loginError) ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
        
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required autocomplete="username">
        </div>
        
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required autocomplete="current-password">
        </div>
        
        <button type="submit" class="btn w-full">Login</button>
    </form>
    
    <p class="text-center mt-4">
        Don't have an account? <a href="?module=appointments&page=register">Register here</a>
    </p>
</div>