<?php

require_once __DIR__ . "/../Models/ComicModel.php";
require_once __DIR__ . "/../Models/ChapterModel.php";
require_once __DIR__ . "/../Models/AnnouncementModel.php";
require_once __DIR__ . "/../Models/CommentModel.php";

class SiteController
{
    private ComicModel $comics;

    public function __construct()
    {
        global $conn;
        $this->comics = new ComicModel($conn);
    }

    /* Turns database rows into the objects public/js/site.js expects. */
    private function catalog(): array
    {
        return array_map(function ($row) {
            $numbers = array_map("intval", explode(",", $row["numbers"]));
            return [
                "id" => $row["slug"],
                "title" => $row["title"],
                "type" => $row["type"],
                "status" => $row["series_status"],
                "rating" => $row["rating"],
                "genres" => array_values(array_filter(array_map("trim", explode(",", $row["genres"])))),
                "description" => $row["description"],
                "cover" => $row["cover"] ? BASE_URL . $row["cover"] : "",
                "chapter" => max($numbers),
                "chapters" => $numbers
            ];
        }, $this->comics->published());
    }

    private function find(array $catalog, string $slug): array
    {
        foreach ($catalog as $comic) {
            if ($comic["id"] === $slug) {
                return $comic;
            }
        }
        http_response_code(404);
        exit("Series not found.");
    }

    private function show(string $page, string $title, array $data = []): void
    {
        view("site/" . $page, $data + ["page" => $page, "title" => $title, "catalog" => $data["catalog"] ?? $this->catalog(), "chapterData" => null]);
    }

    public function home()
    {
        global $conn;
        $catalog = $this->catalog();
        $this->show("home", "ComicVerse — Discover your next story", [
            "catalog" => $catalog,
            "featured" => array_column($catalog, null, "id")["eleceed"] ?? $catalog[0] ?? null,
            "announcement" => (new AnnouncementModel($conn))->featured()
        ]);
    }

    public function comics()
    {
        $this->show("comics", "Comics — ComicVerse");
    }

    public function novels()
    {
        $this->show("novels", "Novels — ComicVerse");
    }

    public function genres()
    {
        $this->show("genres", "Genres — ComicVerse");
    }

    public function series()
    {
        $catalog = $this->catalog();
        $comic = $this->find($catalog, clean_input($_GET["id"] ?? ""));
        $this->show("series", $comic["title"] . " — ComicVerse", ["catalog" => $catalog]);
    }

    public function reader()
    {
        global $conn;
        $catalog = $this->catalog();
        $comic = $this->find($catalog, clean_input($_GET["id"] ?? ""));
        $number = clean_id($_GET["chapter"] ?? "1");

        $chapters = new ChapterModel($conn);
        $chapter = $chapters->findPublished($this->comics->idBySlug($comic["id"]), $number);

        if ($chapter === null) {
            http_response_code(404);
            exit("Chapter not found.");
        }

        $this->show("reader", $comic["title"] . " Chapter " . $number . " — ComicVerse", [
            "catalog" => $catalog,
            "slug" => $comic["id"],
            "comments" => (new CommentModel($conn))->forChapter((int) $chapter["id"]),
            "flash" => take_flash(),
            "chapterData" => [
                "number" => $number,
                "text" => (string) $chapter["body"],
                "pages" => array_map(fn($p) => BASE_URL . $p["path"], $chapters->pages((int) $chapter["id"]))
            ]
        ]);
    }

    public function search()
    {
        $word = clean_input($_GET["word"] ?? "");
        json_response($word === "" ? [] : $this->comics->search($word));
    }
}
