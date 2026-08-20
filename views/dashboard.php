<?php

$username = htmlspecialchars($_SESSION['username']);
$role = htmlspecialchars($_SESSION['role'] ?? 'Standard User');
$email = htmlspecialchars($_SESSION['email'] ?? 'user@example.com');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <style>
        :root {
            --bg-color: #f0f2f5;
            --card-bg: #ffffff;
            --text-main: #1f2937;
            --text-muted: #6b7280;
            --primary: #2563eb;
            --danger: #d93025;
            --border: #e5e7eb;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background: var(--bg-color);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            background: var(--card-bg);
            border-right: 1px solid var(--border);
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand {
            font-size: 1.25rem;
            font-weight: bold;
            margin-bottom: 32px;
            color: var(--primary);
        }

        .nav-links {
            list-style: none;
        }

        .nav-links li {
            margin-bottom: 12px;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-muted);
            font-weight: 500;
            display: block;
            padding: 8px 12px;
            border-radius: 6px;
            transition: 0.2s;
        }

        .nav-links a.active, .nav-links a:hover {
            background: #eff6ff;
            color: var(--primary);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 40px;
            overflow-y: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }

        .btn {
            display: inline-block;
            padding: 8px 16px;
            background: var(--danger);
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            font-size: 0.9rem;
            transition: opacity 0.2s;
        }

        .btn:hover {
            opacity: 0.9;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }

        .card {
            background: var(--card-bg);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border);
        }

        .card-label {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .card-value {
            font-size: 1.75rem;
            font-weight: bold;
        }

        /* Data Section */
        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
        }

        .table-card {
            background: var(--card-bg);
            border-radius: 8px;
            border: 1px solid var(--border);
            padding: 20px;
        }

        .table-card h3, .profile-card h3 {
            margin-bottom: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.9rem;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid var(--border);
        }

        th {
            color: var(--text-muted);
            font-weight: 600;
        }

        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: bold;
        }

        .badge-success { background: #dcfce7; color: #166534; }
        .badge-pending { background: #fef9c3; color: #854d0e; }

        .profile-card p {
            font-size: 0.9rem;
            margin-bottom: 12px;
            color: var(--text-muted);
        }

        .profile-card strong {
            color: var(--text-main);
        }
    </style>
</head>
<body>

    <!-- Sidebar Navigation -->
    <aside class="sidebar">
        <div>
            <div class="brand">AppPanel</div>
            <ul class="nav-links">
                <li><a href="#" class="active">Overview</a></li>
                <li><a href="#">Analytics</a></li>
                <li><a href="#">Settings</a></li>
            </ul>
        </div>
        <div>
            <a href="index.php?action=logout" class="btn" style="width: 100%; text-align: center;">Logout</a>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="main-content">
        <div class="header">
            <div>
                <h2>Dashboard</h2>
                <p style="color: var(--text-muted);">Welcome back, <strong><?php echo $username; ?></strong></p>
            </div>
            <a href="index.php?action=logout" class="btn">Logout</a>
        </div>

        <!-- Metric Cards -->
        <div class="stats-grid">
            <div class="card">
                <div class="card-label">Total Projects</div>
                <div class="card-value">12</div>
            </div>
            <div class="card">
                <div class="card-label">Tasks Pending</div>
                <div class="card-value">5</div>
            </div>
            <div class="card">
                <div class="card-label">System Status</div>
                <div class="card-value" style="color: #16a34a; font-size: 1.25rem; line-height: 2.1rem;">Operational</div>
            </div>
        </div>

        <!-- Details & Activity Section -->
        <div class="content-grid">
            <!-- Activity Table -->
            <div class="table-card">
                <h3>Recent Activity</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Activity</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Updated profile details</td>
                            <td>Today, 10:45 AM</td>
                            <td><span class="badge badge-success">Completed</span></td>
                        </tr>
                        <tr>
                            <td>Password change request</td>
                            <td>Yesterday</td>
                            <td><span class="badge badge-success">Completed</span></td>
                        </tr>
                        <tr>
                            <td>API Token Generation</td>
                            <td>3 days ago</td>
                            <td><span class="badge badge-pending">Pending</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Profile Summary Card -->
            <div class="card profile-card">
                <h3>User Info</h3>
                <p><strong>Username:</strong> <?php echo $username; ?></p>
                <p><strong>Email:</strong> <?php echo $email; ?></p>
                <p><strong>Role:</strong> <?php echo $role; ?></p>
                <p><strong>Last Login:</strong> <?php echo date('M j, Y, g:i a'); ?></p>
            </div>
        </div>
    </main>

</body>
</html>