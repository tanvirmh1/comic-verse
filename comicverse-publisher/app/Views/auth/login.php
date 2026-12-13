<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= APP_NAME ?> - Login</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/global.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { display: flex; justify-content: center; align-items: center; }
        .auth-card {
            background: #1e1b2f;
            border: 1px solid #2d2844;
            border-radius: 12px;
            padding: 40px;
            width: 400px;
        }
        .auth-card .brand { text-align: center; margin-bottom: 25px; }
        .auth-card .brand h2 { color: #8b5cf6; font-size: 1.8rem; }
        .auth-card .brand p  { color: #a09eb0; font-size: 0.85rem; }
        .auth-card h3 { margin-bottom: 20px; }
        .auth-card .btn-primary { width: 100%; padding: 12px; }
        .auth-card .switch-text { text-align: center; margin-top: 15px; font-size: 0.85rem; color: #a09eb0; }
        .auth-card .switch-text a { color: #8b5cf6; }
        .flash-error   { color: #ef4444; margin-bottom: 10px; text-align: center; }
        .flash-success { color: #10b981; margin-bottom: 10px; text-align: center; }
    </style>
</head>
<body>
<div class="auth-card">
    <div class="brand">
        <h2>ComicVerse</h2>
        <p>Read. Publish. Discover.</p>
    </div>

    <?php if (!empty($_SESSION['flash_error'])): ?>
        <p class="flash-error"><?= e($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?></p>
    <?php endif; ?>
    <?php if (!empty($_SESSION['flash_success'])): ?>
        <p class="flash-success"><?= e($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?></p>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>login">
        <h3>Welcome Back</h3>
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>
        </div>
        <button type="submit" class="btn-primary">Login</button>
        <p class="switch-text">Demo publisher: publisher@comicverse.com / pub123</p>
    </form>
</div>
</body>
</html>