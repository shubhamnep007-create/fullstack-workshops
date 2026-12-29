<?php
require __DIR__ . '/session_config.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/connect.php';

// 1. Read the search, filter and page number from the URL
$search      = trim($_GET['q'] ?? '');
$levelFilter = (int) ($_GET['level'] ?? 0);        // 0 means all levels
$page        = max(1, (int) ($_GET['page'] ?? 1));
$perPage     = 3;                                  // small, so you can see pagination (use 10 later)

// 2. Build the WHERE part from whatever the user chose
$where  = [];
$params = [];

if ($search !== '') {
    $where[] = 'c.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($levelFilter > 0) {
    $where[] = 'c.LevelID = :level';
    $params['level'] = $levelFilter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM Course c INNER JOIN CourseLevel l ON c.LevelID = l.LevelID';

// 3. Count the matching rows, so we know how many pages there are
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));
$page         = min($page, $totalPages);
$offset       = ($page - 1) * $perPage;

// 4. Fetch just this page's rows
$sql = 'SELECT c.CourseID, c.Title, c.Description, c.ImagePath, c.ImageAlt,
               c.CourseImage, c.LengthWeeks, l.LevelName'
     . $fromSql . $whereSql
     . ' ORDER BY c.CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll();

// 5. The levels for the filter dropdown
$levels = $pdo->query('SELECT LevelID, LevelName FROM CourseLevel ORDER BY LevelID')->fetchAll();

$pageTitle = 'My Learning Platform';
require __DIR__ . '/header.php';
?>

    <div class="content">

      <section id="courses">
        <h2>Courses</h2>
        <p>Search, filter and browse the courses stored in the database.</p>

        <form method="get" action="index.php" class="search-bar">
          <input type="search" name="q" placeholder="Search courses"
                 value="<?= htmlspecialchars($search) ?>">
          <select name="level">
            <option value="0">All levels</option>
            <?php foreach ($levels as $level): ?>
              <option value="<?= (int) $level['LevelID'] ?>"
                <?= $levelFilter === (int) $level['LevelID'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($level['LevelName']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <button type="submit">Search</button>
          <a href="index.php">Reset</a>
        </form>

        <?php if (!$courses): ?>
          <p>No records found.</p>
        <?php endif; ?>

        <div class="course-grid">
          <?php foreach ($courses as $course): ?>
            <?php
              // Show the uploaded image if there is one, otherwise the Week 3 icon
              if (!empty($course['CourseImage'])) {
                  $src = 'uploads/' . rawurlencode($course['CourseImage']);
                  $alt = $course['Title'];
              } elseif (!empty($course['ImagePath'])) {
                  $src = $course['ImagePath'];
                  $alt = $course['ImageAlt'] ?? $course['Title'];
              } else {
                  $src = '';
                  $alt = '';
              }
            ?>
            <article class="card">
              <?php if ($src !== ''): ?>
                <img src="<?= htmlspecialchars($src) ?>" alt="<?= htmlspecialchars($alt) ?>">
              <?php endif; ?>
              <h3><?= htmlspecialchars($course['Title']) ?></h3>
              <p><?= htmlspecialchars($course['Description']) ?></p>
              <ul>
                <li><?= htmlspecialchars($course['LevelName']) ?></li>
                <li><?= htmlspecialchars(formatDuration((int) $course['LengthWeeks'])) ?></li>
              </ul>
              <div class="card-actions">
                <a href="edit.php?id=<?= (int) $course['CourseID'] ?>">Edit</a>
                <a href="delete.php?id=<?= (int) $course['CourseID'] ?>">Delete</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
          <div class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
              <?php
                $linkParams = ['page' => $i];
                if ($search !== '')    { $linkParams['q'] = $search; }
                if ($levelFilter > 0)  { $linkParams['level'] = $levelFilter; }
                $url = 'index.php?' . http_build_query($linkParams);
              ?>
              <a href="<?= htmlspecialchars($url) ?>"
                 class="<?= $i === $page ? 'current' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
          </div>
        <?php endif; ?>
      </section>

      <section id="materials">
        <h2>Study Materials</h2>
        <p>Watch, listen and read. Use whichever way suits you.</p>

        <div class="media-row">

          <article class="media-item">
            <h3>Video lesson: How a website works</h3>
            <video controls>
              <source src="media/intro-lesson.mp4" type="video/mp4">
              Your browser does not support the video tag.
            </video>
            <p>A short walkthrough of what happens when you open a page.</p>
          </article>

          <article class="media-item">
            <h3>Audio: Five study habits</h3>
            <audio controls>
              <source src="media/study-tips.mp3" type="audio/mpeg">
              Your browser does not support the audio tag.
            </audio>
            <p>Listen on the bus. Each habit takes under a minute.</p>

            <figure>
              <img src="images/study-desk.svg" alt="A desk with a laptop, a notebook and a lamp">
              <figcaption>A tidy desk makes a long study session easier.</figcaption>
            </figure>
          </article>

        </div>

        <h3>Downloadable notes</h3>
        <ul>
          <li><a href="#">HTML semantic elements cheat sheet</a></li>
          <li><a href="#">Flexbox properties at a glance</a></li>
          <li><a href="#">CSS Grid cheat sheet</a></li>
        </ul>
      </section>

      <section id="tutorials">
        <h2>Tutorials</h2>
        <p>Short, practical guides. Follow them in order.</p>

        <ol class="tutorial-list">
          <li>
            <h3>Build your first page</h3>
            <p>Create index.html and see it in the browser.</p>
            <a href="#">Read tutorial</a>
          </li>
          <li>
            <h3>Style it with CSS</h3>
            <p>Colours, fonts, spacing and borders.</p>
            <a href="#">Read tutorial</a>
          </li>
          <li>
            <h3>Lay it out with Flexbox</h3>
            <p>Make a navigation bar in three lines.</p>
            <a href="#">Read tutorial</a>
          </li>
          <li>
            <h3>Make it responsive</h3>
            <p>Use media queries for phone, tablet and desktop.</p>
            <a href="#">Read tutorial</a>
          </li>
        </ol>
      </section>

    </div>

    <aside>
      <h2>Quick info</h2>

      <h3>Upcoming deadlines</h3>
      <ul>
        <li>Week 4: Workshop upload</li>
        <li>Week 5: Sessions and login</li>
        <li>Week 7: Practical exam</li>
      </ul>

      <h3>Study tips</h3>
      <ul>
        <li>Study in short blocks of 25 minutes.</li>
        <li>Commit your work after every task.</li>
        <li>Read the docs before asking for help.</li>
      </ul>

      <h3>Useful links</h3>
      <ul>
        <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a></li>
        <li><a href="https://www.php.net/manual/en/book.pdo.php" target="_blank" rel="noopener">PHP Manual: PDO</a></li>
      </ul>
    </aside>

<?php require __DIR__ . '/footer.php'; ?>