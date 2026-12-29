<?php
// header.php: the top of every page (head, header, nav, start of main)
$pageTitle = $pageTitle ?? 'My Learning Platform';
$mainClass = $mainClass ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <a href="index.php">My Learning Platform</a>
    <nav>
      <ul>
        <li><a href="index.php#courses">Courses</a></li>
        <li><a href="index.php#materials">Study Materials</a></li>
        <li><a href="index.php#tutorials">Tutorials</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
          <li><a href="add.php">Add Course</a></li>
          <li><a href="logout.php">Logout (<?= htmlspecialchars($_SESSION['username']) ?>)</a></li>
        <?php else: ?>
          <li><a href="login.php">Login</a></li>
          <li><a href="register.php">Register</a></li>
        <?php endif; ?>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <main id="top" class="<?= htmlspecialchars($mainClass) ?>">