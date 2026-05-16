<?php
// dashboard.php
// Main dashboard page after login with logout functionality

require_once "Secret.php";

// Start session
startSecureSession();

// Session timeout: 15 seconds
$timeout = 15; // 15 seconds

// Check if last activity timestamp exists
if (isset($_SESSION['last_activity'])) {
    $inactive = time() - $_SESSION['last_activity'];
    
    // If inactive for 15 seconds, destroy session and redirect
    if ($inactive > $timeout) {
        session_unset();
        session_destroy();
        header("Location: login.php");
        exit();
    }
}

// Update last activity timestamp
$_SESSION['last_activity'] = time();

// Check if user is logged in (you can customize this check based on your auth logic)
if (!isset($_SESSION['user_id'])) {
    // Redirect to login if not logged in
    header("Location: login.php");
    exit();
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Get username for display
$username = $_SESSION['username'] ?? 'User';
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard - ALBARINA Portal</title>

    <style>
        :root {
            --ink: #0b1b2b;
            --muted: #556778;
            --line: rgba(11, 27, 43, 0.08);
            --panel: rgba(255, 255, 255, 0.9);
            --brand: #0d6efd;
            --brand-deep: #084298;
            --accent: #2563eb;
            --glow: rgba(13,110,253,0.12);
            --ui-font: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
        }

        body {
            margin: 0;
            font-family: var(--ui-font);
            color: var(--ink);
            background:
                linear-gradient(180deg, #f4f8ff 0%, #eef6ff 48%, #f8fbff 100%);
        }

        .dash-wrap {
            position: relative;
            max-width: 1240px;
            margin: 0 auto;
            min-height: 100vh;
            overflow: hidden;
            padding: 18px 20px 36px;
        }

        .blob {
            position: absolute;
            border-radius: 999px;
            filter: blur(2px);
        }

        .blob-a {
            width: 240px;
            height: 240px;
            right: -70px;
            top: -34px;
            background: radial-gradient(circle at 30% 30%, rgba(13,110,253,0.24), rgba(13,110,253,0));
        }

        .blob-b {
            width: 180px;
            height: 180px;
            left: -60px;
            bottom: 90px;
            background: radial-gradient(circle at 40% 40%, rgba(37,99,235,0.16), rgba(37,99,235,0));
        }

        .dash-topbar {
            position: relative;
            z-index: 2;
            width: min(1120px, 100%);
            margin: 0 auto 26px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            background: linear-gradient(135deg, rgba(13,110,253,0.96), rgba(8,66,146,0.96));
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 24px;
            padding: 14px 22px;
            box-shadow: 0 18px 40px var(--glow);
        }

        .dash-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #fffdf8;
        }

        .dash-brand-mark {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--brand);
            color: #ffffff;
            font-family: var(--ui-font);
            font-size: 15px;
            font-weight: 800;
            letter-spacing: 0.06em;
            box-shadow: 0 8px 20px rgba(13,110,253,0.12);
        }

        .dash-brand-copy strong {
            display: block;
            font-size: 18px;
            font-weight: 800;
            letter-spacing: 0.02em;
        }

        .dash-brand-copy span {
            display: block;
            font-size: 12px;
            letter-spacing: 0.06em;
            text-transform: none;
            opacity: 0.92;
            margin-top: 2px;
        }

        .dash-nav {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .dash-nav a {
            text-decoration: none;
            color: #fffdf8;
            font-size: 14px;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            font-weight: 600;
            padding: 8px 12px;
            border-radius: 999px;
            transition: background 160ms ease, transform 160ms ease;
        }

        .dash-nav a:hover {
            background: rgba(255, 255, 255, 0.12);
            transform: translateY(-1px);
        }

        .dash-shell {
            position: relative;
            z-index: 1;
            width: min(1120px, 100%);
            margin: 0 auto;
            display: grid;
            gap: 18px;
        }

        .dash-hero {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.78), rgba(255, 255, 255, 0.94));
            border-radius: 32px;
            border: 1px solid var(--line);
            box-shadow: 0 28px 60px rgba(16, 32, 51, 0.08);
            padding: 34px 34px 30px;
            overflow: hidden;
        }

        .dash-hero-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }

        .dash-kicker {
            margin: 0 0 12px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 10px;
            background: rgba(13,110,253,0.06);
            color: var(--brand-deep);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .dash-title {
            margin: 0;
            font-size: clamp(30px, 4.8vw, 46px);
            line-height: 1.02;
            color: var(--ink);
            font-weight: 800;
        }

        .dash-sub {
            margin: 12px 0 0;
            max-width: 64ch;
            color: var(--muted);
            font-size: 15px;
            line-height: 1.6;
        }

        .dash-summary {
            min-width: 220px;
            padding: 18px 20px;
            border-radius: 14px;
            background: linear-gradient(160deg, rgba(13,110,253,0.06), rgba(13,110,253,0.01));
            border: 1px solid rgba(11,27,43,0.04);
        }

        .dash-summary-label {
            margin: 0 0 6px;
            color: var(--brand-deep);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .dash-summary-name {
            margin: 0;
            font-size: 20px;
            color: var(--ink);
            font-weight: 700;
        }

        .dash-summary-note {
            margin: 10px 0 0;
            color: var(--muted);
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            font-size: 14px;
            line-height: 1.6;
        }

        .dash-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .dash-card {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.86), rgba(255, 255, 255, 0.96));
            border: 1px solid rgba(11,27,43,0.04);
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 10px 24px rgba(11,27,43,0.04);
            transition: transform 180ms ease, box-shadow 180ms ease;
        }

        .dash-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 22px 46px rgba(11,27,43,0.08);
        }

        .dash-card-kicker {
            margin: 0 0 10px;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            color: var(--brand-deep);
        }

        .dash-grid .item h3 {
            margin: 0 0 8px;
            font-size: 20px;
            line-height: 1.15;
            color: var(--ink);
            font-weight: 800;
        }

        .dash-grid .item p {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        .logout-btn-main {
            display: inline-block;
            text-decoration: none;
            background: transparent;
            color: #fff;
            border-radius: 999px;
            padding: 8px 12px;
            font-size: 14px;
            font-weight: 700;
            border: 1px solid rgba(255,255,255,0.14);
            background: linear-gradient(90deg, rgba(255,255,255,0.08), rgba(255,255,255,0.02));
        }

        .logout-btn-main:hover {
            opacity: 0.95;
            transform: translateY(-1px);
        }

        @media (max-width: 840px) {
            .dash-grid {
                grid-template-columns: 1fr;
            }

            .dash-topbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .dash-hero-top {
                flex-direction: column;
            }
        }

        @media (max-width: 640px) {
            .dash-wrap {
                padding: 14px 14px 26px;
            }

            .dash-topbar {
                padding: 14px 16px;
                border-radius: 20px;
            }

            .dash-brand {
                align-items: flex-start;
            }

            .dash-hero {
                padding: 26px 22px;
                border-radius: 28px;
            }

            .dash-title {
                font-size: 38px;
            }
        }
    </style>
    <link rel="stylesheet" href="theme.css?v=3" />
</head>
<body>

<div class="dash-wrap">
    <div class="blob blob-a"></div>
    <div class="blob blob-b"></div>

    <header class="dash-topbar">
        <div class="dash-brand">
            <div class="dash-brand-mark">ALB</div>
            <div class="dash-brand-copy">
                <strong>ALBARINA</strong>
                <span>Central Hub</span>
            </div>
        </div>
        <nav class="dash-nav">
            <a href="index.php">Home</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="dashboard.php?logout=1" class="logout-btn-main">Logout</a>
        </nav>
    </header>

    <main class="dash-shell">
        <section class="dash-hero">
            <div class="dash-hero-top">
                <div>
                    <p class="dash-kicker">Control Center</p>
                    <h1 class="dash-title">Workspace Overview</h1>
                    <p class="dash-sub">Hi <?php echo htmlspecialchars($username); ?> — quick access to tools, recent activity, and session controls for your account.</p>
                </div>
                <aside class="dash-summary">
                    <p class="dash-summary-label">Session Info</p>
                    <h2 class="dash-summary-name"><?php echo htmlspecialchars($username); ?></h2>
                    <p class="dash-summary-note">This session auto-locks after 15 seconds of inactivity for security. Save your work frequently.</p>
                </aside>
            </div>
        </section>

        <section class="dash-grid">
            <article class="dash-card item">
                <p class="dash-card-kicker">Profile</p>
                <h3>Account Details</h3>
                <p>View and manage your contact information, authentication settings, and recovery options.</p>
            </article>
            <article class="dash-card item">
                <p class="dash-card-kicker">Preferences</p>
                <h3>Workspace Settings</h3>
                <p>Customize your dashboard, notification preferences, and display options for a tailored view.</p>
            </article>
            <article class="dash-card item">
                <p class="dash-card-kicker">Activity</p>
                <h3>Recent Events</h3>
                <p>Quickly scan the latest actions, sign-ins, and notable events related to your account.</p>
            </article>
        </section>
    </main>
</div>

<?php
// Always close the DB connection when you're done.
mysqli_close($conn);
?>

<!-- Security: Disable developer tools and right-click -->
<script>
// Disable right-click context menu
document.addEventListener('contextmenu', function(e) {
    e.preventDefault();
});

// Disable keyboard shortcuts for developer tools
document.addEventListener('keydown', function(e) {
    // F12 key
    if (e.key === 'F12') {
        e.preventDefault();
        return false;
    }
    
    // Ctrl+Shift+I (Chrome/Edge DevTools)
    if (e.ctrlKey && e.shiftKey && e.key === 'I') {
        e.preventDefault();
        return false;
    }
    
    // Ctrl+Shift+J (Chrome/Edge Console)
    if (e.ctrlKey && e.shiftKey && e.key === 'J') {
        e.preventDefault();
        return false;
    }
    
    // Ctrl+U (View Source)
    if (e.ctrlKey && e.key === 'u') {
        e.preventDefault();
        return false;
    }
});

// Auto-redirect to login after 15 seconds of inactivity
(function() {
    let timeout;
    const redirectDelay = 15000; // 15 seconds
    
    function resetTimer() {
        clearTimeout(timeout);
        timeout = setTimeout(function() {
            window.location.href = 'login.php';
        }, redirectDelay);
    }
    
    // Reset timer on any user activity
    document.addEventListener('mousemove', resetTimer);
    document.addEventListener('keypress', resetTimer);
    document.addEventListener('click', resetTimer);
    document.addEventListener('scroll', resetTimer);
    
    // Start the timer
    resetTimer();
})();
</script>

</body>
</html>
