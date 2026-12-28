<?php

require_once __DIR__ . "/../Models/UserModel.php";
require_once __DIR__ . "/../Models/ApplicationModel.php";
require_once __DIR__ . "/../Models/ComicModel.php";
require_once __DIR__ . "/../Models/ReportModel.php";

class DashboardController
{
    private function payload(): array
    {
        global $conn;

        $users = new UserModel($conn);
        $applications = new ApplicationModel($conn);
        $comics = new ComicModel($conn);
        $reports = new ReportModel($conn);

        $pendingApplications = $applications->pending();

        $items = [];

        foreach ($pendingApplications as $application) {
            $items[] = "📝 " . $application["applicant"] . " applied for publisher status.";
        }

        foreach ($comics->approved() as $comic) {
            $items[] = "✅ Comic \"" . $comic["title"] . "\" approved.";
        }

        foreach ($reports->pending() as $report) {
            $items[] = "🚩 Report on \"" . $report["target"] . "\" - " . $report["reason"];
        }

        return [
            "stats" => [
                "users" => $users->count(),
                "series" => $comics->count(),
                "pending" => $applications->countPending() + $comics->countPending(),
                "reports" => $reports->countPending()
            ],
            "applications" => $pendingApplications,
            "activity" => $items
        ];
    }

    public function index()
    {
        require_role("admin");
        require __DIR__ . "/../Views/admin/dashboard.php";
    }

    public function data()
    {
        require_role("admin");
        json_response(["success" => true] + $this->payload());
    }

    public function approve()
    {
        $this->decide(true);
    }

    public function reject()
    {
        $this->decide(false);
    }

    private function decide(bool $approve)
    {
        global $conn;
        require_role("admin");

        $id = clean_id($_POST["id"] ?? "");
        $applications = new ApplicationModel($conn);

        if ($id === 0 || $applications->find($id) === null) {
            json_response(["success" => false, "message" => "Application not found."], 404);
        }

        $applications->decide($id, $approve);

        json_response([
            "success" => true,
            "message" => $approve ? "Application approved successfully!" : "Application rejected."
        ] + $this->payload());
    }
}
