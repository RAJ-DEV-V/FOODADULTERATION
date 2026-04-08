<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isAdminLoggedIn()) {
    header('Location: ' . buildRedirect('Unauthorized action.', 'error'));
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: ' . buildRedirect('Invalid profile selected for deletion.', 'error'));
    exit;
}

$deleteStmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
$deleteStmt->execute(['id' => $id]);

header('Location: ' . buildRedirect('Profile entry deleted successfully.'));
exit;
?>
