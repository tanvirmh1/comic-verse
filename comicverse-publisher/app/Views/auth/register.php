<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?> - Register</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/auth.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="auth-container">
    <div class="auth-card">
        <div class="brand">
            <h2>ComicVerse</h2>
            <p>Read. Publish. Discover.</p>
        </div>

        <?php if (!empty($_SESSION['flash_error'])): ?>
            <div class="flash-message flash-error">
                <?= e($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>register" class="auth-form">
            <h3>Create an Account</h3>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="password-input">
                    <input type="password" name="password" id="regPassword"
                           placeholder="Create a password" required>
                    <i class="fas fa-eye toggle-password" onclick="togglePassword('regPassword')"></i>
                </div>
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <div class="password-input">
                    <input type="password" name="confirm_password" id="regConfirmPassword"
                           placeholder="Confirm your password" required>
                    <i class="fas fa-eye toggle-password" onclick="togglePassword('regConfirmPassword')"></i>
                </div>
            </div>

            <button type="submit" class="btn-primary">Register</button>

            <p class="switch-text">
                Already have an account? <a href="<?= BASE_URL ?>login">Login here</a>
            </p>
        </form>
    </div>
</div>

<script>
function togglePassword(inputId) {
    var input = document.getElementById(inputId);
    var icon = input.nextElementSibling;
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>
<script src="<?= BASE_URL ?>public/js/main.js"></script>
</body>
</html>