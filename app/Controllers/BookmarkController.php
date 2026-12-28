<?php

require_once __DIR__ . "/../Models/BookmarkModel.php";
require_once __DIR__ . "/../Models/ComicModel.php";

class BookmarkController
{
    public function status()
    {
        $this->reply($_GET["comicId"] ?? "", false);
    }

    public function toggle()
    {
        $input = json_decode(file_get_contents("php://input"), true);
        /* Requiring a JSON body blocks cross-site form posts. */
        if (stripos($_SERVER["CONTENT_TYPE"] ?? "", "application/json") !== 0 || !is_array($input)) {
            json_response(["success" => false], 400);
        }
        $this->reply($input["comicId"] ?? "", true);
    }

    private function reply($slug, bool $toggle): void
    {
        global $conn;
        $user = current_user();

        if ($user === null) {
            json_response(["loggedIn" => false, "bookmarked" => false]);
        }

        $comicId = (new ComicModel($conn))->idBySlug(clean_input($slug));
        if ($comicId === 0) {
            json_response(["loggedIn" => true, "bookmarked" => false], 404);
        }

        $bookmarks = new BookmarkModel($conn);
        $saved = $bookmarks->has((int) $user["id"], $comicId);

        if ($toggle) {
            $saved ? $bookmarks->remove((int) $user["id"], $comicId) : $bookmarks->add((int) $user["id"], $comicId);
            $saved = !$saved;
        }

        json_response(["loggedIn" => true, "bookmarked" => $saved]);
    }
}
