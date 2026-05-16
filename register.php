<?php
// register.php
// User registration page with password hashing

require_once "Secret.php";

// Start session for captcha
startSecureSession();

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

// SAD256 username hash (internally uses SHA-256 for compatibility)
function sad256(string $value): string
{
    return hash('sha256', $value);
}

// Allow only safe username characters.
function isValidUsername(string $username): bool
{
    return (bool) preg_match('/^[A-Za-z0-9_]{3,30}$/', $username);
}

// Initialize or regenerate captcha
if (!isset($_SESSION['reg_captcha']) || isset($_POST['refresh_captcha'])) {
    $_SESSION['reg_captcha'] = generateCaptcha();
}

$error = '';
$success = '';

// Process registration form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    if (!validateCsrfToken($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid security token. Please refresh the page and try again.';
        $_SESSION['reg_captcha'] = generateCaptcha();
    } else {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $captcha_input = trim($_POST['captcha'] ?? '');

    // Verify captcha (case-insensitive)
    if (strtolower($captcha_input) !== strtolower($_SESSION['reg_captcha'])) {
        $error = 'Invalid captcha code. Please try again.';
        $_SESSION['reg_captcha'] = generateCaptcha();
    } else {
        // Validate inputs
        if (strlen($username) < 3) {
            $error = 'Username must be at least 3 characters long.';
        } elseif (!isValidUsername($username)) {
            $error = 'Username may only contain letters, numbers, and underscores (3-30 chars).';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters long.';
        } elseif ($password !== $confirm_password) {
            $error = 'Passwords do not match.';
        } else {
            // Hash the username using SAD256 (deterministic)
            $username_hash = sad256($username);
            
            // Check if username already exists (check by hash)
            $check_stmt = dbPrepareAndExecute(
                $conn,
                "SELECT id FROM users WHERE username_hash = ? LIMIT 1",
                "s",
                [$username_hash]
            );
            if (!$check_stmt) {
                $error = 'Database error. Please try again later.';
            } else {
                mysqli_stmt_store_result($check_stmt);
            }

            if ($error) {
                if ($check_stmt instanceof mysqli_stmt) {
                    mysqli_stmt_close($check_stmt);
                }
            } elseif (mysqli_stmt_num_rows($check_stmt) > 0) {
                $error = 'Username already exists. Please choose another.';
                mysqli_stmt_close($check_stmt);
            } else {
                mysqli_stmt_close($check_stmt);

                // Hash password using bcrypt
                $password_hash = password_hash($password, PASSWORD_BCRYPT);
                
                // Insert new user with hashed username and hashed password
                $insert_stmt = dbPrepareAndExecute(
                    $conn,
                    "INSERT INTO users (username_hash, password_hash, email) VALUES (?, ?, ?)",
                    "sss",
                    [$username_hash, $password_hash, $email]
                );
                if (!$insert_stmt) {
                    $error = 'Database error. Please try again later.';
                } else {
                    $success = 'Registration successful! You can now <a href="login.php">login</a>.';
                    $_SESSION['reg_captcha'] = generateCaptcha();
                    mysqli_stmt_close($insert_stmt);
                }
            }
        }
        
        if ($error) {
            $_SESSION['reg_captcha'] = generateCaptcha();
        }
    }
    }
}

// Fetch the CSS and HTML from the database.
$registerCss = dbFetchSettingValue($conn, "register_css");
$registerHtml = dbFetchSettingValue($conn, "register_html");
$captchaContainerStart = dbFetchSettingValue($conn, "captcha_container_start");
$captchaContainerEnd = dbFetchSettingValue($conn, "captcha_container_end");

// Generate captcha characters array for display
$captchaChars = str_split($_SESSION['reg_captcha']);

// Build captcha characters HTML only
$captchaCharsHtml = '';
foreach ($captchaChars as $char) {
    $captchaCharsHtml .= '<span class="captcha-char">' . htmlspecialchars($char) . '</span>';
}

// Replace placeholders
$registerHtml = str_replace('{{CAPTCHA_CONTAINER_START}}', $captchaContainerStart ?? '', $registerHtml);
$registerHtml = str_replace('{{CAPTCHA_CHARS}}', $captchaCharsHtml, $registerHtml);
$registerHtml = str_replace('{{CAPTCHA_CONTAINER_END}}', $captchaContainerEnd ?? '', $registerHtml);

// Build error/success section HTML
$errorSuccessSection = '';
if ($error) {
    $errorSuccessSection = '<div class="alert alert-error">' . htmlspecialchars($error) . '</div>';
} elseif ($success) {
    $errorSuccessSection = '<div class="alert alert-success">' . $success . '</div>';
}

// Replace error placeholder
$registerHtml = str_replace('{{ERROR_SUCCESS_SECTION}}', $errorSuccessSection, $registerHtml);

// Beginner-friendly fallbacks if something is missing.
if ($registerCss === null) {
    $registerCss = "/* Failed to load register_css from the database. */";
}

if ($registerHtml === null) {
    $registerHtml = '<p>Failed to load register_html from the database. Please import the SQL and check the site_settings table.</p>';
} else {
    $registerHtml = injectCsrfHiddenField($registerHtml, 'register-form');
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Register - ALBARINA Portal</title>

    <style>
        /* Force blue theme overrides (takes precedence over DB CSS) */
        :root {
            --brand: #0d6efd;
            --brand-deep: #084298;
            --accent: #2563eb;
            --glow: rgba(13,110,253,0.18);
        }
        /* Register CSS fetched from the database */
        <?php echo $registerCss; ?>
    </style>
    <link rel="stylesheet" href="theme.css?v=3" />
</head>
<body class="auth-page">

<?php
// Output the register HTML loaded from the database (captcha already injected)
echo $registerHtml;
?>

<!-- Hidden captcha data for JS validation -->
<div id="captcha-data" data-captcha="<?php echo htmlspecialchars($_SESSION['reg_captcha']); ?>" style="display:none;"></div>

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

// Client-side captcha validation
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('register-form');
    const captchaInput = document.getElementById('captcha-input');
    const captchaData = document.getElementById('captcha-data');
    
    if (form && captchaInput) {
        form.addEventListener('submit', function(e) {
            const expectedCaptcha = captchaData.getAttribute('data-captcha').toLowerCase();
            const inputCaptcha = captchaInput.value.toLowerCase();
            
            if (inputCaptcha !== expectedCaptcha) {
                e.preventDefault();
                captchaInput.focus();
                // Let server-side handle error display
                return false;
            }
        });
    }
});
</script>

</body>
</html>
