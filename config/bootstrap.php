<?php
// Start one session for every ComicVerse page.
if (session_status() == PHP_SESSION_NONE) {
    // Use a separate cookie name so an old PHP session cannot conflict.
    session_name("COMICVERSESESSID");

    // Make the cookie available to every page inside this project folder.
    $sessionPath = str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"]));
    if ($sessionPath == "." || $sessionPath == "\\") {
        $sessionPath = "/";
    } else {
        $sessionPath = rtrim($sessionPath, "/") . "/";
    }

    session_set_cookie_params(array(
        "lifetime" => 0,
        "path" => $sessionPath,
        "httponly" => true,
        "samesite" => "Lax"
    ));

    session_start();
}
?>
