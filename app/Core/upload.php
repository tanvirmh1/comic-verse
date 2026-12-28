<?php

/* Saves one uploaded image. Returns its project-relative path, or null if it is not an acceptable image. */
function save_image(string $tmp, int $error, int $size, string $folder): ?string
{
    if ($error !== UPLOAD_ERR_OK || $size > 10 * 1024 * 1024 || !is_uploaded_file($tmp)) {
        return null;
    }

    $types = ["image/jpeg" => "jpg", "image/png" => "png", "image/webp" => "webp"];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
    if (!isset($types[$mime])) {
        return null;
    }

    $relative = "public/uploads/" . $folder;
    if (!is_dir(ROOT_PATH . "/" . $relative) && !mkdir(ROOT_PATH . "/" . $relative, 0755, true)) {
        return null;
    }

    $path = $relative . "/" . bin2hex(random_bytes(8)) . "." . $types[$mime];
    return move_uploaded_file($tmp, ROOT_PATH . "/" . $path) ? $path : null;
}
