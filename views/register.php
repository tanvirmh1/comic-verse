<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Create Account - ComicVerse</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body class="auth-page">
    <header class="site-header">
      <a class="brand" href="index.php">ComicVerse</a>
      <div class="header-actions" id="accountArea"><?php require __DIR__ . "/partials/account.php"; ?></div>
    </header>
    <main class="auth-shell">
      <form class="auth-card" id="registerForm" method="POST" action="register.php">
        <a class="auth-back" href="index.php">← Back to Home</a>
        <h1>Create Account</h1>
        <p class="auth-subtitle">Join ComicVerse and keep track of your reading.</p>
        <label for="registerEmail">Gmail / Email</label>
        <input id="registerEmail" name="email" type="text" placeholder="Enter your email" value="<?php echo htmlspecialchars($_POST["email"] ?? ""); ?>" />
        <span class="auth-error"><?php echo htmlspecialchars($errors["email"]); ?></span>

        <label for="registerUsername">Username</label>
        <input id="registerUsername" name="username" type="text" placeholder="Choose a username" value="<?php echo htmlspecialchars($_POST["username"] ?? ""); ?>" />
        <span class="auth-error"><?php echo htmlspecialchars($errors["username"]); ?></span>

        <label for="registerPassword">Password</label>
        <input id="registerPassword" name="password" type="password" placeholder="Create a password" />
        <span class="auth-error"><?php echo htmlspecialchars($errors["password"]); ?></span>

        <label for="confirmPassword">Confirm Password</label>
        <input id="confirmPassword" name="confirmPassword" type="password" placeholder="Enter your password again" />
        <span class="auth-error"><?php echo htmlspecialchars($errors["confirmPassword"]); ?></span>

        <?php if ($errors["general"] != "") { ?>
          <p class="auth-error"><?php echo htmlspecialchars($errors["general"]); ?></p>
        <?php } ?>
        <button class="primary-button auth-submit" type="submit">Create Account</button>
        <p class="auth-switch">Already have an account? <a href="login.php">Login</a></p>
      </form>
    </main>
  </body>
</html>
