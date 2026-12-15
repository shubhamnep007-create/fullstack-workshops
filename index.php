<?php
require_once 'functions.php';

$featuredCourses = [
    [
        "title"       => "HTML Foundations",
        "description" => "Learn how to structure a page with semantic elements.",
        "image"       => "images/course-html.svg",
        "alt"         => "HTML course icon showing code brackets",
        "category"    => ["Level" => "Beginner", "Length" => "4 weeks"]
    ],
    [
        "title"       => "CSS Layouts",
        "description" => "Flexbox, Grid and media queries with small examples.",
        "image"       => "images/course-css.svg",
        "alt"         => "CSS course icon showing curly braces",
        "category"    => ["Level" => "Beginner", "Length" => "5 weeks"]
    ],
    [
        "title"       => "PHP Basics",
        "description" => "Run code on the server and build your first dynamic page.",
        "image"       => "images/course-php.svg",
        "alt"         => "PHP course icon showing the PHP opening tag",
        "category"    => ["Level" => "Intermediate", "Length" => "6 weeks"]
    ]
];

// ---------- Use the functions ----------
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks      = getTotalWeeks($featuredCourses);
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>My Learning Platform</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	  <!--1. HEADER: branding + nav -->
  <header>
    <a href="#top">My Learning Platform</a>
    <nav>
      <ul>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#materials">Study Materials</a></li>
        <li><a href="#tutorials">Tutorials</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <!-- 2. MAIN: content + sidebar -->
  <main id="top">

  <div class="content">
  <section id="courses">
  <h2>Courses</h2>
  <p>Pick a course and work through it at your own pace.</p>

  <div class="course-grid">
  <?php foreach ($featuredCourses as $course): ?>
    <article class="card">
      <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
      <h3><?= $course["title"] ?></h3>
      <p><?= $course["description"] ?></p>
      <ul>
        <li><?= $course["category"]["Level"] ?></li>
        <li><?= formatDuration((int) $course["category"]["Length"]) ?></li>
      </ul>
      <a href="#">Start course</a>
    </article>
  <?php endforeach;
  ?>
  </div>

  <h3>Beginner Courses</h3>
  <div class="course-grid">
  <?php foreach ($beginnerCourses as $course): ?>
    <article class="card">
      <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
      <h3><?= $course["title"] ?></h3>
      <p><?= $course["description"] ?></p>
      <ul>
        <li><?= $course["category"]["Level"] ?></li>
        <li><?= $course["category"]["Length"] ?></li>
      </ul>
      <a href="#">Start course</a>
    </article>
  <?php endforeach; ?>
  </div>

<h3>Courses at a glance</h3>
<ul>
  <?php foreach ($courseSummaries as $summary): ?>
    <li><?= $summary ?></li>
  <?php endforeach; ?>
</ul>

<p>Total study time: <?= formatDuration($totalWeeks) ?></p>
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
    <li>Week 1: Workshop upload</li>
    <li>Week 2: PHP exercises</li>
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
    <li><a href="https://www.w3schools.com/css" target="_blank" rel="noopener">W3Schools CSS</a></li>
    <li><a href="https://flexboxfroggy.com/" target="_blank" rel="noopener">Flexbox Froggy</a></li>
  </ul>
</aside>

</main>

  <!-- 3. FOOTER -->
<footer id="contact">
  <div>
    <h3>My Learning Platform</h3>
    <p>A student learning resource platform for Week 1.</p>
  </div>
  <div>
    <h3>Explore</h3>
    <ul>
      <li><a href="#courses">Courses</a></li>
      <li><a href="#materials">Study Materials</a></li>
      <li><a href="#tutorials">Tutorials</a></li>
    </ul>
  </div>
  <div>
    <h3>Contact</h3>
    <p>Herald College Kathmandu</p>
  </div>
  <small>&copy; 2026 My Learning Platform</small>
</footer>
</body>
</html>