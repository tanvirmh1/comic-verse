<?php

require_once __DIR__ . "/../Models/ComicModel.php";
require_once __DIR__ . "/../Models/ChapterModel.php";
require_once __DIR__ . "/../Models/CommentModel.php";

class CommentController
{
    private function body(): string
    {
        $body = clean_input($_POST["body"] ?? "");
        return mb_strlen($body) <= 1000 ? $body : "";
    }

    /* A logged-in user comments on a released chapter. */
    public function store()
    {
        global $conn;
        $user = current_user();
        if ($user === null) {
            flash("Please log in to comment.");
            redirect("login");
        }

        $slug = clean_input($_POST["id"] ?? "");
        $number = clean_id($_POST["chapter"] ?? "");
        $comicId = (new ComicModel($conn))->idBySlug($slug);
        $chapter = (new ChapterModel($conn))->findPublished($comicId, $number);

        if ($chapter === null) {
            http_response_code(404);
            exit("Chapter not found.");
        }

        $body = $this->body();
        if ($body === "") {
            flash("Write a comment of up to 1000 characters.");
        } else {
            (new CommentModel($conn))->add((int) $chapter["id"], (int) $user["id"], $body);
        }
        redirect("reader", ["id" => $slug, "chapter" => $number]);
    }

    /* A publisher replies to a comment on their own series. */
    public function reply()
    {
        global $conn;
        $user = require_role("publisher");
        $comments = new CommentModel($conn);
        $parent = $comments->findForPublisher(clean_id($_POST["id"] ?? ""), (int) $user["id"]);
        $body = $this->body();

        if ($parent === null || $body === "") {
            flash("Write a reply of up to 1000 characters.");
        } else {
            $comments->add((int) $parent["chapter_id"], (int) $user["id"], $body, (int) $parent["id"]);
            flash("Reply posted.");
        }
        redirect("publisher/comments");
    }
}
