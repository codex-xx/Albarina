<?php
require_once dirname(__DIR__) . "/Secret.php";

startSecureSession();
header("Content-Type: application/json; charset=UTF-8");

function sad256(string $value): string
{
    return hash("sha256", $value);
}

function isValidUsername(string $username): bool
{
    return (bool) preg_match('/^[A-Za-z0-9_]{3,30}$/', $username);
}

function isValidLoginIdentifier(string $value): bool
{
    return isValidUsername($value) || (bool) filter_var($value, FILTER_VALIDATE_EMAIL);
}

function generateCaptcha(): string
{
    $letters = "ABCDEFGHJKLMNPQRSTUVWXYZ23456789";
    $captcha = "";
    for ($i = 0; $i < 6; $i++) {
        $captcha .= $letters[random_int(0, strlen($letters) - 1)];
    }
    return $captcha;
}

function jsonResponse(int $statusCode, array $payload): never
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_SLASHES);
    exit();
}

function looksLikeSqlInjection(string $value): bool
{
    return (bool) preg_match(
        '/(\'|\"|--|\bunion\b|\bselect\b|\binsert\b|\bupdate\b|\bdelete\b|\bdrop\b|\bor\b\s+\d+=\d+|\bor\b\s+\'[^\']*\'\s*=\s*\'[^\']*\')/i',
        $value
    );
}

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $_SESSION["captcha"] = generateCaptcha();
    jsonResponse(200, [
        "success" => true,
        "csrf_token" => ensureCsrfToken(),
        "captcha" => $_SESSION["captcha"],
        "message" => "Use these values for the next POST /api/login.php request."
    ]);
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    jsonResponse(405, [
        "success" => false,
        "message" => "Method not allowed."
    ]);
}

$rawBody = file_get_contents("php://input");
$data = json_decode($rawBody, true);
if (!is_array($data)) {
    jsonResponse(400, [
        "success" => false,
        "message" => "Invalid JSON body."
    ]);
}

$csrfToken = $data["csrf_token"] ?? null;
$loginIdentifier = trim((string) ($data["username"] ?? $data["email"] ?? $data["login_identifier"] ?? ""));
$password = (string) ($data["password"] ?? "");
$captchaInput = trim((string) ($data["captcha"] ?? ""));

if (looksLikeSqlInjection($loginIdentifier) || looksLikeSqlInjection($password)) {
    jsonResponse(200, [
        "success" => false,
        "status" => "blocked",
        "message" => "Potential SQL injection pattern detected. Request blocked.",
        "demo" => [
            "would_target" => "users table",
            "sensitive_fields_protected" => ["id", "email", "password_hash"],
            "protection_used" => ["prepared statements", "input validation"],
            "demo_purpose" => "School-safe demonstration of SQL injection prevention"
        ],
        "protection" => [
            "prepared_statements" => true,
            "input_validation" => true,
            "query_executed" => false
        ],
        "input_received" => [
            "login_identifier" => $loginIdentifier,
            "password_preview" => substr($password, 0, 12)
        ],
        "notes" => [
            "This endpoint is intentionally safe for Postman demonstrations.",
            "It returns JSON to show that suspicious payloads are rejected.",
            "No raw SQL was built or executed from this input."
        ]
    ]);
}

if (!validateCsrfToken($csrfToken)) {
    $_SESSION["captcha"] = generateCaptcha();
    jsonResponse(403, [
        "success" => false,
        "message" => "Invalid security token.",
        "captcha" => $_SESSION["captcha"]
    ]);
}

if (!isset($_SESSION["captcha"]) || strtolower($captchaInput) !== strtolower($_SESSION["captcha"])) {
    $_SESSION["captcha"] = generateCaptcha();
    jsonResponse(422, [
        "success" => false,
        "message" => "Invalid captcha code.",
        "captcha" => $_SESSION["captcha"]
    ]);
}

if (!isValidLoginIdentifier($loginIdentifier) || $password === "") {
    $_SESSION["captcha"] = generateCaptcha();
    jsonResponse(422, [
        "success" => false,
        "message" => "Invalid username/email or password.",
        "captcha" => $_SESSION["captcha"]
    ]);
}

$identifierHash = sad256($loginIdentifier);
$stmt = dbPrepareAndExecute(
    $conn,
    "SELECT id, password_hash, email FROM users WHERE (username_hash = ? OR email = ?) AND is_active = 1 LIMIT 1",
    "ss",
    [$identifierHash, $loginIdentifier]
);

if (!$stmt) {
    $_SESSION["captcha"] = generateCaptcha();
    jsonResponse(500, [
        "success" => false,
        "message" => "Database error.",
        "captcha" => $_SESSION["captcha"]
    ]);
}

$result = mysqli_stmt_get_result($stmt);
$user = $result ? mysqli_fetch_assoc($result) : null;
mysqli_stmt_close($stmt);

if (!$user || !password_verify($password, $user["password_hash"])) {
    $_SESSION["captcha"] = generateCaptcha();
    jsonResponse(401, [
        "success" => false,
        "message" => "Invalid username/email or password.",
        "captcha" => $_SESSION["captcha"]
    ]);
}

session_regenerate_id(true);
$_SESSION["user_id"] = $user["id"];
$_SESSION["username"] = filter_var($loginIdentifier, FILTER_VALIDATE_EMAIL)
    ? ($user["email"] ?? $loginIdentifier)
    : $loginIdentifier;

jsonResponse(200, [
    "success" => true,
    "message" => "Login successful.",
    "redirect" => "/CASTILLO/dashboard.php",
    "user" => [
        "id" => (int) $user["id"],
        "email" => $user["email"] ?? null,
        "display_name" => $_SESSION["username"]
    ]
]);
