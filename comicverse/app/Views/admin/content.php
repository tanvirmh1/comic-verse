<?php
$pageTitle = "ComicVerse · Content Management";
$active = "content";
require __DIR__ . "/../layouts/header.php";
require __DIR__ . "/../layouts/sidebar.php";
?>

    <main class="main-content" id="mainContent">
        <header class="top-header">
            <h1>Content Management</h1>
            <p>Review submitted comics &amp; novels, manage chapters and tags.</p>
        </header>

        <section class="dashboard-section">
            <h2>Pending Approvals</h2>

            <div class="filter-bar">
                <button class="filter-btn active-filter" data-filter="all">All</button>
                <button class="filter-btn" data-filter="comic">Comics</button>
                <button class="filter-btn" data-filter="novel">Novels</button>
            </div>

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
                    <tbody id="pending-tbody"></tbody>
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
                    <tbody id="all-tbody"></tbody>
                </table>
            </div>
        </section>
    </main>

<?php require __DIR__ . "/../layouts/footer.php"; ?>
