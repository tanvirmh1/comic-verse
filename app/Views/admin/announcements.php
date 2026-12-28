<?php
$pageTitle = "ComicVerse · Announcements";
$active = "announcements";
require __DIR__ . "/../layouts/header.php";
require __DIR__ . "/../layouts/sidebar.php";
?>

    <main class="main-content" id="mainContent">
        <header class="top-header">
            <h1>Announcements And Featured Content</h1>
        </header>

        <section class="dashboard-section">
            <h2>Post New Announcement</h2>

            <form class="announcement-form" id="announcementForm" novalidate>
                <div class="form-group">
                    <label for="title">Announcement Title</label>
                    <input type="text" id="title" class="form-control" placeholder="Give the Title">
                    <span class="error" id="titleError"></span>
                </div>

                <div class="form-group">
                    <label for="body">Message</label>
                    <textarea id="body" class="form-control" placeholder="Write the announcement details here..."></textarea>
                    <span class="error" id="bodyError"></span>
                </div>

                <div class="checkbox-group">
                    <input type="checkbox" id="featured">
                    <label for="featured">Pin this to the Featured Banner on the homepage</label>
                </div>
                <span class="error" id="featuredError"></span>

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
                    </tbody>
                </table>
            </div>
        </section>
    </main>

<?php require __DIR__ . "/../layouts/footer.php"; ?>
