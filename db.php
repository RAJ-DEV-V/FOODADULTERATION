<?php
declare(strict_types=1);

session_start();

$host = 'localhost';
$dbName = 'campus_connect';
$dbUser = 'root';
$dbPass = '';
$charset = 'utf8mb4';

$adminUsername = 'admin';
$adminPassword = 'campus123';

$dsn = "mysql:host={$host};dbname={$dbName};charset={$charset}";

try {
    $pdo = new PDO(
        $dsn,
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $exception) {
    http_response_code(500);
    die('Database connection failed. Please verify your XAMPP MySQL settings and import the SQL file.');
}

function sanitizeInput(string $value): string
{
    return trim(filter_var($value, FILTER_SANITIZE_SPECIAL_CHARS));
}

function isValidLinkedInUrl(string $url): bool
{
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        return false;
    }

    $parts = parse_url($url);

    if (!$parts || empty($parts['host'])) {
        return false;
    }

    $host = strtolower($parts['host']);
    $allowedHosts = ['linkedin.com', 'www.linkedin.com', 'in.linkedin.com'];

    if (!in_array($host, $allowedHosts, true)) {
        return false;
    }

    return isset($parts['path']) && preg_match('#^/(in|pub|company)/#', $parts['path']) === 1;
}

function buildRedirect(string $message, string $type = 'success'): string
{
    return 'index.php?message=' . urlencode($message) . '&type=' . urlencode($type);
}

function isAdminLoggedIn(): bool
{
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}
?>
