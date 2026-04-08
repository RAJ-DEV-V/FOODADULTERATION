<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$name = sanitizeInput((string) ($_POST['name'] ?? ''));
$college = sanitizeInput((string) ($_POST['college'] ?? ''));
$course = sanitizeInput((string) ($_POST['course'] ?? ''));
$year = sanitizeInput((string) ($_POST['year'] ?? ''));
$skills = sanitizeInput((string) ($_POST['skills'] ?? ''));
$linkedinUrl = trim((string) ($_POST['linkedin_url'] ?? ''));
$photoUrl = trim((string) ($_POST['photo_url'] ?? ''));

if ($name === '' || $college === '' || $course === '' || $year === '' || $skills === '' || $linkedinUrl === '') {
    header('Location: ' . buildRedirect('Please fill in all required fields.', 'error'));
    exit;
}

if (!isValidLinkedInUrl($linkedinUrl)) {
    header('Location: ' . buildRedirect('Please provide a valid LinkedIn profile URL.', 'error'));
    exit;
}

if ($photoUrl !== '' && !filter_var($photoUrl, FILTER_VALIDATE_URL)) {
    header('Location: ' . buildRedirect('Profile photo URL must be a valid link.', 'error'));
    exit;
}

try {
    $checkStmt = $pdo->prepare('SELECT id FROM users WHERE linkedin_url = :linkedin_url LIMIT 1');
    $checkStmt->execute(['linkedin_url' => $linkedinUrl]);

    if ($checkStmt->fetch()) {
        header('Location: ' . buildRedirect('This LinkedIn URL has already been submitted.', 'error'));
        exit;
    }

    $insertStmt = $pdo->prepare(
        'INSERT INTO users (name, college, course, year, skills, linkedin_url, photo_url)
         VALUES (:name, :college, :course, :year, :skills, :linkedin_url, :photo_url)'
    );

    $insertStmt->execute([
        'name' => $name,
        'college' => $college,
        'course' => $course,
        'year' => $year,
        'skills' => $skills,
        'linkedin_url' => $linkedinUrl,
        'photo_url' => $photoUrl !== '' ? $photoUrl : null,
    ]);

    header('Location: ' . buildRedirect('Profile submitted successfully. Your campus network can now connect with you!'));
    exit;
} catch (PDOException $exception) {
    $errorMessage = $exception->getCode() === '23000'
        ? 'This LinkedIn URL already exists in the directory.'
        : 'Something went wrong while saving your profile.';

    header('Location: ' . buildRedirect($errorMessage, 'error'));
    exit;
}
?>
