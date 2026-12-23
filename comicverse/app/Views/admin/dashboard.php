<?php
$pageTitle = "ComicVerse - Admin Dashboard";
$active = "dashboard";
require __DIR__ . "/../layouts/header.php";
require __DIR__ . "/../layouts/sidebar.php";
?>

    <main class="main-content" id="mainContent">

        <header class="top-header">
            <h1>Admin Dashboard</h1>
            <p id="greeting">Welcome, <?php echo htmlspecialchars($_SESSION["user_name"] ?? "Admin"); ?>!</p>
        </header>

        <section class="dashboard-section">
            <h2>Website Overview</h2>

            <div class="card-container">
                <div class="dashboard-card">
                    <h3>Total Users</h3>
                    <p id="stat-users">0</p>
                </div>

                <div class="dashboard-card">
                    <h3>Total Comics</h3>
                    <p id="stat-series">0</p>
                </div>

                <div class="dashboard-card">
                    <h3>Pending Approvals</h3>
                    <p id="stat-pending">0</p>
                </div>

                <div class="dashboard-card">
                    <h3>Reported Content</h3>
                    <p id="stat-reports">0</p>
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
                    </tbody>
                </table>
            </div>
        </section>

        <section class="dashboard-section">
            <h2>Recent Activity</h2>
            <div class="activity-box">
                <ul id="activity-list" class="activity-list">
                </ul>
            </div>
        </section>

    </main>

<?php require __DIR__ . "/../layouts/footer.php"; ?>
