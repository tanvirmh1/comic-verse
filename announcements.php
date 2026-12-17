<?php
require_once "config.php";

function test_input($data) {
    if (!is_string($data)) {
        return "";
    }
    return stripslashes(trim($data));
}

$errors = [];
$old = [];

$messages = [
    "posted"  => "Announcement posted successfully!",
    "deleted" => "Announcement deleted successfully!"
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (isset($_POST["delete_id"])) {
        $id = filter_var(test_input($_POST["delete_id"]), FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);

        if ($id === false) {
            $errors["general"] = "Invalid announcement ID.";
        } else {
            $stmt = $conn->prepare("DELETE FROM announcements WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();

            header("Location: announcements.php?msg=deleted");
            exit();
        }
    }
    else {
        $title = test_input($_POST["title"] ?? "");
        $body = test_input($_POST["body"] ?? "");
        $featured = test_input($_POST["featured"] ?? "");

        if ($title === "") {
            $errors["title"] = "Please enter an announcement title.";
        } elseif (mb_strlen($title) > 100) {
            $errors["title"] = "Title must be 100 characters or less.";
        }

        if ($body === "") {
            $errors["body"] = "Please enter the announcement message.";
        } elseif (mb_strlen($body) > 1000) {
            $errors["body"] = "Message must be 1000 characters or less.";
        }

        if ($featured !== "" && $featured !== "yes") {
            $errors["featured"] = "Invalid featured value.";
        }

        if (count($errors) == 0) {
            $featuredInt = ($featured === "yes") ? 1 : 0;

            $stmt = $conn->prepare("INSERT INTO announcements (title, body, featured) VALUES (?, ?, ?)");
            $stmt->bind_param("ssi", $title, $body, $featuredInt);
            $stmt->execute();

            header("Location: announcements.php?msg=posted");
            exit();
        }

        $old = [
            "title" => $title,
            "body" => $body,
            "featured" => $featured
        ];
    }
}

$msgKey = $_GET["msg"] ?? "";
$message = (is_string($msgKey) && isset($messages[$msgKey])) ? $messages[$msgKey] : "";

$announcements = $conn->query("SELECT id, title, body, featured FROM announcements ORDER BY id")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ComicVerse · Announcements</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="announcements.css">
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
            <a href="moderation.php">Moderation</a>
            <a href="announcements.php" class="active">Announcements</a>
        </nav>
        <a href="#" class="logout-link">Logout</a>
    </aside>

    <main class="main-content">
        <header class="top-header">
            <h1>Announcements And Featured Content</h1>
        </header>

        <?php if ($message !== "") { ?>
            <p class="message"><?php echo htmlspecialchars($message); ?></p>
        <?php } ?>

        <section class="dashboard-section">
            <h2>Post New Announcement</h2>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" class="announcement-form" novalidate>
                <p class="error"><?php echo $errors["general"] ?? ""; ?></p>

                <div class="form-group">
                    <label for="ann-title">Announcement Title</label>
                    <input type="text" id="ann-title" name="title" class="form-control" placeholder="Give the Title"
                           value="<?php echo htmlspecialchars($old["title"] ?? ""); ?>">
                    <span class="error"><?php echo $errors["title"] ?? ""; ?></span>
                </div>

                <div class="form-group">
                    <label for="ann-body">Message</label>
                    <textarea id="ann-body" name="body" class="form-control" placeholder="Write the announcement details here..."><?php echo htmlspecialchars($old["body"] ?? ""); ?></textarea>
                    <span class="error"><?php echo $errors["body"] ?? ""; ?></span>
                </div>

                <div class="checkbox-group">
                    <input type="checkbox" id="ann-featured" name="featured" value="yes"
                        <?php if (($old["featured"] ?? "") === "yes") echo "checked"; ?>>
                    <label for="ann-featured">Pin this to the Featured Banner on the homepage</label>
                </div>

                <button type="submit" class="btn-primary" id="post-ann-btn">Post Announcement</button>
            </form>
        </section>

        <section class="dashboard-section">
            <h2>Recent Announcements</h2>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Message</th>
                            <th>Featured</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="ann-tbody">
                        <?php if (count($announcements) === 0) { ?>
                            <tr>
                                <td colspan="5" style="text-align: center; color: #9CA3AF;">No announcements yet.</td>
                            </tr>
                        <?php } else { ?>
                            <?php foreach ($announcements as $a) { ?>
                                <tr>
                                    <td><?php echo (int) $a["id"]; ?></td>
                                    <td style="font-weight: 600;"><?php echo htmlspecialchars($a["title"]); ?></td>
                                    <td style="color: #9CA3AF;"><?php echo nl2br(htmlspecialchars($a["body"])); ?></td>
                                    <td>
                                        <?php if ($a["featured"] == 1) { ?>
                                            <span class="status-active">Yes</span>
                                        <?php } else { ?>
                                            <span style="color: #9CA3AF; font-size: 0.85rem;">No</span>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" class="inline-form">
                                            <input type="hidden" name="delete_id" value="<?php echo (int) $a["id"]; ?>">
                                            <button type="submit" class="action-btn danger-btn small-btn"
                                                    onclick="return confirm('Are you sure you want to delete this announcement?');">Delete</button>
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