<?php

require_once __DIR__ . "/../Models/ReportModel.php";

class ModerationController
{
    private const FILTERS = ["all", "comment", "content", "resolved"];

    private function payload(): array
    {
        global $conn;

        $reports = new ReportModel($conn);

        return [
            "reports" => $reports->all(clean_filter(self::FILTERS)),
            "counts" => $reports->counts()
        ];
    }

    private function target(ReportModel $reports, int $id): void
    {
        if ($id === 0 || $reports->find($id) === null) {
            json_response(["success" => false, "message" => "Report not found."], 404);
        }
    }

    public function index()
    {
        require_role("admin");
        require __DIR__ . "/../Views/admin/moderation.php";
    }

    public function data()
    {
        require_role("admin");
        json_response(["success" => true] + $this->payload());
    }

    public function resolve()
    {
        global $conn;
        require_role("admin");

        $id = clean_id($_POST["id"] ?? "");
        $reports = new ReportModel($conn);
        $this->target($reports, $id);

        $reports->resolve($id);

        json_response(["success" => true, "message" => "Report resolved successfully!"] + $this->payload());
    }

    public function destroy()
    {
        global $conn;
        require_role("admin");

        $id = clean_id($_POST["id"] ?? "");
        $reports = new ReportModel($conn);
        $this->target($reports, $id);

        $reports->delete($id);

        json_response(["success" => true, "message" => "Report deleted successfully!"] + $this->payload());
    }
}
