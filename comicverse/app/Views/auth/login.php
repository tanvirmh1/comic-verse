<?php
$pageTitle = "ComicVerse · Admin Login";
$active = "login";
require __DIR__ . "/../layouts/header.php";
?>
    <div class="login-wrapper">
        <h1>ComicVerse</h1>
        <p class="login-subtitle">Admin Panel Login</p>

        <?php if ($flashError !== "") { ?>
            <p class="error"><?php echo htmlspecialchars($flashError); ?></p>
        <?php } ?>

        <form id="loginForm" novalidate>
            <div class="form-group">
                <label for="identity">Email or Username</label>
                <input type="text" id="identity" class="form-control" value="<?php echo htmlspecialchars($rememberedIdentity); ?>">
                <span class="error" id="identityError"></span>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" class="form-control">
                <span class="error" id="passwordError"></span>
            </div>

            <div class="checkbox-row">
                <input type="checkbox" id="rememberMe" <?php if ($rememberedChecked) echo "checked"; ?> <?php if ($consentStatus === "rejected") echo "disabled"; ?>>
                <label for="rememberMe">Remember me (email/username)</label>
            </div>

            <button type="submit" class="btn-primary">Login</button>
        </form>

        <p id="result" class="result-text"></p>
    </div>

    <div id="cookieBanner" class="cookie-banner<?php if (!$showCookieBanner) echo " hidden"; ?>" data-consent="<?php echo htmlspecialchars($consentStatus); ?>">
        <p>We use cookies to remember your login if you ask us to. Do you accept cookies?</p>
        <div class="cookie-buttons">
            <button type="button" id="acceptCookiesBtn" class="btn-primary">Accept</button>
            <button type="button" id="rejectCookiesBtn" class="action-btn reject-btn">Reject</button>
        </div>
    </div>

<?php require __DIR__ . "/../layouts/footer.php"; ?>
