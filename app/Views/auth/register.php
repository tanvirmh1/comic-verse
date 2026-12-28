<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Account - ComicVerse</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>public/css/site/styles.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>public/css/site/auth.css">
</head>
<body class="auth-page" data-base-url="<?= e(BASE_URL) ?>" data-route-url="<?= e(ROUTE_URL) ?>">
  <header class="site-header"><a class="brand" href="<?= route_url() ?>">ComicVerse</a></header>
  <main class="auth-shell">
    <form class="auth-card" method="post" action="<?= route_url("register") ?>" novalidate>
      <a class="auth-back" href="<?= route_url() ?>">← Back to Home</a>
      <h1>Create Account</h1>
      <p class="auth-subtitle">Join ComicVerse and keep track of your reading.</p>
      <label for="email">Email</label>
      <input id="email" name="email" type="email" value="<?= e($_POST["email"] ?? "") ?>">
      <span class="auth-error" id="emailError"><?= e($errors["email"] ?? "") ?></span>
      <label for="username">Username</label>
      <input id="username" name="username" type="text" value="<?= e($_POST["username"] ?? "") ?>">
      <span class="auth-error" id="usernameError"><?= e($errors["username"] ?? "") ?></span>
      <label for="password">Password</label>
      <input id="password" name="password" type="password">
      <span class="auth-error" id="passwordError"><?= e($errors["password"] ?? "") ?></span>
      <label for="confirmPassword">Confirm Password</label>
      <input id="confirmPassword" name="confirmPassword" type="password">
      <span class="auth-error" id="confirmPasswordError"><?= e($errors["confirmPassword"] ?? "") ?></span>
      <label><input type="checkbox" name="publisher" value="1" <?= empty($_POST["publisher"]) ? "" : "checked" ?>> Apply for a publisher account</label>
      <label for="message">What will you publish? (publishers only)</label>
      <input id="message" name="message" type="text" maxlength="255" value="<?= e($_POST["message"] ?? "") ?>">
      <span class="auth-error"><?= e($errors["message"] ?? "") ?></span>
      <button class="primary-button auth-submit" type="submit">Create Account</button>
      <p class="auth-switch">Already have an account? <a href="<?= route_url("login") ?>">Login</a></p>
    </form>
  </main>
  <script>
    document.getElementById("email").onblur = function () {
      var box = document.getElementById("emailError");
      fetch(<?= json_encode(route_url("check-email")) ?> + "&email=" + encodeURIComponent(this.value))
        .then(function (r) { return r.json(); })
        .then(function (d) { box.textContent = d.exists ? "An account with this email already exists." : ""; });
    };
  </script>
</body>
</html>
