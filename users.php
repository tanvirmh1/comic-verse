<?php
require_once "config.php";

function test_input($data) {
    if (!is_string($data)) {
        return "";
    }
    return stripslashes(trim($data));
}

$errors = [];

$filters = [
    "all"       => "All",
    "reader"    => "Readers",
    "publisher" => "Publishers",
    "suspended" => "Suspended"
];

$messages = [
    "suspended"   => "User suspended successfully!",
    "reactivated" => "User reactivated successfully!",
    "deleted"     => "User deleted successfully!",
    "approved"    => "Application approved successfully!",
    "rejected"    => "Application rejected."
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = test_input($_POST["action"] ?? "");
    $id = test_input($_POST["id"] ?? "");
    $filter = test_input($_POST["filter"] ?? "all");

    if (!in_array($filter, ["all", "reader", "publisher", "suspended"], true)) {
        $filter = "all";
    }

    if (!in_array($action, ["suspend", "reactivate", "delete", "approve", "reject"], true)) {
        $errors["general"] = "Invalid action.";
    }

    $id = filter_var($id, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
    if ($id === false) {
        $errors["general"] = "Invalid ID.";
    }

    if (count($errors) == 0 && ($action === "approve" || $action === "reject")) {
        $stmt = $conn->prepare("SELECT email FROM applications WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $app = $stmt->get_result()->fetch_assoc();

        if (!$app) {
            $errors["general"] = "Application not found.";
        }
    }

    if (count($errors) == 0) {
        if ($action === "suspend") {
            $stmt = $conn->prepare("UPDATE users SET status = 'suspended' WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $done = "suspended";
        }
        elseif ($action === "reactivate") {
            $stmt = $conn->prepare("UPDATE users SET status = 'active' WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $done = "reactivated";
        }
        elseif ($action === "delete") {
            $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $done = "deleted";
        }
        else {
            if ($action === "approve") {
                $appStatus = "approved";
                $role = "publisher";
            } else {
                $appStatus = "rejected";
                $role = "reader";
            }

            $stmt = $conn->prepare("UPDATE applications SET status = ? WHERE id = ?");
            $stmt->bind_param("si", $appStatus, $id);
            $stmt->execute();

            $stmt = $conn->prepare("UPDATE users SET role = ?, status = 'active' WHERE email = ?");
            $stmt->bind_param("ss", $role, $app["email"]);
            $stmt->execute();

            $done = $appStatus;
        }

        header("Location: users.php?filter=" . $filter . "&msg=" . $done);
        exit();
    }

}

$filter = $filter ?? ($_GET["filter"] ?? "all");
if (!is_string($filter) || !isset($filters[$filter])) {
    $filter = "all";
}

$msgKey = $_GET["msg"] ?? "";
$message = (is_string($msgKey) && isset($messages[$msgKey])) ? $messages[$msgKey] : "";

if ($filter === "reader" || $filter === "publisher") {
    $stmt = $conn->prepare("SELECT id, name, email, role, status FROM users WHERE role = ? ORDER BY id");
    $stmt->bind_param("s", $filter);
    $stmt->execute();
    $result = $stmt->get_result();
} elseif ($filter === "suspended") {
    $result = $conn->query("SELECT id, name, email, role, status FROM users WHERE status IN ('suspended', 'banned') ORDER BY id");
} else {
    $result = $conn->query("SELECT id, name, email, role, status FROM users ORDER BY id");
}
$users = $result->fetch_all(MYSQLI_ASSOC);

$applications = $conn->query("SELECT id, applicant, email, message, status FROM applications ORDER BY id")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ComicVerse Admin — User Management</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="users.css">
</head>
<body>

    <aside class="sidebar">
        <div class="logo">
            <h2>ComicVerse</h2>
            <p>Admin Panel</p>
        </div>

        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="users.php" class="active">User Management</a>
            <a href="content.php">Content Management</a>
            <a href="moderation.php">Moderation</a>
            <a href="announcements.php">Announcements</a>
        </nav>

        <a href="#" class="logout-link">Logout</a>
    </aside>

    <main class="main-content">

        <header class="top-header">
            <h1>User Management</h1>
            <p>Review registered users and approve publisher applications.</p>
        </header>

        <?php if (isset($errors["general"])) { ?>
            <p class="error"><?php echo $errors["general"]; ?></p>
        <?php } ?>

        <?php if ($message !== "") { ?>
            <p class="message"><?php echo htmlspecialchars($message); ?></p>
        <?php } ?>

        <section class="dashboard-section">
            <h2 class="section-title">All Users</h2>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="GET" class="filter-bar">
                <?php foreach ($filters as $key => $label) { ?>
                    <button type="submit" name="filter" value="<?php echo $key; ?>"
                            class="filter-btn<?php if ($filter === $key) echo " active-filter"; ?>"><?php echo $label; ?></button>
                <?php } ?>
            </form>

            <div class="table-wrap">
                <table class="data-table" id="user-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="user-tbody">
                        <?php if (count($users) === 0) { ?>
                            <tr>
                                <td colspan="6" style="text-align: center; color: #9CA3AF;">No users match this filter.</td>
                            </tr>
                        <?php } else { ?>
                            <?php foreach ($users as $u) { ?>
                                <tr>
                                    <td><?php echo (int) $u["id"]; ?></td>
                                    <td><?php echo htmlspecialchars($u["name"]); ?></td>
                                    <td><?php echo htmlspecialchars($u["email"]); ?></td>
                                    <td style="text-transform: capitalize;"><?php echo htmlspecialchars($u["role"]); ?></td>
                                    <td>
                                        <span class="status-<?php echo htmlspecialchars($u["status"]); ?>"><?php echo htmlspecialchars(ucfirst($u["status"])); ?></span>
                                    </td>
                                    <td>
                                        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" class="inline-form">
                                            <input type="hidden" name="id" value="<?php echo (int) $u["id"]; ?>">
                                            <input type="hidden" name="filter" value="<?php echo htmlspecialchars($filter); ?>">

                                            <?php if ($u["status"] === "active" || $u["status"] === "pending") { ?>
                                                <button type="submit" name="action" value="suspend"
                                                        class="action-btn reject-btn small-btn"
                                                        onclick="return confirm('Do you want to suspend this user?');">Suspend</button>
                                            <?php } else { ?>
                                                <button type="submit" name="action" value="reactivate"
                                                        class="action-btn approve-btn small-btn">Reactivate</button>
                                            <?php } ?>

                                            <button type="submit" name="action" value="delete"
                                                    class="action-btn danger-btn small-btn"
                                                    onclick="return confirm('Do you want to delete this user permanently?');">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="dashboard-section">
            <h2 class="section-title">Publisher Applications</h2>

            <div class="table-wrap">
                <table class="data-table" id="application-table">
                    <thead>
                        <tr>
                            <th>Applicant</th>
                            <th>Email</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="app-tbody">
                        <?php if (count($applications) === 0) { ?>
                            <tr>
                                <td colspan="5" style="text-align: center; color: #9CA3AF;">No applications yet.</td>
                            </tr>
                        <?php } else { ?>
                            <?php foreach ($applications as $app) { ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($app["applicant"]); ?></td>
                                    <td><?php echo htmlspecialchars($app["email"]); ?></td>
                                    <td><?php echo htmlspecialchars($app["message"]); ?></td>
                                    <td>
                                        <span class="status-<?php echo htmlspecialchars($app["status"]); ?>"><?php echo htmlspecialchars(ucfirst($app["status"])); ?></span>
                                    </td>
                                    <td>
                                        <?php if ($app["status"] === "pending") { ?>
                                            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" class="inline-form">
                                                <input type="hidden" name="id" value="<?php echo (int) $app["id"]; ?>">
                                                <input type="hidden" name="filter" value="<?php echo htmlspecialchars($filter); ?>">
                                                <button type="submit" name="action" value="approve"
                                                        class="action-btn approve-btn">Approve</button>
                                                <button type="submit" name="action" value="reject"
                                                        class="action-btn reject-btn"
                                                        onclick="return confirm('Do you want to reject this application?');">Reject</button>
                                            </form>
                                        <?php } else { ?>
                                            <span style="color: #9CA3AF; font-size: 0.85rem;">Resolved</span>
                                        <?php } ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>

    </main>
</body>
</html>