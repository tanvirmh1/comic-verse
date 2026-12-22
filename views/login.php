<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - ComicVerse</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body class="auth-page">
    <header class="site-header">
      <a class="brand" href="index.php">ComicVerse</a>
      <div class="header-actions" id="accountArea"><?php require __DIR__ . "/partials/account.php"; ?></div>
    </header>
    <main class="auth-shell">
      <form class="auth-card" id="loginForm" method="POST" action="login.php">
        <a class="auth-back" href="index.php">← Back to Home</a>
        <h1>Welcome Back</h1>
        <p class="auth-subtitle">Log in to continue reading on ComicVerse.</p>
        <?php if (isset($_GET["registered"])) { ?>
          <p class="auth-success">Account created. Please log in.</p>
        <?php } ?>
        <label for="loginEmail">Email</label>
        <input id="loginEmail" name="email" type="text" placeholder="Enter your email" value="<?php echo htmlspecialchars($_POST["email"] ?? ""); ?>" />
        <span class="auth-error"><?php echo htmlspecialchars($errors["email"]); ?></span>

        <label for="loginPassword">Password</label>
        <input id="loginPassword" name="password" type="password" placeholder="Enter your password" />
        <span class="auth-error"><?php echo htmlspecialchars($errors["password"]); ?></span>

        <?php if ($errors["general"] != "") { ?>
          <p class="auth-error"><?php echo htmlspecialchars($errors["general"]); ?></p>
        <?php } ?>
        <button class="primary-button auth-submit" type="submit">Login</button>
        <p class="auth-switch">Don't have an account? <a href="register.php">Create one</a></p>
      </form>
    </main>
  </body>
</html>
