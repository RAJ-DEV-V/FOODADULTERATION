<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

$_SESSION = [];
session_destroy();

header('Location: ' . buildRedirect('Admin session ended.'));
exit;
?>
