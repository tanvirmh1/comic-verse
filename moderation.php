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
    "all"      => "All",
    "comment"  => "Comments",
    "content"  => "Content",
    "resolved" => "Resolved"
];

$messages = [
    "resolved" => "Report resolved successfully!",
    "deleted"  => "Report deleted successfully!"
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = test_input($_POST["action"] ?? "");
    $id = test_input($_POST["id"] ?? "");
    $filter = test_input($_POST["filter"] ?? "all");

    if (!in_array($filter, ["all", "comment", "content", "resolved"], true)) {
        $filter = "all";
    }

    if (!in_array($action, ["resolve", "delete"], true)) {
        $errors["general"] = "Invalid action.";
    }

    $id = filter_var($id, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
    if ($id === false) {
        $errors["general"] = "Invalid report ID.";
    }

    if (count($errors) == 0) {
        if ($action === "resolve") {
            $stmt = $conn->prepare("UPDATE reports SET status = 'resolved' WHERE id = ?");
            $done = "resolved";
        } else {
            $stmt = $conn->prepare("DELETE FROM reports WHERE id = ?");
            $done = "deleted";
        }
        $stmt->bind_param("i", $id);
        $stmt->execute();

        header("Location: moderation.php?filter=" . $filter . "&msg=" . $done);
        exit();
    }

}

$filter = $filter ?? ($_GET["filter"] ?? "all");
if (!is_string($filter) || !isset($filters[$filter])) {
    $filter = "all";
}

$msgKey = $_GET["msg"] ?? "";
$message = (is_string($msgKey) && isset($messages[$msgKey])) ? $messages[$msgKey] : "";

if ($filter === "comment" || $filter === "content") {
    $stmt = $conn->prepare("SELECT id, type, author, target, reason, status FROM reports WHERE type = ? ORDER BY id");
    $stmt->bind_param("s", $filter);
    $stmt->execute();
    $result = $stmt->get_result();
} elseif ($filter === "resolved") {
    $result = $conn->query("SELECT id, type, author, target, reason, status FROM reports WHERE status = 'resolved' ORDER BY id");
} else {
    $result = $conn->query("SELECT id, type, author, target, reason, status FROM reports ORDER BY id");
}
$reports = $result->fetch_all(MYSQLI_ASSOC);

$counts = $conn->query(
    "SELECT COUNT(*) AS total,
            SUM(status = 'pending')  AS pending,
            SUM(status = 'resolved') AS resolved
     FROM reports"
)->fetch_assoc();

$totalCount = (int) $counts["total"];
$pendingCount = (int) $counts["pending"];
$resolvedCount = (int) $counts["resolved"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ComicVerse · Moderation</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="moderation.css">
</head>
<body>
    <aside class="sidebar">
        <div class="logo">
            <h2>ComicVerse</h2>
            <p>Admin Panel</p>
        </div>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="users.php">User Management</a>
            <a href="content.php">Content Management</a>
            <a href="moderation.php" class="active">Moderation</a>
            <a href="announcements.php">Announcements</a>
        </nav>
        <a href="#" class="logout-link">Logout</a>
    </aside>

    <main class="main-content">
        <header class="top-header">
            <h1>Moderation</h1>
            <p>Review reported comments and content, then dismiss, warn or delete.</p>
        </header>

        <?php if (isset($errors["general"])) { ?>
            <p class="error"><?php echo $errors["general"]; ?></p>
        <?php } ?>

        <?php if ($message !== "") { ?>
            <p class="message"><?php echo htmlspecialchars($message); ?></p>
        <?php } ?>

        <section class="dashboard-section">
            <h2>Report Overview</h2>
            <div class="card-container">
                <div class="dashboard-card">
                    <h3>Total Reports</h3>
                    <p id="stat-total"><?php echo $totalCount; ?></p>
                </div>
                <div class="dashboard-card">
                    <h3>Pending Review</h3>
                    <p id="stat-pending"><?php echo $pendingCount; ?></p>
                </div>
                <div class="dashboard-card">
                    <h3>Resolved</h3>
                    <p id="stat-resolved"><?php echo $resolvedCount; ?></p>
                </div>
            </div>
        </section>

        <section class="dashboard-section">
            <h2>Reported Items</h2>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="GET" class="filter-bar">
                <?php foreach ($filters as $key => $label) { ?>
                    <button type="submit" name="filter" value="<?php echo $key; ?>"
                            class="filter-btn<?php if ($filter === $key) echo " active-filter"; ?>"><?php echo $label; ?></button>
                <?php } ?>
            </form>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Type</th>
                            <th>Reported By</th>
                            <th>Target</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="report-tbody">
                        <?php if (count($reports) === 0) { ?>
                            <tr>
                                <td colspan="7" style="text-align: center; color: #9CA3AF;">No reports match this filter.</td>
                            </tr>
                        <?php } else { ?>
                            <?php foreach ($reports as $r) { ?>
                                <tr>
                                    <td><?php echo (int) $r["id"]; ?></td>
                                    <td style="text-transform: capitalize;"><?php echo htmlspecialchars($r["type"]); ?></td>
                                    <td><?php echo htmlspecialchars($r["author"]); ?></td>
                                    <td><?php echo htmlspecialchars($r["target"]); ?></td>
                                    <td><?php echo htmlspecialchars($r["reason"]); ?></td>
                                    <td>
                                        <?php if ($r["status"] === "pending") { ?>
                                            <span class="status-pending">Pending</span>
                                        <?php } else { ?>
                                            <span class="status-approved">Resolved</span>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <?php if ($r["status"] === "pending") { ?>
                                            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" class="inline-form">
                                                <input type="hidden" name="id" value="<?php echo (int) $r["id"]; ?>">
                                                <input type="hidden" name="filter" value="<?php echo htmlspecialchars($filter); ?>">
                                                <button type="submit" name="action" value="resolve"
                                                        class="action-btn approve-btn small-btn">Resolve</button>
                                                <button type="submit" name="action" value="delete"
                                                        class="action-btn danger-btn small-btn"
                                                        onclick="return confirm('Do you want to delete this report?');">Delete</button>
                                            </form>
                                        <?php } else { ?>
                                            <span style="color: #9CA3AF; font-size: 0.85rem;">No action needed</span>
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