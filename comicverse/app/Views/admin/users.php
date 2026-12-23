<?php
$pageTitle = "ComicVerse Admin — User Management";
$active = "users";
require __DIR__ . "/../layouts/header.php";
require __DIR__ . "/../layouts/sidebar.php";
?>

    <main class="main-content" id="mainContent">

        <header class="top-header">
            <h1>User Management</h1>
            <p>Review registered users and approve publisher applications.</p>
        </header>

        <section class="dashboard-section">
            <h2 class="section-title">All Users</h2>

            <div class="filter-bar">
                <button class="filter-btn active-filter" data-filter="all">All</button>
                <button class="filter-btn" data-filter="reader">Readers</button>
                <button class="filter-btn" data-filter="publisher">Publishers</button>
                <button class="filter-btn" data-filter="suspended">Suspended</button>
            </div>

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
                    </tbody>
                </table>
            </div>
        </section>

    </main>

<?php require __DIR__ . "/../layouts/footer.php"; ?>
