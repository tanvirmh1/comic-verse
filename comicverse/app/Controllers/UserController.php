<?php

require_once __DIR__ . "/../Models/UserModel.php";
require_once __DIR__ . "/../Models/ApplicationModel.php";

class UserController
{
    private const FILTERS = ["all", "reader", "publisher", "suspended"];

    private function payload(): array
    {
        global $conn;

        $users = new UserModel($conn);
        $applications = new ApplicationModel($conn);

        return [
            "users" => $users->all(clean_filter(self::FILTERS)),
            "applications" => $applications->all()
        ];
    }

    private function target(UserModel $users, int $id): array
    {
        $user = ($id === 0) ? null : $users->find($id);

        if ($user === null) {
            json_response(["success" => false, "message" => "User not found."], 404);
        }

        if ($user["role"] === "admin") {
            json_response(["success" => false, "message" => "Administrator accounts cannot be changed here."], 403);
        }

        return $user;
    }

    public function index()
    {
        require_role("admin");
        require __DIR__ . "/../Views/admin/users.php";
    }

    public function data()
    {
        require_role("admin");
        json_response(["success" => true] + $this->payload());
    }

    public function suspend()
    {
        $this->changeStatus("suspended", "User suspended successfully!");
    }

    public function reactivate()
    {
        $this->changeStatus("active", "User reactivated successfully!");
    }

    private function changeStatus(string $status, string $message)
    {
        global $conn;
        require_role("admin");

        $id = clean_id($_POST["id"] ?? "");
        $users = new UserModel($conn);
        $this->target($users, $id);

        $users->setStatus($id, $status);

        json_response(["success" => true, "message" => $message] + $this->payload());
    }

    public function destroy()
    {
        global $conn;
        require_role("admin");

        $id = clean_id($_POST["id"] ?? "");
        $users = new UserModel($conn);
        $this->target($users, $id);

        $users->delete($id);

        json_response(["success" => true, "message" => "User deleted successfully!"] + $this->payload());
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
