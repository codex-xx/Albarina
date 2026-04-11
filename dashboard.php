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
    <title>Dashboard - CASTILLO Portal</title>

    <style>
        :root {
            --ink: #102033;
            --muted: #516173;
            --line: rgba(16, 32, 51, 0.1);
            --panel: rgba(255, 255, 255, 0.82);
            --brand: #0f766e;
            --brand-deep: #134e4a;
            --accent: #d97706;
            --glow: rgba(15, 118, 110, 0.18);
        }

        body {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            color: var(--ink);
            background:
                radial-gradient(circle at top left, rgba(217, 119, 6, 0.14), transparent 28%),
                radial-gradient(circle at top right, rgba(15, 118, 110, 0.14), transparent 30%),
                linear-gradient(180deg, #f7f4ea 0%, #eef7f5 48%, #f8fbfd 100%);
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
            background: radial-gradient(circle at 30% 30%, rgba(15, 118, 110, 0.24), rgba(15, 118, 110, 0));
        }

        .blob-b {
            width: 180px;
            height: 180px;
            left: -60px;
            bottom: 90px;
            background: radial-gradient(circle at 40% 40%, rgba(217, 119, 6, 0.18), rgba(217, 119, 6, 0));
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
            background: linear-gradient(135deg, rgba(15, 118, 110, 0.96), rgba(19, 78, 74, 0.96));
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
            width: 52px;
            height: 52px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 248, 235, 0.96);
            color: var(--brand-deep);
            border: 1px solid rgba(255, 255, 255, 0.55);
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.08em;
        }

        .dash-brand-copy strong {
            display: block;
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .dash-brand-copy span {
            display: block;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            font-size: 12px;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            opacity: 0.84;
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
            margin: 0 0 14px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(15, 118, 110, 0.08);
            color: var(--brand-deep);
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
        }

        .dash-title {
            margin: 0;
            font-size: clamp(34px, 5vw, 54px);
            line-height: 0.98;
            letter-spacing: -0.04em;
            color: var(--ink);
        }

        .dash-sub {
            margin: 16px 0 0;
            max-width: 56ch;
            color: var(--muted);
            font-size: 17px;
            line-height: 1.7;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        .dash-summary {
            min-width: 240px;
            padding: 20px 22px;
            border-radius: 24px;
            background: linear-gradient(160deg, rgba(15, 118, 110, 0.12), rgba(15, 118, 110, 0.02));
            border: 1px solid rgba(15, 118, 110, 0.14);
        }

        .dash-summary-label {
            margin: 0 0 8px;
            color: #9a3412;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        .dash-summary-name {
            margin: 0;
            font-size: 24px;
            color: var(--ink);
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
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .dash-card {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.72), rgba(255, 255, 255, 0.9));
            border: 1px solid var(--line);
            border-radius: 24px;
            padding: 22px;
            box-shadow: 0 16px 34px rgba(16, 32, 51, 0.06);
        }

        .dash-card-kicker {
            margin: 0 0 12px;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--brand-deep);
        }

        .dash-grid .item h3 {
            margin: 0 0 8px;
            font-size: 24px;
            line-height: 1.1;
            color: var(--ink);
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
            background: rgba(255, 248, 235, 0.96);
            color: var(--brand-deep);
            border-radius: 999px;
            padding: 10px 14px;
            font-size: 14px;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            font-weight: 700;
            border: 1px solid rgba(255, 255, 255, 0.45);
        }

        .logout-btn-main:hover {
            background: #fffdf8;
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
            <div class="dash-brand-mark">CAS</div>
            <div class="dash-brand-copy">
                <strong>CASTILLO</strong>
                <span>National Portal</span>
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
                    <p class="dash-kicker">Secure Workspace</p>
                    <h1 class="dash-title">Dashboard</h1>
                    <p class="dash-sub">Welcome back, <?php echo htmlspecialchars($username); ?>. Your workspace keeps the same calm visual style as the home page while staying focused on the essentials.</p>
                </div>
                <aside class="dash-summary">
                    <p class="dash-summary-label">Current Session</p>
                    <h2 class="dash-summary-name"><?php echo htmlspecialchars($username); ?></h2>
                    <p class="dash-summary-note">You will be logged out after 15 seconds of inactivity to keep the session protected.</p>
                </aside>
            </div>
        </section>

        <section class="dash-grid">
            <article class="dash-card item">
                <p class="dash-card-kicker">Account</p>
                <h3>Profile</h3>
                <p>Review your account details and keep your access information up to date in one simple place.</p>
            </article>
            <article class="dash-card item">
                <p class="dash-card-kicker">Control</p>
                <h3>Settings</h3>
                <p>Adjust your preferences and prepare the workspace for the tasks you need to handle next.</p>
            </article>
            <article class="dash-card item">
                <p class="dash-card-kicker">Updates</p>
                <h3>Activity</h3>
                <p>Track recent actions and monitor what has happened in your session without unnecessary clutter.</p>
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
