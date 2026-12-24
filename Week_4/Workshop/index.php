<?php
require __DIR__ . '/connect.php';

$levels = ['Beginner', 'Intermediate', 'Advanced'];

// Search, filter and pagination
$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
if ($filter !== '' && !in_array($filter, $levels, true)) {
    $filter = '';
}
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;
$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'CourseTitle LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'CourseLevel = :filter';
    $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Courses';
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;
$sql = 'SELECT CourseID, CourseTitle, CourseDescription, CourseImage, CourseLevel'
     . $fromSql . $whereSql
     . ' ORDER BY CourseID DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

$pageTitle = 'StudyHub - Student Learning Resources';
require __DIR__ . '/header.php';
?>
    <div class="layout">
        <main>
            <section id="home">
                <h2>Welcome to StudyHub</h2>
                <p>StudyHub brings together free learning materials, short courses, and practical tutorials in one simple place. Whether you are revising for an exam or learning a new skill, you can start here and follow the links to go deeper.</p>
                <p>On this site you will find:</p>
                <ul>
                    <li>Short courses in web development and computer fundamentals</li>
                    <li>Downloadable study notes and revision checklists</li>
                    <li>Video and audio materials for visual and auditory learners</li>
                    <li>Weekly announcements about new resources</li>
                </ul>
            </section>

            <section id="courses">
                <h2>Featured Courses</h2>
                <p>Each course card below includes a short description and a link to a trusted external tutorial.</p>
                <div class="cards">
                    <?php if (!$rows): ?>
                        <p>No records found.</p>
                    <?php endif; ?>
                    <?php foreach ($rows as $row): ?>
                        <article class="card highlight" id="course-<?= (int) $row['CourseID'] ?>">
                            <?php if (!empty($row['CourseImage'])): ?>
                                <img src="uploads/<?= htmlspecialchars(rawurlencode($row['CourseImage'])) ?>" alt="<?= htmlspecialchars($row['CourseTitle']) ?>">
                            <?php endif; ?>
                            <h3><?= htmlspecialchars($row['CourseTitle']) ?></h3>
                            <p><?= htmlspecialchars($row['CourseDescription'] ?? '') ?></p>
                            <?php if (!empty($row['CourseLevel'])): ?>
                                <p class="meta">Level: <?= htmlspecialchars($row['CourseLevel']) ?></p>
                            <?php endif; ?>
                            <div class="button-row">
                                <a class="button" href="https://www.w3schools.com/html/" target="_blank" rel="noopener">Start tutorial</a>
                                <a class="button" href="#resources">See study notes</a>
                                <a class="button secondary" href="edit.php?id=<?= (int) $row['CourseID'] ?>">Edit</a>
                                <a class="button danger" href="delete.php?id=<?= (int) $row['CourseID'] ?>">Delete</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <nav class="pagination" aria-label="Course pages">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <?php
                        $linkParams = ['page' => $i];
                        if ($search !== '') {
                            $linkParams['q'] = $search;
                        }
                        if ($filter !== '') {
                            $linkParams['filter'] = $filter;
                        }
                        $url = 'index.php?' . http_build_query($linkParams);
                        ?>
                        <a href="<?= htmlspecialchars($url) ?>"<?= $i === $page ? ' class="current" aria-current="page"' : '' ?>><?= $i ?></a>
                    <?php endfor; ?>
                </nav>
                <!-- End Pagination -->

                <!-- Search form -->
                <div style="margin: 24px 0;">
                    <form method="get" action="index.php">
                        <input type="search" name="q" placeholder="Search" value="<?= htmlspecialchars($search) ?>">
                        <select name="filter">
                            <option value="">All levels</option>
                            <?php foreach ($levels as $level): ?>
                                <option value="<?= htmlspecialchars($level) ?>"<?= $filter === $level ? ' selected' : '' ?>><?= htmlspecialchars($level) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit">Search</button>
                        <a href="index.php">Reset</a>
                    </form>
                </div>
                <!-- End Search form -->
            </section>

            <section id="resources">
                <h2>Study Resources</h2>
                <p>Use this checklist when you revise. Work through the steps in order.</p>
                <ol>
                    <li>Read the lesson notes for the topic.</li>
                    <li>Watch the short video in the multimedia section.</li>
                    <li>Practise by writing a small example yourself.</li>
                    <li>Check your work against the list below.</li>
                </ol>
                <p>Quick revision checklist:</p>
                <ul>
                    <li>Use headings in the correct order.</li>
                    <li>Give every image a useful alt text.</li>
                    <li>Test your page on a phone and a laptop.</li>
                    <li>Check that all links open correctly.</li>
                </ul>
                <div class="button-row">
                    <a class="button" href="https://www.w3schools.com/html/" target="_blank" rel="noopener">HTML reference</a>
                    <a class="button" href="https://www.w3schools.com/css/" target="_blank" rel="noopener">CSS reference</a>
                </div>
            </section>

            <section id="multimedia">
                <h2>Multimedia Learning</h2>
                <p>This section demonstrates how images, captions, video, and audio can support learning. The video is a practice file from the W3Schools HTML tutorial; the kitten meow is a public-domain sound from Wikimedia Commons.</p>

                <figure>
                    <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=800" alt="Rows of books on library shelves">
                    <figcaption>The library is a good starting point when researching a new topic.</figcaption>
                </figure>

                <div class="media-block">
                    <h3>Video Tutorial Sample</h3>
                    <video controls>
                        <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
                        Your browser does not support the video element.
                    </video>
                </div>

                <div class="media-block">
                    <h3>Kitten Meow Sample</h3>
                    <audio controls>
                        <source src="https://upload.wikimedia.org/wikipedia/commons/6/6b/Meow_of_a_pleading_cat.oga" type="audio/ogg">
                        Your browser does not support the audio element.
                    </audio>
                </div>
            </section>

            <section id="announcements">
                <h2>Announcements</h2>
                <article>
                    <h3>New resources added this week</h3>
                    <p>Three new practice exercises are now available in the Study Resources section. Start with the revision checklist and then try the examples on your own.</p>
                </article>
                <article>
                    <h3>Reminder: test on a small screen</h3>
                    <p>Always check your work on a phone-sized window. The layout changes so the sidebar moves below the main content and the cards stack in one column.</p>
                </article>
            </section>
        </main>

        <aside>
            <h2>Quick Information</h2>
            <p>Useful links and dates for this week.</p>
            <ul>
                <li><a href="https://www.w3schools.com/html/" target="_blank" rel="noopener">HTML tutorial</a></li>
                <li><a href="https://www.w3schools.com/css/" target="_blank" rel="noopener">CSS tutorial</a></li>
                <li><a href="#courses">Browse the courses</a></li>
                <li><a href="#multimedia">Open multimedia</a></li>
            </ul>
            <div class="notice">
                <strong>Study tip:</strong> short, regular practice sessions work better than one long session.
            </div>
        </aside>
    </div>

<?php require __DIR__ . '/footer.php'; ?>
