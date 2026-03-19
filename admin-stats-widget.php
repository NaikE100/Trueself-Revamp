<?php
session_start();

// Simple admin check (you can enhance this with proper authentication)
$admin_password = "trueself2024"; // Change this to a secure password
$is_admin = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

if (!$is_admin) {
    if (isset($_POST['password']) && $_POST['password'] === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        $is_admin = true;
    } else {
        // Show login form
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>TrueSelf Admin - Login</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    margin: 0;
                    padding: 20px;
                    min-height: 100vh;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }
                .login-container {
                    background: white;
                    padding: 40px;
                    border-radius: 10px;
                    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
                    text-align: center;
                    max-width: 400px;
                    width: 100%;
                }
                .login-container h1 {
                    color: #333;
                    margin-bottom: 30px;
                }
                input[type="password"] {
                    width: 100%;
                    padding: 15px;
                    border: 2px solid #ddd;
                    border-radius: 5px;
                    font-size: 16px;
                    margin-bottom: 20px;
                    box-sizing: border-box;
                }
                button {
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    color: white;
                    border: none;
                    padding: 15px 30px;
                    border-radius: 5px;
                    font-size: 16px;
                    cursor: pointer;
                    width: 100%;
                }
                button:hover {
                    opacity: 0.9;
                }
            </style>
        </head>
        <body>
            <div class="login-container">
                <h1>🔐 TrueSelf Admin</h1>
                <form method="POST">
                    <input type="password" name="password" placeholder="Enter admin password" required>
                    <button type="submit">Login</button>
                </form>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
}

// Admin is logged in, show dashboard
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrueSelf Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #1a1a1a;
            color: white;
            margin: 0;
            padding: 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #333;
        }
        .header h1 {
            margin: 0;
            color: #ff6b6b;
        }
        .logout-btn {
            background: #ff4444;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: #2a2a2a;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            border: 1px solid #333;
        }
        .stat-number {
            font-size: 2.5em;
            font-weight: bold;
            color: #ff6b6b;
            margin-bottom: 10px;
        }
        .stat-label {
            color: #ccc;
            font-size: 14px;
        }
        .stat-change {
            font-size: 12px;
            margin-top: 5px;
        }
        .positive { color: #44ff44; }
        .negative { color: #ff4444; }
        
        .section {
            background: #2a2a2a;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .section h2 {
            color: #ff6b6b;
            margin-top: 0;
        }
        
        .recent-entries {
            display: grid;
            gap: 10px;
        }
        .entry-item {
            background: #3a3a3a;
            padding: 15px;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .entry-info {
            flex: 1;
        }
        .entry-name {
            font-weight: bold;
            color: #ff6b6b;
        }
        .entry-email {
            color: #ccc;
            font-size: 12px;
        }
        .entry-date {
            color: #888;
            font-size: 12px;
        }
        
        .refresh-btn {
            background: #ff6b6b;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .refresh-btn:hover {
            background: #ff5252;
        }
        
        .status-indicator {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 10px;
        }
        .status-live { background: #44ff44; }
        .status-offline { background: #ff4444; }
        
        .chart-container {
            background: #3a3a3a;
            padding: 20px;
            border-radius: 5px;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📊 TrueSelf Admin Dashboard</h1>
        <div>
            <span class="status-indicator status-live"></span>
            <span id="connection-status">Live</span>
            <button class="refresh-btn" onclick="refreshStats()">🔄 Refresh</button>
            <a href="?logout=1" class="logout-btn">Logout</a>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number" id="total-entries">-</div>
            <div class="stat-label">Total Entries</div>
            <div class="stat-change" id="entries-change"></div>
        </div>
        <div class="stat-card">
            <div class="stat-number" id="charity-amount">R-</div>
            <div class="stat-label">Charity Amount</div>
            <div class="stat-change" id="charity-change"></div>
        </div>
        <div class="stat-card">
            <div class="stat-number" id="total-revenue">R-</div>
            <div class="stat-label">Total Revenue</div>
            <div class="stat-change" id="revenue-change"></div>
        </div>
        <div class="stat-card">
            <div class="stat-number" id="avg-daily">-</div>
            <div class="stat-label">Avg Daily Entries</div>
            <div class="stat-change" id="daily-change"></div>
        </div>
    </div>

    <div class="section">
        <h2>📈 Recent Entries</h2>
        <div id="recent-entries" class="recent-entries">
            <div style="text-align: center; color: #ccc;">Loading recent entries...</div>
        </div>
    </div>

    <div class="section">
        <h2>📅 Daily Performance (Last 7 Days)</h2>
        <div class="chart-container">
            <canvas id="dailyChart" width="400" height="200"></canvas>
        </div>
    </div>

    <div class="section">
        <h2>🔧 System Status</h2>
        <div id="system-status">
            <div style="color: #ccc;">Checking system status...</div>
        </div>
    </div>

    <script>
        let previousStats = null;
        
        async function refreshStats() {
            try {
                const response = await fetch('/api/stats.php');
                const data = await response.json();
                
                if (data.success) {
                    updateDashboard(data.stats);
                    document.getElementById('connection-status').textContent = 'Live';
                    document.querySelector('.status-indicator').className = 'status-indicator status-live';
                } else {
                    throw new Error(data.error || 'API Error');
                }
            } catch (error) {
                console.error('Dashboard Error:', error);
                document.getElementById('connection-status').textContent = 'Offline';
                document.querySelector('.status-indicator').className = 'status-indicator status-offline';
            }
        }
        
        function updateDashboard(stats) {
            // Update main stats
            document.getElementById('total-entries').textContent = stats.total_entries.toLocaleString();
            document.getElementById('charity-amount').textContent = `R${stats.charity_amount.toLocaleString()}`;
            document.getElementById('total-revenue').textContent = `R${(stats.total_entries * 70).toLocaleString()}`;
            
            // Calculate average daily entries
            if (stats.daily_stats && stats.daily_stats.length > 0) {
                const totalDays = stats.daily_stats.length;
                const totalDailyEntries = stats.daily_stats.reduce((sum, day) => sum + parseInt(day.daily_entries), 0);
                const avgDaily = (totalDailyEntries / totalDays).toFixed(1);
                document.getElementById('avg-daily').textContent = avgDaily;
            }
            
            // Show changes if we have previous stats
            if (previousStats) {
                const entriesChange = stats.total_entries - previousStats.total_entries;
                const charityChange = stats.charity_amount - previousStats.charity_amount;
                
                if (entriesChange > 0) {
                    document.getElementById('entries-change').textContent = `+${entriesChange} new`;
                    document.getElementById('entries-change').className = 'stat-change positive';
                }
                
                if (charityChange > 0) {
                    document.getElementById('charity-change').textContent = `+R${charityChange.toFixed(2)}`;
                    document.getElementById('charity-change').className = 'stat-change positive';
                }
            }
            
            // Update recent entries
            if (stats.recent_entries && stats.recent_entries.length > 0) {
                let entriesHtml = '';
                stats.recent_entries.forEach(entry => {
                    const date = new Date(entry.payment_date || entry.created_at).toLocaleDateString();
                    const time = new Date(entry.payment_date || entry.created_at).toLocaleTimeString();
                    entriesHtml += `
                        <div class="entry-item">
                            <div class="entry-info">
                                <div class="entry-name">${entry.name}</div>
                                <div class="entry-email">${entry.email}</div>
                            </div>
                            <div class="entry-date">${date} ${time}</div>
                        </div>
                    `;
                });
                document.getElementById('recent-entries').innerHTML = entriesHtml;
            } else {
                document.getElementById('recent-entries').innerHTML = '<div style="text-align: center; color: #ccc;">No recent entries</div>';
            }
            
            // Update system status
            document.getElementById('system-status').innerHTML = `
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                    <div style="background: #3a3a3a; padding: 15px; border-radius: 5px;">
                        <strong>Database:</strong> <span style="color: #44ff44;">Connected</span>
                    </div>
                    <div style="background: #3a3a3a; padding: 15px; border-radius: 5px;">
                        <strong>API Status:</strong> <span style="color: #44ff44;">Online</span>
                    </div>
                    <div style="background: #3a3a3a; padding: 15px; border-radius: 5px;">
                        <strong>Last Updated:</strong> <span style="color: #ccc;">${stats.last_updated}</span>
                    </div>
                    <div style="background: #3a3a3a; padding: 15px; border-radius: 5px;">
                        <strong>Auto Refresh:</strong> <span style="color: #44ff44;">Every 30s</span>
                    </div>
                </div>
            `;
            
            // Store current stats for comparison
            previousStats = stats;
        }
        
        // Initial load
        refreshStats();
        
        // Auto-refresh every 30 seconds
        setInterval(refreshStats, 30000);
    </script>
</body>
</html>
<?php
// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin-stats-widget.php');
    exit;
}
?>
