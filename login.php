<?php
// login.php
// This page retrieves the login CSS and login HTML from the database and displays them.

require_once "Secret.php";

// Start session for captcha
startSecureSession();

// SAD256 username hash (internally uses SHA-256 for compatibility)
function sad256(string $value): string
{
    return hash('sha256', $value);
}

// Keep username input constrained to expected characters.
function isValidUsername(string $username): bool
{
    return (bool) preg_match('/^[A-Za-z0-9_]{3,30}$/', $username);
}

function isValidLoginIdentifier(string $value): bool
{
    return isValidUsername($value) || (bool) filter_var($value, FILTER_VALIDATE_EMAIL);
}

// Generate text-based captcha (UPPERCASE letters only)
function generateCaptcha(): string
{
    $letters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // UPPERCASE only
    $captcha = '';
    for ($i = 0; $i < 6; $i++) {
        $captcha .= $letters[random_int(0, strlen($letters) - 1)];
    }
    return $captcha;
}

// Initialize or regenerate captcha
if (!isset($_SESSION['captcha']) || isset($_POST['refresh_captcha'])) {
    $_SESSION['captcha'] = generateCaptcha();
}

$error = '';
$success = '';

// Process login form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    if (!validateCsrfToken($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid security token. Please refresh the page and try again.';
        $_SESSION['captcha'] = generateCaptcha();
    } else {
    $loginIdentifier = trim($_POST['username'] ?? '');
    $normalizedLoginIdentifier = filter_var($loginIdentifier, FILTER_VALIDATE_EMAIL)
        ? strtolower($loginIdentifier)
        : $loginIdentifier;
    $password = $_POST['password'] ?? '';
    $captcha_input = trim($_POST['captcha'] ?? '');

    // Verify captcha (case-insensitive)
    if (strtolower($captcha_input) !== strtolower($_SESSION['captcha'])) {
        $error = 'Invalid captcha code. Please try again.';
        $_SESSION['captcha'] = generateCaptcha();
    } elseif (!isValidLoginIdentifier($normalizedLoginIdentifier)) {
        $error = 'Invalid username or password.';
        $_SESSION['captcha'] = generateCaptcha();
    } else {
        $username_hash = sad256($normalizedLoginIdentifier);

        // Allow login with either username or email, while still using bound parameters.
        $stmt = dbPrepareAndExecute(
            $conn,
            "SELECT id, username_hash, password_hash, email FROM users WHERE (username_hash = ? OR LOWER(email) = ?) AND is_active = 1 LIMIT 1",
            "ss",
            [$username_hash, $normalizedLoginIdentifier]
        );

        if (!$stmt) {
            $error = 'Database error. Please try again later.';
        } else {
            $result = mysqli_stmt_get_result($stmt);
            
            if ($user = mysqli_fetch_assoc($result)) {
                // Verify password using password_verify (bcrypt)
                if (password_verify($password, $user['password_hash'])) {
                    session_regenerate_id(true);
                    // Password correct - set session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = filter_var($normalizedLoginIdentifier, FILTER_VALIDATE_EMAIL)
                        ? ($user['email'] ?? $normalizedLoginIdentifier)
                        : $normalizedLoginIdentifier;
                    
                    // Redirect to dashboard
                    header("Location: dashboard.php");
                    exit();
                } else {
                    $error = 'Invalid username or password.';
                }
            } else {
                $error = 'Invalid username or password.';
            }
            
            mysqli_stmt_close($stmt);
        }
        
        // Regenerate captcha on failed login
        $_SESSION['captcha'] = generateCaptcha();
    }
    }
}

// Fetch the CSS and HTML from the database.
$loginCss = dbFetchSettingValue($conn, "login_css");
$loginHtml = dbFetchSettingValue($conn, "login_html");
$captchaContainerStart = dbFetchSettingValue($conn, "captcha_container_start");
$captchaContainerEnd = dbFetchSettingValue($conn, "captcha_container_end");

// Generate captcha characters array for display
$captchaChars = str_split($_SESSION['captcha']);

// Build captcha characters HTML only
$captchaCharsHtml = '';
foreach ($captchaChars as $char) {
    $captchaCharsHtml .= '<span class="captcha-char">' . htmlspecialchars($char) . '</span>';
}

// Replace placeholders
$loginHtml = str_replace('{{CAPTCHA_CONTAINER_START}}', $captchaContainerStart ?? '', $loginHtml);
$loginHtml = str_replace('{{CAPTCHA_CHARS}}', $captchaCharsHtml, $loginHtml);
$loginHtml = str_replace('{{CAPTCHA_CONTAINER_END}}', $captchaContainerEnd ?? '', $loginHtml);
$loginHtml = str_replace('Username', 'Username or Email', $loginHtml);
$loginHtml = str_replace('Enter your username', 'Enter your username or email', $loginHtml);

// Build error/success section HTML
$errorSuccessSection = '';
if ($error) {
    $errorSuccessSection = '<div class="alert alert-error">' . htmlspecialchars($error) . '</div>';
} elseif ($success) {
    $errorSuccessSection = '<div class="alert alert-success">' . htmlspecialchars($success) . '</div>';
}

// Replace placeholders. If the DB template does not include the placeholder,
// inject the message above the form so login failures are visible.
if (str_contains($loginHtml, '{{ERROR_SUCCESS_SECTION}}')) {
    $loginHtml = str_replace('{{ERROR_SUCCESS_SECTION}}', $errorSuccessSection, $loginHtml);
} elseif ($errorSuccessSection !== '') {
    $loginHtml = preg_replace('/(<form\b[^>]*>)/i', $errorSuccessSection . '$1', $loginHtml, 1) ?? ($errorSuccessSection . $loginHtml);
}

// Beginner-friendly fallbacks if something is missing.
if ($loginCss === null) {
    $loginCss = "/* Failed to load login_css from the database. */";
}

if ($loginHtml === null) {
    $loginHtml = '<p>Failed to load login_html from the database. Please import the SQL and check the site_settings table.</p>';
} else {
    $loginHtml = injectCsrfHiddenField($loginHtml, 'login-form');
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - ALBARINA Portal</title>

    <style>
        /* Force blue theme overrides (takes precedence over DB CSS) */
        :root {
            --brand: #0d6efd;
            --brand-deep: #084298;
            --accent: #2563eb;
            --glow: rgba(13,110,253,0.18);
            --ui-font: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
            --panel: rgba(255,255,255,0.96);
            --line: rgba(11,27,43,0.06);
        }

        body.auth-page {
            font-family: var(--ui-font);
            background: linear-gradient(180deg, #f6faff 0%, #f0f6ff 48%, #fbfdff 100%);
            color: #0b1b2b;
        }

        /* Header above DB-provided form to give a distinct look */
        .auth-header {
            max-width: 760px;
            margin: 34px auto 10px;
            text-align: center;
        }

        .auth-brand-mark {
            width: 72px;
            height: 72px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--brand);
            color: #fff;
            font-weight: 900;
            font-size: 20px;
            box-shadow: 0 10px 30px rgba(13,110,253,0.12);
        }

        .auth-title { margin: 10px 0 4px; font-size: 28px; font-weight: 900; }
        .auth-sub { margin: 0 0 8px; color: #556778; font-size: 14px; }

        .auth-card {
            max-width: 780px;
            margin: 12px auto 36px;
            padding: 20px;
            border-radius: 14px;
            background: var(--panel);
            border: 1px solid var(--line);
            box-shadow: 0 18px 40px rgba(11,27,43,0.04);
        }

        /* Tame DB CSS inputs/controls to match new look */
        .auth-card input[type="text"],
        .auth-card input[type="password"],
        .auth-card input[type="email"],
        .auth-card textarea,
        .auth-card select {
            font-family: var(--ui-font);
            padding: 10px 12px;
            border-radius: 10px;
            border: 1px solid var(--line);
            outline: none;
            box-shadow: none;
        }

        .auth-card .btn-primary,
        .auth-card button[type="submit"] {
            display: inline-block;
            background: linear-gradient(90deg, var(--accent), var(--brand));
            color: #fff;
            padding: 10px 14px;
            border-radius: 10px;
            border: none;
            font-weight: 800;
            cursor: pointer;
        }

        /* Login CSS fetched from the database */
        <?php echo $loginCss; ?>
    </style>
    <link rel="stylesheet" href="theme.css?v=3" />
</head>
<body class="auth-page">

<?php
// Output a small header and then the login HTML loaded from the database (captcha already injected)
?>
    <div class="auth-header">
        <div class="auth-brand-mark">ALB</div>
        <div>
            <h1 class="auth-title">Welcome Back</h1>
            <p class="auth-sub">Secure access to your ALBARINA workspace — sign in to continue.</p>
        </div>
    </div>
    <div class="auth-card">
        <?php echo $loginHtml; ?>
    </div>

<?php
?>

<!-- Hidden captcha data for JS validation -->
<div id="captcha-data" data-captcha="<?php echo htmlspecialchars($_SESSION['captcha']); ?>" style="display:none;"></div>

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
</script>

</body>
</html>
