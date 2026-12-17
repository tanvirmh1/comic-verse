<?php
require_once "config.php";

function test_input($data) {
    if (!is_string($data)) {
        return "";
    }
    return stripslashes(trim($data));
}

$errors = [];

$messages = [
    "approved" => "Application approved successfully!",
    "rejected" => "Application rejected."
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = test_input($_POST["action"] ?? "");
    $id = test_input($_POST["id"] ?? "");

    if (!in_array($action, ["approve", "reject"], true)) {
        $errors["general"] = "Invalid action.";
    }

    $id = filter_var($id, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
    if ($id === false) {
        $errors["general"] = "Invalid application ID.";
    }

    if (count($errors) == 0) {
        $stmt = $conn->prepare("SELECT email FROM applications WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $app = $stmt->get_result()->fetch_assoc();

        if (!$app) {
            $errors["general"] = "Application not found.";
        }
    }

    if (count($errors) == 0) {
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

        header("Location: dashboard.php?msg=" . $done);
        exit();
    }

}

$msgKey = $_GET["msg"] ?? "";
$message = (is_string($msgKey) && isset($messages[$msgKey])) ? $messages[$msgKey] : "";

$statUsers = (int) $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
$statSeries = (int) $conn->query("SELECT COUNT(*) FROM comics")->fetch_row()[0];

$pendingApps = (int) $conn->query("SELECT COUNT(*) FROM applications WHERE status = 'pending'")->fetch_row()[0];
$pendingComics = (int) $conn->query("SELECT COUNT(*) FROM comics WHERE status = 'pending'")->fetch_row()[0];
$pendingReports = (int) $conn->query("SELECT COUNT(*) FROM reports WHERE status = 'pending'")->fetch_row()[0];

$statPending = $pendingApps + $pendingComics;
$statReports = $pendingReports;

$pendingApplications = $conn->query("SELECT id, applicant, email, message FROM applications WHERE status = 'pending' ORDER BY id")->fetch_all(MYSQLI_ASSOC);

$items = [];

foreach ($pendingApplications as $pa) {
    $items[] = "📝 " . $pa["applicant"] . " applied for publisher status.";
}

$approvedComics = $conn->query("SELECT title FROM comics WHERE status = 'approved' ORDER BY id")->fetch_all(MYSQLI_ASSOC);
foreach ($approvedComics as $comic) {
    $items[] = "✅ Comic \"" . $comic["title"] . "\" approved.";
}

$pendingReportRows = $conn->query("SELECT target, reason FROM reports WHERE status = 'pending' ORDER BY id")->fetch_all(MYSQLI_ASSOC);
foreach ($pendingReportRows as $report) {
    $items[] = "🚩 Report on \"" . $report["target"] . "\" - " . $report["reason"];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ComicVerse - Admin Dashboard</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
    <aside class="sidebar">
        <div class="logo">
            <h2>ComicVerse</h2>
            <p>Admin Panel</p>
        </div>

        <nav>
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="users.php">User Management</a>
            <a href="content.php">Content Management</a>
            <a href="moderation.php">Moderation</a>
            <a href="announcements.php">Announcements</a>
        </nav>

        <a href="#" class="logout-link">Logout</a>
    </aside>

    <main class="main-content">

        <header class="top-header">
            <h1>Admin Dashboard</h1>
            <p>Welcome, Admin!</p>
        </header>

        <?php if (isset($errors["general"])) { ?>
            <p class="error"><?php echo $errors["general"]; ?></p>
        <?php } ?>

        <?php if ($message !== "") { ?>
            <p class="message"><?php echo htmlspecialchars($message); ?></p>
        <?php } ?>

        <section class="dashboard-section">
            <h2>Website Overview</h2>

            <div class="card-container">
                <div class="dashboard-card">
                    <h3>Total Users</h3>
                    <p id="stat-users"><?php echo $statUsers; ?></p>
                </div>

                <div class="dashboard-card">
                    <h3>Total Comics</h3>
                    <p id="stat-series"><?php echo $statSeries; ?></p>
                </div>

                <div class="dashboard-card">
                    <h3>Pending Approvals</h3>
                    <p id="stat-pending"><?php echo $statPending; ?></p>
                </div>

                <div class="dashboard-card">
                    <h3>Reported Content</h3>
                    <p id="stat-reports"><?php echo $statReports; ?></p>
                </div>
            </div>
        </section>

        <section class="dashboard-section">
            <h2>Pending Publisher Applications</h2>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Applicant</th>
                            <th>Email</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="pending-apps-body">
                        <?php if (count($pendingApplications) === 0) { ?>
                            <tr>
                                <td colspan="5" style="text-align: center; color: #9CA3AF;">No pending applications.</td>
                            </tr>
                        <?php } else { ?>
                            <?php foreach ($pendingApplications as $app) { ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($app["applicant"]); ?></td>
                                    <td><?php echo htmlspecialchars($app["email"]); ?></td>
                                    <td><?php echo htmlspecialchars($app["message"]); ?></td>
                                    <td><span class="status-pending">Pending</span></td>
                                    <td>
                                        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" class="inline-form">
                                            <input type="hidden" name="id" value="<?php echo (int) $app["id"]; ?>">
                                            <button type="submit" name="action" value="approve"
                                                    class="action-btn approve-btn">Approve</button>
                                            <button type="submit" name="action" value="reject"
                                                    class="action-btn reject-btn"
                                                    onclick="return confirm('Do you want to reject this application?');">Reject</button>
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
            <h2>Recent Activity</h2>
            <div class="activity-box">
                <ul id="activity-list" class="activity-list">
                    <?php if (count($items) === 0) { ?>
                        <li style="color: #9CA3AF;">No recent activity available.</li>
                    <?php } else { ?>
                        <?php foreach ($items as $text) { ?>
                            <li><?php echo htmlspecialchars($text); ?></li>
                        <?php } ?>
                    <?php } ?>
                </ul>
            </div>
        </section>

    </main>
</body>
</html>