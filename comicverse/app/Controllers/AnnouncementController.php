<?php

require_once __DIR__ . "/../Models/AnnouncementModel.php";

class AnnouncementController
{
    public function index()
    {
        require_role("admin");
        require __DIR__ . "/../Views/admin/announcements.php";
    }

    public function data()
    {
        global $conn;
        require_role("admin");

        $announcements = new AnnouncementModel($conn);

        json_response(["success" => true, "announcements" => $announcements->all()]);
    }

    public function store()
    {
        global $conn;
        require_role("admin");

        $input = [
            "title" => clean_input($_POST["title"] ?? ""),
            "body" => clean_input($_POST["body"] ?? ""),
            "featured" => clean_input($_POST["featured"] ?? "")
        ];

        $announcements = new AnnouncementModel($conn);
        $errors = $announcements->validate($input);

        if (count($errors) > 0) {
            json_response(["success" => false, "message" => "Please fix the errors.", "errors" => $errors], 422);
        }

        $announcements->create($input);

        json_response([
            "success" => true,
            "message" => "Announcement posted successfully!",
            "announcements" => $announcements->all()
        ]);
    }

    public function destroy()
    {
        global $conn;
        require_role("admin");

        $id = clean_id($_POST["id"] ?? "");
        $announcements = new AnnouncementModel($conn);

        if ($id === 0 || $announcements->find($id) === null) {
            json_response(["success" => false, "message" => "Announcement not found."], 404);
        }

        $announcements->delete($id);

        json_response([
            "success" => true,
            "message" => "Announcement deleted successfully!",
            "announcements" => $announcements->all()
        ]);
    }
}
