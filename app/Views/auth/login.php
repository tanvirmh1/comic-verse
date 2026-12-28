<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - ComicVerse</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>public/css/site/styles.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>public/css/site/auth.css">
</head>
<body class="auth-page" data-base-url="<?= e(BASE_URL) ?>" data-route-url="<?= e(ROUTE_URL) ?>">
  <header class="site-header"><a class="brand" href="<?= route_url() ?>">ComicVerse</a></header>
  <main class="auth-shell">
    <form class="auth-card" id="loginForm" method="post" action="<?= route_url("login") ?>" novalidate>
      <a class="auth-back" href="<?= route_url() ?>">← Back to Home</a>
      <h1>Welcome Back</h1>
      <p class="auth-subtitle">Readers, publishers and admins all log in here.</p>
      <?php if ($flash !== "") { ?><p class="auth-success"><?= e($flash) ?></p><?php } ?>
      <label for="identity">Email or Username</label>
      <input type="text" id="identity" name="identity" value="<?= e($rememberedIdentity) ?>">
      <span class="auth-error error" id="identityError"></span>
      <label for="password">Password</label>
      <input type="password" id="password" name="password">
      <span class="auth-error error" id="passwordError"></span>
      <label><input type="checkbox" id="rememberMe" name="rememberMe" <?= $rememberedIdentity !== "" ? "checked" : "" ?> <?= $consentStatus === "rejected" ? "disabled" : "" ?>> Remember me</label>
      <button type="submit" class="primary-button auth-submit">Login</button>
      <p id="result"></p>
      <p class="auth-switch">Don't have an account? <a href="<?= route_url("register") ?>">Create one</a></p>
    </form>
  </main>
  <div id="cookieBanner" class="cookie-banner<?= $consentStatus !== "" ? " hidden" : "" ?>" data-consent="<?= e($consentStatus) ?>">
    <p>We use cookies to remember your login if you ask us to. Do you accept cookies?</p>
    <button type="button" id="acceptCookiesBtn" class="primary-button">Accept</button>
    <button type="button" id="rejectCookiesBtn" class="secondary-button">Reject</button>
  </div>
  <script src="<?= BASE_URL ?>public/js/login.js"></script>
</body>
</html>
