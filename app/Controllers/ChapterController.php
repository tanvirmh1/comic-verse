<?php

require_once __DIR__ . "/../Models/ComicModel.php";
require_once __DIR__ . "/../Models/ChapterModel.php";
require_once __DIR__ . "/../Core/upload.php";

class ChapterController
{
    private ComicModel $comics;
    private ChapterModel $chapters;
    private array $user;

    public function __construct()
    {
        global $conn;
        $this->user = require_role("publisher");
        $this->comics = new ComicModel($conn);
        $this->chapters = new ChapterModel($conn);
    }

    private function show(string $page, array $data): void
    {
        view("publisher/" . $page, $data + ["active" => $page, "user" => $this->user, "flash" => take_flash()]);
    }

    private function back(string $route, string $message): void
    {
        flash($message);
        redirect($route);
    }

    public function create()
    {
        $this->show("upload", ["series" => $this->comics->forPublisher((int) $this->user["id"])]);
    }

    public function store()
    {
        $comic = $this->comics->findOwned(clean_id($_POST["series"] ?? ""), (int) $this->user["id"]);
        $number = clean_id($_POST["number"] ?? "");

        if ($comic === null || $number === 0) {
            $this->back("publisher/upload", "Choose a series and a chapter number. Very large uploads can also cause this.");
        }
        if ($this->chapters->exists((int) $comic["id"], $number)) {
            $this->back("publisher/upload", "That chapter number already exists.");
        }

        $schedule = $_POST["schedule"] ?? "draft";
        $publishAt = null;
        if ($schedule === "immediate") {
            $publishAt = date("Y-m-d H:i:s");
        } elseif ($schedule === "schedule") {
            $time = strtotime(clean_input($_POST["publish_at"] ?? ""));
            if ($time === false) {
                $this->back("publisher/upload", "Choose a release date and time.");
            }
            $publishAt = date("Y-m-d H:i:s", $time);
        }

        $body = null;
        $paths = [];

        if ($comic["type"] === "Novel") {
            $body = clean_input($_POST["body"] ?? "");
            if ($body === "") {
                $this->back("publisher/upload", "Paste the chapter text.");
            }
        } else {
            $files = $_FILES["pages"] ?? null;
            $names = $files["name"] ?? [];
            natsort($names); // page1, page2, ... page10
            foreach (array_keys($names) as $i) {
                $path = save_image($files["tmp_name"][$i], $files["error"][$i], $files["size"][$i], (int) $comic["id"] . "/" . $number);
                if ($path === null) {
                    $this->back("publisher/upload", "Every page must be a JPG, PNG or WEBP image under 10 MB.");
                }
                $paths[] = $path;
            }
            if (!$paths) {
                $this->back("publisher/upload", "Add at least one page image.");
            }
        }

        $this->chapters->create((int) $comic["id"], $number, $body, $publishAt, $paths);
        $this->back("publisher/chapters", "Chapter " . $number . " saved.");
    }

    public function index()
    {
        $chapters = $this->chapters->forPublisher((int) $this->user["id"]);
        foreach ($chapters as &$chapter) {
            $chapter["pages"] = $this->chapters->pages((int) $chapter["id"]);
        }
        unset($chapter);
        $this->show("chapters", ["chapters" => $chapters]);
    }

    private function ownedId(): int
    {
        $id = clean_id($_POST["id"] ?? "");
        if ($id === 0 || !$this->chapters->owned($id, (int) $this->user["id"])) {
            $this->back("publisher/chapters", "Chapter not found.");
        }
        return $id;
    }

    public function reorder()
    {
        $id = $this->ownedId();
        $this->chapters->reorder($id, array_filter(explode(",", clean_input($_POST["pages"] ?? ""))));
        $this->back("publisher/chapters", "Page order saved.");
    }

    public function publish()
    {
        $this->chapters->publishNow($this->ownedId());
        $this->back("publisher/chapters", "Chapter published.");
    }

    public function destroy()
    {
        $this->chapters->delete($this->ownedId());
        $this->back("publisher/chapters", "Chapter deleted.");
    }
}
