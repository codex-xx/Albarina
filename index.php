<?php
// index.php
// This page retrieves the navbar CSS and navbar HTML from the database and displays them.

require_once "Secret.php";
startSecureSession();

// Fetch the CSS and HTML from the database.
$navbarCss = dbFetchSettingValue($conn, "navbar_css");
$navbarHtml = dbFetchSettingValue($conn, "navbar_html");
$indexCss = dbFetchSettingValue($conn, "index_css");
$indexHtml = dbFetchSettingValue($conn, "index_html");

// Beginner-friendly fallbacks if something is missing.
if ($navbarCss === null) {
    $navbarCss = "/* Failed to load navbar_css from the database. */";
}

if ($navbarHtml === null) {
    $navbarHtml = "<p>Failed to load navbar_html from the database. Please import the SQL file and check the site_settings table.</p>";
}

if ($indexCss === null) {
    $indexCss = "/* Failed to load index_css from the database. */";
}

if ($indexHtml === null) {
    $indexHtml = "<p>Failed to load index_html from the database.</p>";
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>ALBARINA Portal</title>

    <style>
        :root {
            --ink: #102033;
            --muted: #516173;
            --line: rgba(16, 32, 51, 0.1);
            --panel: rgba(255, 255, 255, 0.88);
            --brand: #0d6efd; /* primary blue */
            --brand-deep: #084298; /* deep blue */
            --accent: #2563eb; /* accent blue */
            --glow: rgba(13, 110, 253, 0.18);
        }

        body {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            color: var(--ink);
            background:
                radial-gradient(circle at top left, rgba(13, 110, 253, 0.14), transparent 28%),
                radial-gradient(circle at top right, rgba(8, 66, 146, 0.14), transparent 30%),
                linear-gradient(180deg, #f7faff 0%, #eef6ff 48%, #f8fbff 100%);
        }

        .page-wrap {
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
            width: 260px;
            height: 260px;
            right: -70px;
            top: -40px;
            background: radial-gradient(circle at 30% 30%, rgba(13, 110, 253, 0.26), rgba(13, 110, 253, 0));
            opacity: 1;
        }

        .blob-b {
            width: 220px;
            height: 220px;
            left: -80px;
            top: 260px;
            background: radial-gradient(circle at 40% 40%, rgba(37, 99, 235, 0.18), rgba(37, 99, 235, 0));
            opacity: 1;
        }

        .top-nav {
            position: relative;
            z-index: 2;
            width: min(1120px, 100%);
            margin: 0 auto 26px;
            background: linear-gradient(135deg, rgba(13,110,253,0.96), rgba(8,66,146,0.96));
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 24px;
            color: #fffdf8;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 22px;
            box-shadow: 0 18px 40px var(--glow);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 52px;
            height: 52px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 248, 235, 0.96);
            color: var(--brand-deep);
            font-weight: 800;
            font-size: 13px;
            letter-spacing: 0.08em;
            border: 1px solid rgba(255, 255, 255, 0.55);
        }

        .brand-text {
            line-height: 1.15;
        }

        .brand-text strong {
            display: block;
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .brand-text span {
            font-size: 12px;
            opacity: 0.84;
            letter-spacing: 0.16em;
            text-transform: uppercase;
        }

        .menu {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .menu a {
            color: #fffdf8;
            text-decoration: none;
            font-size: 14px;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            font-weight: 600;
            opacity: 0.95;
            padding: 8px 12px;
            border-radius: 999px;
            transition: background 160ms ease, transform 160ms ease;
        }

        .menu a:hover {
            background: rgba(255, 255, 255, 0.12);
            text-decoration: none;
            transform: translateY(-1px);
        }

        .hero {
            position: relative;
            z-index: 1;
            width: min(1120px, 100%);
            margin: 0 auto;
            padding: 56px 44px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.78), rgba(255, 255, 255, 0.94));
            border-radius: 32px;
            border: 1px solid var(--line);
            box-shadow: 0 28px 60px rgba(16, 32, 51, 0.08);
            overflow: hidden;
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: auto -80px -100px auto;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(13,110,253,0.13), rgba(13,110,253,0));
        }

        .hero-layout {
            position: relative;
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 28px;
            align-items: center;
        }

        .hero-copy {
            max-width: 620px;
        }

        .hero-kicker {
            margin: 0 0 16px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(13,110,253,0.08);
            color: var(--brand-deep);
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
        }

        .hero-small {
            margin: 0;
            font-size: clamp(40px, 6vw, 68px);
            line-height: 0.98;
            letter-spacing: -0.04em;
            color: var(--ink);
        }

        .hero-sub {
            margin: 18px 0 0;
            max-width: 54ch;
            color: var(--muted);
            font-size: 18px;
            line-height: 1.7;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        .hero-actions {
            margin-top: 28px;
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .hero-actions a {
            text-decoration: none;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            font-weight: 700;
            font-size: 14px;
            padding: 12px 18px;
            border-radius: 999px;
            transition: transform 160ms ease, box-shadow 160ms ease, background 160ms ease;
        }

        .action-primary {
            background: linear-gradient(135deg, var(--brand), var(--brand-deep));
            color: #fffdf8;
            box-shadow: 0 12px 26px rgba(13,110,253,0.2);
        }

        .action-secondary {
            background: rgba(255, 255, 255, 0.72);
            color: var(--ink);
            border: 1px solid var(--line);
        }

        .hero-actions a:hover {
            transform: translateY(-2px);
        }

        .hero-panel {
            position: relative;
            min-height: 360px;
            overflow: hidden;
            border-radius: 28px;
            border: 1px solid rgba(13,110,253,0.14);
            background:
                linear-gradient(160deg, rgba(13,110,253,0.12), rgba(13,110,253,0.02)),
                linear-gradient(180deg, rgba(255, 251, 245, 0.95), rgba(237, 247, 244, 0.98));
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.8);
        }

        .panel-crest {
            position: absolute;
            top: 28px;
            right: 26px;
            width: 74px;
            height: 74px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: rgba(255, 248, 235, 0.96);
            border: 1px solid rgba(13,110,253,0.15);
            color: var(--brand-deep);
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.1em;
            box-shadow: 0 10px 22px rgba(16, 32, 51, 0.1);
        }

        .panel-card {
            position: absolute;
            left: 24px;
            right: 24px;
            bottom: 24px;
            padding: 22px;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(16, 32, 51, 0.08);
            backdrop-filter: blur(8px);
            box-shadow: 0 18px 34px rgba(16, 32, 51, 0.08);
        }

        .panel-card h2 {
            margin: 0 0 10px;
            font-size: 24px;
            line-height: 1.1;
            color: var(--ink);
        }

        .panel-card p {
            margin: 0;
            color: var(--muted);
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            font-size: 14px;
            line-height: 1.7;
        }

        .panel-ribbon {
            position: absolute;
            left: 24px;
            top: 24px;
            padding: 10px 14px;
            border-radius: 999px;
            background: rgba(217, 119, 6, 0.12);
            color: #9a3412;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .panel-shape-a,
        .panel-shape-b {
            position: absolute;
            border-radius: 32px;
        }

        .panel-shape-a {
            width: 170px;
            height: 170px;
            right: 40px;
            top: 96px;
            background:
                linear-gradient(135deg, rgba(13,110,253,0.95), rgba(8,66,146,0.7));
            box-shadow: 0 20px 34px rgba(13,110,253,0.2);
        }

        .panel-shape-b {
            width: 126px;
            height: 126px;
            left: 36px;
            top: 118px;
            background:
                linear-gradient(135deg, rgba(217, 119, 6, 0.9), rgba(245, 158, 11, 0.7));
            box-shadow: 0 16px 28px rgba(217, 119, 6, 0.18);
        }

        @media (max-width: 920px) {
            .hero-layout {
                grid-template-columns: 1fr;
            }

            .hero-small {
                font-size: 46px;
            }

            .hero-sub {
                font-size: 17px;
            }

            .top-nav {
                padding: 14px 16px;
            }

            .hero {
                padding: 34px 24px;
            }

            .hero-panel {
                min-height: 280px;
            }
        }

        @media (max-width: 640px) {
            .page-wrap {
                padding: 14px 14px 26px;
            }

            .top-nav {
                flex-direction: column;
                align-items: flex-start;
                gap: 14px;
                border-radius: 20px;
            }

            .menu {
                width: 100%;
                justify-content: flex-start;
            }

            .hero-small {
                font-size: 38px;
            }

            .hero-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .hero-actions a {
                text-align: center;
            }
        }
    </style>
    <link rel="stylesheet" href="theme.css?v=2" />
</head>
<body>

<?php
// Use session state for last nav item.
$loginLink = isset($_SESSION['user_id']) ? 'Dashboard' : 'Log in';
$loginHref = isset($_SESSION['user_id']) ? 'dashboard.php' : 'login.php';
?>

<div class="page-wrap">
    <div class="blob blob-a"></div>
    <div class="blob blob-b"></div>

    <header class="top-nav">
        <div class="brand">
            <div class="brand-logo">CAS</div>
            <div class="brand-text">
                <strong>ALBARINA</strong>
                <span>National Portal</span>
            </div>
        </div>
        <nav class="menu">
            <a href="index.php">Home</a>
            <a href="<?php echo htmlspecialchars($loginHref); ?>"><?php echo htmlspecialchars($loginLink); ?></a>
        </nav>
    </header>

    <main class="hero">
        <div class="hero-layout">
            <section class="hero-copy">
                <p class="hero-kicker">Official Digital Gateway</p>
                <h1 class="hero-small">ALBARINA National Portal</h1>
                <p class="hero-sub">Access secure services, manage your account, and continue to the citizen dashboard through a cleaner and more modern entry point.</p>
                <div class="hero-actions">
                    <a class="action-primary" href="<?php echo htmlspecialchars($loginHref); ?>"><?php echo htmlspecialchars($loginLink); ?></a>
                    <a class="action-secondary" href="register.php">Create Account</a>
                </div>
            </section>
            <aside class="hero-panel">
                <div class="panel-ribbon">Secure Access</div>
                <div class="panel-crest">CAS</div>
                <div class="panel-shape-a"></div>
                <div class="panel-shape-b"></div>
                <div class="panel-card">
                    <h2>Built for clarity and trust</h2>
                    <p>The portal experience now highlights ALBARINA branding with a calmer layout, stronger contrast, and a more polished front page.</p>
                </div>
            </aside>
        </div>
    </main>
</div>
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
</script>

</body>
</html>
