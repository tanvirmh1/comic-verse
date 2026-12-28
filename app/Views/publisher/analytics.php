<?php require __DIR__ . "/header.php"; ?>
<p class="card" style="margin-bottom:20px">Sample data: view tracking is not stored yet.</p>
<div class="analytics-section">
    <div class="page-header">
        <h1>Analytics Overview</h1>
        <p>Track your performance and reader engagement across all your series.</p>
    </div>

    <!-- Top Metrics Cards (Spans removed) -->
    <div class="stats-grid">
        <div class="stat-card fade-up">
            <h3>Total Views (30 Days)</h3>
            <p>45.2K</p>
        </div>
        <div class="stat-card fade-up" style="animation-delay:0.1s">
            <h3>Avg. Read Time</h3>
            <p>4m 32s</p>
        </div>
        <div class="stat-card fade-up" style="animation-delay:0.2s">
            <h3>New Followers</h3>
            <p>1,240</p>
        </div>
        <div class="stat-card fade-up" style="animation-delay:0.3s">
            <h3>Average Rating</h3>
            <p>★ 4.7</p>
        </div>
    </div>

    <!-- Middle Section: Chart (Full Width) -->
    <div class="card fade-up" style="animation-delay:0.4s; margin-bottom: 20px;">
        <div class="card-header">
            <h2>Views by Series (Last 30 Days)</h2>
        </div>
        <div class="chart-container">
            <div class="chart-bar-wrapper">
                <div class="chart-label">Shadow Realm Chronicles</div>
                <div class="chart-bar-bg">
                    <div class="chart-bar-fill" style="width: 85%;">85.2K</div>
                </div>
            </div>
            <div class="chart-bar-wrapper">
                <div class="chart-label">Moonlit Sword Saga</div>
                <div class="chart-bar-bg">
                    <div class="chart-bar-fill" style="width: 45%; background: #a78bfa;">24.1K</div>
                </div>
            </div>
            <div class="chart-bar-wrapper">
                <div class="chart-label">Iron Blossom</div>
                <div class="chart-bar-bg">
                    <div class="chart-bar-fill" style="width: 25%; background: #c4b5fd;">12.5K</div>
                </div>
            </div>
            <div class="chart-bar-wrapper">
                <div class="chart-label">Void Monarch</div>
                <div class="chart-bar-bg">
                    <div class="chart-bar-fill" style="width: 10%; background: #ddd6fe;">2.7K</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Section: Top Chapters Table -->
    <div class="card fade-up" style="animation-delay:0.5s;">
        <div class="card-header">
            <h2>Top Performing Chapters</h2>
        </div>
        <div class="table-container">
            <table class="compact-table">
                <thead>
                    <tr>
                        <th>Series</th>
                        <th>Chapter</th>
                        <th>Views</th>
                        <th>Read Time</th>
                        <th>Comments</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Shadow Realm Chronicles</td>
                        <td>Chapter 45</td>
                        <td>12.4K</td>
                        <td>6m 15s</td>
                        <td>145</td>
                    </tr>
                    <tr>
                        <td>Shadow Realm Chronicles</td>
                        <td>Chapter 44</td>
                        <td>10.1K</td>
                        <td>5m 50s</td>
                        <td>98</td>
                    </tr>
                    <tr>
                        <td>Moonlit Sword Saga</td>
                        <td>Chapter 12</td>
                        <td>8.5K</td>
                        <td>4m 30s</td>
                        <td>210</td>
                    </tr>
                    <tr>
                        <td>Iron Blossom</td>
                        <td>Chapter 3</td>
                        <td>4.2K</td>
                        <td>3m 10s</td>
                        <td>45</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require __DIR__ . "/footer.php"; ?>
