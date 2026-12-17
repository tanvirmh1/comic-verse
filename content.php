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
    "all"   => "All",
    "comic" => "Comics",
    "novel" => "Novels"
];

$messages = [
    "approved" => "Content approved successfully!",
    "rejected" => "Content rejected.",
    "deleted"  => "Series deleted successfully!"
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = test_input($_POST["action"] ?? "");
    $id = test_input($_POST["id"] ?? "");
    $filter = test_input($_POST["filter"] ?? "all");

    if (!in_array($filter, ["all", "comic", "novel"], true)) {
        $filter = "all";
    }

    if (!in_array($action, ["approve", "reject", "delete"], true)) {
        $errors["general"] = "Invalid action.";
    }

    $id = filter_var($id, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
    if ($id === false) {
        $errors["general"] = "Invalid series ID.";
    }

    if (count($errors) == 0) {
        if ($action === "approve") {
            $stmt = $conn->prepare("UPDATE comics SET status = 'approved' WHERE id = ?");
            $done = "approved";
        } elseif ($action === "reject") {
            $stmt = $conn->prepare("UPDATE comics SET status = 'rejected' WHERE id = ?");
            $done = "rejected";
        } else {
            $stmt = $conn->prepare("DELETE FROM comics WHERE id = ?");
            $done = "deleted";
        }
        $stmt->bind_param("i", $id);
        $stmt->execute();

        header("Location: content.php?filter=" . $filter . "&msg=" . $done);
        exit();
    }

}

$filter = $filter ?? ($_GET["filter"] ?? "all");
if (!is_string($filter) || !isset($filters[$filter])) {
    $filter = "all";
}

$msgKey = $_GET["msg"] ?? "";
$message = (is_string($msgKey) && isset($messages[$msgKey])) ? $messages[$msgKey] : "";

if ($filter === "comic" || $filter === "novel") {
    $stmt = $conn->prepare("SELECT id, title, publisher, type, chapters FROM comics WHERE status = 'pending' AND LOWER(type) = ? ORDER BY id");
    $stmt->bind_param("s", $filter);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT id, title, publisher, type, chapters FROM comics WHERE status = 'pending' ORDER BY id");
}
$pendingComics = $result->fetch_all(MYSQLI_ASSOC);

$comics = $conn->query("SELECT id, title, publisher, type, chapters, status FROM comics ORDER BY id")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ComicVerse · Content Management</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="content.css">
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
            <a href="content.php" class="active">Content Management</a>
            <a href="moderation.php">Moderation</a>
            <a href="announcements.php">Announcements</a>
        </nav>
        <a href="#" class="logout-link">Logout</a>
    </aside>

    <main class="main-content">
        <header class="top-header">
            <h1>Content Management</h1>
            <p>Review submitted comics & novels, manage chapters and tags.</p>
        </header>

        <?php if (isset($errors["general"])) { ?>
            <p class="error"><?php echo $errors["general"]; ?></p>
        <?php } ?>

        <?php if ($message !== "") { ?>
            <p class="message"><?php echo htmlspecialchars($message); ?></p>
        <?php } ?>

        <section class="dashboard-section">
            <h2>Pending Approvals</h2>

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
                            <th>Title</th>
                            <th>Publisher</th>
                            <th>Type</th>
                            <th>Chapters</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="pending-tbody">
                        <?php if (count($pendingComics) === 0) { ?>
                            <tr>
                                <td colspan="7" style="text-align: center; color: #9CA3AF;">No pending content.</td>
                            </tr>
                        <?php } else { ?>
                            <?php foreach ($pendingComics as $c) { ?>
                                <tr>
                                    <td><?php echo (int) $c["id"]; ?></td>
                                    <td><?php echo htmlspecialchars($c["title"]); ?></td>
                                    <td><?php echo htmlspecialchars($c["publisher"]); ?></td>
                                    <td class="type-cell"><?php echo htmlspecialchars($c["type"]); ?></td>
                                    <td><?php echo (int) $c["chapters"]; ?></td>
                                    <td><span class="status-pending">Pending</span></td>
                                    <td>
                                        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" class="inline-form">
                                            <input type="hidden" name="id" value="<?php echo (int) $c["id"]; ?>">
                                            <input type="hidden" name="filter" value="<?php echo htmlspecialchars($filter); ?>">
                                            <button type="submit" name="action" value="approve"
                                                    class="action-btn approve-btn small-btn">Approve</button>
                                            <button type="submit" name="action" value="reject"
                                                    class="action-btn reject-btn small-btn"
                                                    onclick="return confirm('Do you want to reject this content?');">Reject</button>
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
            <h2>All Series</h2>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Publisher</th>
                            <th>Type</th>
                            <th>Chapters</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="all-tbody">
                        <?php if (count($comics) === 0) { ?>
                            <tr>
                                <td colspan="7" style="text-align: center; color: #9CA3AF;">No series yet.</td>
                            </tr>
                        <?php } else { ?>
                            <?php foreach ($comics as $c) { ?>
                                <tr>
                                    <td><?php echo (int) $c["id"]; ?></td>
                                    <td><?php echo htmlspecialchars($c["title"]); ?></td>
                                    <td><?php echo htmlspecialchars($c["publisher"]); ?></td>
                                    <td class="type-cell"><?php echo htmlspecialchars($c["type"]); ?></td>
                                    <td><?php echo (int) $c["chapters"]; ?></td>
                                    <td>
                                        <span class="status-<?php echo htmlspecialchars($c["status"]); ?>"><?php echo htmlspecialchars(ucfirst($c["status"])); ?></span>
                                    </td>
                                    <td>
                                        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" class="inline-form">
                                            <input type="hidden" name="id" value="<?php echo (int) $c["id"]; ?>">
                                            <input type="hidden" name="filter" value="<?php echo htmlspecialchars($filter); ?>">
                                            <button type="submit" name="action" value="delete"
                                                    class="action-btn danger-btn small-btn"
                                                    onclick="return confirm('Do you want to delete this series permanently?');">Delete</button>
                                        </form>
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