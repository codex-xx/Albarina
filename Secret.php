<?php
// secret.php
// This file contains the database connection.

// Enforce HTTPS for all web requests, including localhost.
function isHttpsRequest(): bool
{
    if (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") {
        return true;
    }

    if (isset($_SERVER["SERVER_PORT"]) && (int) $_SERVER["SERVER_PORT"] === 443) {
        return true;
    }

    // Support reverse proxies/load balancers.
    if (!empty($_SERVER["HTTP_X_FORWARDED_PROTO"]) && strtolower($_SERVER["HTTP_X_FORWARDED_PROTO"]) === "https") {
        return true;
    }

    return false;
}

if (PHP_SAPI !== "cli" && !isHttpsRequest()) {
    $httpsUrl = "https://" . ($_SERVER["HTTP_HOST"] ?? "localhost") . ($_SERVER["REQUEST_URI"] ?? "/");
    header("Location: " . $httpsUrl, true, 301);
    exit();
}

if (PHP_SAPI !== "cli" && isHttpsRequest()) {
    // Tell browsers to keep using HTTPS.
    header("Strict-Transport-Security: max-age=31536000; includeSubDomains");
}

if (PHP_SAPI !== "cli") {
    // Common hardening headers for all pages.
    header("X-Content-Type-Options: nosniff");
    header("X-Frame-Options: SAMEORIGIN");
    header("Referrer-Policy: strict-origin-when-cross-origin");
    header("Permissions-Policy: geolocation=(), microphone=(), camera=()");
    // Inline style/script required for DB-driven CSS and existing page scripts.
    header(
        "Content-Security-Policy: default-src 'self'; base-uri 'none'; form-action 'self'; " .
        "frame-ancestors 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline'; " .
        "script-src 'self' 'unsafe-inline'"
    );
}

// Harden session cookies when sessions are started in pages.
ini_set("session.cookie_httponly", "1");
ini_set("session.use_only_cookies", "1");
ini_set("session.cookie_samesite", "Lax");
if (isHttpsRequest()) {
    ini_set("session.cookie_secure", "1");
}

function startSecureSession(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

/** Per-session token for CSRF checks; call only after startSecureSession(). */
function ensureCsrfToken(): string
{
    if (empty($_SESSION["_csrf_token"])) {
        $_SESSION["_csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["_csrf_token"];
}

function validateCsrfToken(?string $token): bool
{
    if ($token === null || $token === "") {
        return false;
    }
    return isset($_SESSION["_csrf_token"]) && hash_equals($_SESSION["_csrf_token"], $token);
}

/**
 * Injects a hidden CSRF field right after the opening <form> tag.
 * Supports {{CSRF_FIELD}} in DB templates, or matches form id.
 */
function injectCsrfHiddenField(string $html, string $formId): string
{
    $token = htmlspecialchars(ensureCsrfToken(), ENT_QUOTES, "UTF-8");
    $field = '<input type="hidden" name="csrf_token" value="' . $token . '">';
    if (str_contains($html, "{{CSRF_FIELD}}")) {
        return str_replace("{{CSRF_FIELD}}", $field, $html);
    }
    $pattern = '/(<form[^>]*\bid="' . preg_quote($formId, "/") . '"[^>]*>)/i';
    if (preg_match($pattern, $html)) {
        return preg_replace($pattern, '$1' . $field, $html, 1);
    }
    return $html;
}

$host = "localhost";
$user = "root";
$password = "";
$database = "ALBARINA";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Database connection failed. Please check your XAMPP MySQL service and credentials. Error: " . mysqli_connect_error());
}

// Make sure special characters display correctly (recommended).
mysqli_set_charset($conn, "utf8mb4");

/**
 * Central prepared-statement helper to keep DB access parameterized.
 * Using bound parameters here helps prevent SQL injection.
 */
function dbPrepareAndExecute(mysqli $conn, string $sql, string $types = "", array $params = []): mysqli_stmt|false
{
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return false;
    }

    if ($types !== "" && $params !== []) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }

    if (!mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return false;
    }

    return $stmt;
}

function dbFetchSettingValue(mysqli $conn, string $key): ?string
{
    $stmt = dbPrepareAndExecute(
        $conn,
        "SELECT setting_value FROM site_settings WHERE setting_key = ? LIMIT 1",
        "s",
        [$key]
    );

    if (!$stmt) {
        return null;
    }

    $result = mysqli_stmt_get_result($stmt);
    $value = null;
    if ($result && ($row = mysqli_fetch_assoc($result))) {
        $value = $row["setting_value"];
    }

    mysqli_stmt_close($stmt);
    return $value;
}
?>
