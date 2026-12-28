<?php

require_once __DIR__ . "/../Models/ComicModel.php";

class ContentController
{
    private const FILTERS = ["all", "comic", "novel"];

    private function payload(): array
    {
        global $conn;

        $comics = new ComicModel($conn);

        return [
            "pending" => $comics->pending(clean_filter(self::FILTERS)),
            "comics" => $comics->all()
        ];
    }

    private function target(ComicModel $comics, int $id): void
    {
        if ($id === 0 || $comics->find($id) === null) {
            json_response(["success" => false, "message" => "Series not found."], 404);
        }
    }

    public function index()
    {
        require_role("admin");
        require __DIR__ . "/../Views/admin/content.php";
    }

    public function data()
    {
        require_role("admin");
        json_response(["success" => true] + $this->payload());
    }

    public function approve()
    {
        $this->changeStatus("approved", "Content approved successfully!");
    }

    public function reject()
    {
        $this->changeStatus("rejected", "Content rejected.");
    }

    private function changeStatus(string $status, string $message)
    {
        global $conn;
        require_role("admin");

        $id = clean_id($_POST["id"] ?? "");
        $comics = new ComicModel($conn);
        $this->target($comics, $id);

        $comics->setStatus($id, $status);

        json_response(["success" => true, "message" => $message] + $this->payload());
    }

    public function destroy()
    {
        global $conn;
        require_role("admin");

        $id = clean_id($_POST["id"] ?? "");
        $comics = new ComicModel($conn);
        $this->target($comics, $id);

        $comics->delete($id);

        json_response(["success" => true, "message" => "Series deleted successfully!"] + $this->payload());
    }
}
