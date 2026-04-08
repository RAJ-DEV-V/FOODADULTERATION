<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

$message = isset($_GET['message']) ? sanitizeInput((string) $_GET['message']) : '';
$messageType = isset($_GET['type']) ? sanitizeInput((string) $_GET['type']) : 'success';

$usersStmt = $pdo->query('SELECT * FROM users ORDER BY created_at DESC');
$users = $usersStmt->fetchAll();

$courses = [];
$years = [];

foreach ($users as $user) {
    $courses[] = $user['course'];
    $years[] = $user['year'];
}

$courses = array_values(array_unique(array_filter($courses)));
$years = array_values(array_unique(array_filter($years)));
sort($courses);
sort($years);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Connect Hub</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="hero-shell">
        <nav class="navbar navbar-expand-lg py-3">
            <div class="container">
                <a class="navbar-brand fw-bold" href="index.php">Campus Connect Hub</a>
                <div class="d-flex align-items-center gap-2">
                    <?php if (isAdminLoggedIn()): ?>
                        <span class="admin-pill">Admin Mode</span>
                        <a href="logout.php" class="btn btn-outline-secondary btn-sm">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline-primary btn-sm">Admin Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>

        <header class="container hero-section">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="eyebrow">Campus Networking Platform</span>
                    <h1 class="display-5 fw-bold mt-3">Discover peers, mentors, and future collaborators through LinkedIn.</h1>
                    <p class="lead text-secondary mt-3">A lightweight campus directory for students to share professional profiles, showcase skills, and make stronger academic and career connections.</p>
                    <div class="hero-stats">
                        <div>
                            <strong><?= count($users); ?></strong>
                            <span>Profiles shared</span>
                        </div>
                        <div>
                            <strong><?= count($courses); ?></strong>
                            <span>Courses represented</span>
                        </div>
                        <div>
                            <strong><?= count($years); ?></strong>
                            <span>Year groups active</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="form-panel shadow-lg">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h2 class="h4 mb-1">Share your profile</h2>
                                <p class="text-secondary mb-0">Add your LinkedIn so classmates can connect with you.</p>
                            </div>
                            <span class="badge text-bg-light">Free</span>
                        </div>

                        <?php if ($message !== ''): ?>
                            <div class="alert <?= $messageType === 'error' ? 'alert-danger' : 'alert-success'; ?> alert-dismissible fade show" role="alert">
                                <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <form action="add_user.php" method="POST" id="userSubmissionForm" novalidate>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="name" name="name" maxlength="100" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="college" class="form-label">College / University</label>
                                    <input type="text" class="form-control" id="college" name="college" maxlength="150" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="course" class="form-label">Course / Branch</label>
                                    <input type="text" class="form-control" id="course" name="course" maxlength="100" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="year" class="form-label">Year</label>
                                    <select class="form-select" id="year" name="year" required>
                                        <option value="">Choose...</option>
                                        <option value="1st Year">1st Year</option>
                                        <option value="2nd Year">2nd Year</option>
                                        <option value="3rd Year">3rd Year</option>
                                        <option value="4th Year">4th Year</option>
                                        <option value="Postgraduate">Postgraduate</option>
                                        <option value="Alumni">Alumni</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="skills" class="form-label">Skills</label>
                                    <input type="text" class="form-control" id="skills" name="skills" maxlength="255" placeholder="e.g. Web Development, Java, UI Design" required>
                                </div>
                                <div class="col-12">
                                    <label for="linkedin_url" class="form-label">LinkedIn Profile URL</label>
                                    <input type="url" class="form-control" id="linkedin_url" name="linkedin_url" placeholder="https://www.linkedin.com/in/your-profile" required>
                                    <div class="invalid-feedback">Enter a valid LinkedIn profile URL.</div>
                                </div>
                                <div class="col-12">
                                    <label for="photo_url" class="form-label">Profile Photo URL <span class="text-secondary">(optional)</span></label>
                                    <input type="url" class="form-control" id="photo_url" name="photo_url" placeholder="https://example.com/photo.jpg">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 mt-4">Submit Profile</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>
    </div>

    <main class="container pb-5">
        <section class="filter-panel mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-lg-4">
                    <label for="searchInput" class="form-label">Search by name or skill</label>
                    <input type="text" id="searchInput" class="form-control" placeholder="Search profiles">
                </div>
                <div class="col-md-4 col-lg-2">
                    <label for="courseFilter" class="form-label">Course</label>
                    <select id="courseFilter" class="form-select">
                        <option value="">All Courses</option>
                        <?php foreach ($courses as $course): ?>
                            <option value="<?= htmlspecialchars($course, ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($course, ENT_QUOTES, 'UTF-8'); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 col-lg-2">
                    <label for="yearFilter" class="form-label">Year</label>
                    <select id="yearFilter" class="form-select">
                        <option value="">All Years</option>
                        <?php foreach ($years as $year): ?>
                            <option value="<?= htmlspecialchars($year, ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($year, ENT_QUOTES, 'UTF-8'); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 col-lg-2">
                    <label for="sortSelect" class="form-label">Sort By</label>
                    <select id="sortSelect" class="form-select">
                        <option value="newest">Newest First</option>
                        <option value="alphabetical">Alphabetical</option>
                    </select>
                </div>
                <div class="col-lg-2">
                    <button type="button" id="resetFilters" class="btn btn-light border w-100">Reset</button>
                </div>
            </div>
        </section>

        <section class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="h3 mb-1">Community Profiles</h2>
                <p class="text-secondary mb-0">Browse the campus network and open profiles directly on LinkedIn.</p>
            </div>
            <span class="results-count" id="resultsCount"><?= count($users); ?> results</span>
        </section>

        <section class="row g-4" id="profilesContainer">
            <?php if (empty($users)): ?>
                <div class="col-12">
                    <div class="empty-state text-center">
                        <h3 class="h4">No profiles yet</h3>
                        <p class="text-secondary mb-0">Be the first student to share a LinkedIn profile with the campus community.</p>
                    </div>
                </div>
            <?php endif; ?>

            <?php foreach ($users as $user): ?>
                <?php
                $skillItems = array_values(array_filter(array_map('trim', explode(',', (string) $user['skills']))));
                $cardSearchBlob = strtolower($user['name'] . ' ' . $user['skills'] . ' ' . $user['course'] . ' ' . $user['year']);
                $initials = '';
                foreach (explode(' ', trim((string) $user['name'])) as $namePart) {
                    if ($namePart !== '') {
                        $initials .= strtoupper($namePart[0]);
                    }
                }
                $initials = substr($initials, 0, 2);
                ?>
                <div
                    class="col-md-6 col-xl-4 profile-card-wrap"
                    data-name="<?= strtolower((string) $user['name']); ?>"
                    data-skills="<?= strtolower((string) $user['skills']); ?>"
                    data-course="<?= htmlspecialchars((string) $user['course'], ENT_QUOTES, 'UTF-8'); ?>"
                    data-year="<?= htmlspecialchars((string) $user['year'], ENT_QUOTES, 'UTF-8'); ?>"
                    data-created="<?= htmlspecialchars((string) $user['created_at'], ENT_QUOTES, 'UTF-8'); ?>"
                    data-search="<?= htmlspecialchars($cardSearchBlob, ENT_QUOTES, 'UTF-8'); ?>"
                >
                    <article class="profile-card h-100">
                        <div class="card-top">
                            <?php if (!empty($user['photo_url'])): ?>
                                <img
                                    src="<?= htmlspecialchars((string) $user['photo_url'], ENT_QUOTES, 'UTF-8'); ?>"
                                    alt="<?= htmlspecialchars((string) $user['name'], ENT_QUOTES, 'UTF-8'); ?> profile photo"
                                    class="profile-photo"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                >
                                <div class="profile-fallback" style="display:none;"><?= htmlspecialchars($initials, ENT_QUOTES, 'UTF-8'); ?></div>
                            <?php else: ?>
                                <div class="profile-fallback"><?= htmlspecialchars($initials, ENT_QUOTES, 'UTF-8'); ?></div>
                            <?php endif; ?>
                            <div>
                                <h3 class="h5 mb-1"><?= htmlspecialchars((string) $user['name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                                <p class="text-secondary mb-1"><?= htmlspecialchars((string) $user['college'], ENT_QUOTES, 'UTF-8'); ?></p>
                                <p class="profile-meta mb-0"><?= htmlspecialchars((string) $user['course'], ENT_QUOTES, 'UTF-8'); ?> • <?= htmlspecialchars((string) $user['year'], ENT_QUOTES, 'UTF-8'); ?></p>
                            </div>
                        </div>

                        <div class="skills-wrap">
                            <?php foreach ($skillItems as $skill): ?>
                                <span class="skill-tag"><?= htmlspecialchars($skill, ENT_QUOTES, 'UTF-8'); ?></span>
                            <?php endforeach; ?>
                        </div>

                        <div class="card-actions">
                            <a href="<?= htmlspecialchars((string) $user['linkedin_url'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary flex-grow-1">Connect on LinkedIn</a>
                            <button type="button" class="btn btn-outline-secondary copy-btn" data-link="<?= htmlspecialchars((string) $user['linkedin_url'], ENT_QUOTES, 'UTF-8'); ?>">Copy Profile Link</button>
                        </div>

                        <?php if (isAdminLoggedIn()): ?>
                            <form action="delete_user.php" method="POST" class="mt-3">
                                <input type="hidden" name="id" value="<?= (int) $user['id']; ?>">
                                <button type="submit" class="btn btn-outline-danger btn-sm w-100" onclick="return confirm('Delete this profile entry?');">Delete Entry</button>
                            </form>
                        <?php endif; ?>
                    </article>
                </div>
            <?php endforeach; ?>
        </section>
    </main>

    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="copyToast" class="toast align-items-center text-bg-dark border-0" role="status" aria-live="polite" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">Profile link copied to clipboard.</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>
