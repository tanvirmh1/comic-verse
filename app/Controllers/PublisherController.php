<?php

require_once __DIR__ . "/../Models/ComicModel.php";
require_once __DIR__ . "/../Models/CommentModel.php";
require_once __DIR__ . "/../Core/upload.php";

class PublisherController
{
    private ComicModel $comics;
    private array $user;

    public function __construct()
    {
        global $conn;
        $this->user = require_role("publisher");
        $this->comics = new ComicModel($conn);
    }

    private function show(string $page, array $data = []): void
    {
        view("publisher/" . $page, $data + ["active" => $page, "user" => $this->user, "flash" => take_flash()]);
    }

    private function mine(): array
    {
        return $this->comics->forPublisher((int) $this->user["id"]);
    }

    private function owned(): array
    {
        $comic = $this->comics->findOwned(clean_id($_POST["id"] ?? ""), (int) $this->user["id"]);
        if ($comic === null) {
            flash("Series not found.");
            redirect("publisher/series");
        }
        return $comic;
    }

    private function input(?string $currentCover): array
    {
        $d = [
            "title" => clean_input($_POST["title"] ?? ""),
            "type" => ($_POST["type"] ?? "") === "Novel" ? "Novel" : "Comic",
            "genres" => clean_input($_POST["genres"] ?? "") ?: "Uncategorized",
            "description" => clean_input($_POST["description"] ?? ""),
            "series_status" => ($_POST["series_status"] ?? "") === "Completed" ? "Completed" : "Ongoing",
            "cover" => $currentCover
        ];

        if ($d["title"] === "" || mb_strlen($d["title"]) > 100 || mb_strlen($d["genres"]) > 200) {
            flash("Enter a title (up to 100 characters) and genres (up to 200).");
            redirect("publisher/series");
        }

        $file = $_FILES["cover"] ?? null;
        if ($file && $file["error"] !== UPLOAD_ERR_NO_FILE) {
            $path = save_image($file["tmp_name"], $file["error"], $file["size"], "covers");
            if ($path === null) {
                flash("Cover must be a JPG, PNG or WEBP image under 10 MB.");
                redirect("publisher/series");
            }
            $d["cover"] = $path;
        }

        return $d;
    }

    public function dashboard()
    {
        $this->show("dashboard", ["series" => $this->mine()]);
    }

    public function series()
    {
        $editing = $this->comics->findOwned(clean_id($_GET["edit"] ?? ""), (int) $this->user["id"]);
        $this->show("series", ["series" => $this->mine(), "editing" => $editing]);
    }

    public function storeSeries()
    {
        $this->comics->create((int) $this->user["id"], $this->user["full_name"], $this->input(null));
        flash("Series created. It is waiting for admin approval.");
        redirect("publisher/series");
    }

    public function updateSeries()
    {
        $comic = $this->owned();
        $this->comics->update((int) $comic["id"], $this->input($comic["cover"]));
        flash("Series updated. It is waiting for admin approval again.");
        redirect("publisher/series");
    }

    public function deleteSeries()
    {
        $this->comics->delete((int) $this->owned()["id"]);
        flash("Series deleted.");
        redirect("publisher/series");
    }

    public function analytics()
    {
        $this->show("analytics");
    }

    public function comments()
    {
        global $conn;
        $this->show("comments", ["comments" => (new CommentModel($conn))->forPublisher((int) $this->user["id"])]);
    }
}
