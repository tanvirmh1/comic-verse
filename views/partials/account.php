<?php if (isset($_SESSION["user_id"]) && isset($_SESSION["username"]) && $_SESSION["username"] != "") { ?>
    <div class="account-profile">
        <span class="user-name"><?php echo htmlspecialchars($_SESSION["username"]); ?></span>
        <span class="avatar"><?php echo htmlspecialchars(strtoupper(substr($_SESSION["username"], 0, 1))); ?></span>
        <a class="logout-link" href="logout.php">Logout</a>
    </div>
<?php } else { ?>
    <a class="login-link" href="login.php">Login</a>
    <a class="register-link" href="register.php">Register</a>
<?php } ?>
