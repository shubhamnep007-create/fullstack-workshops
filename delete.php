<?php
require __DIR__ . '/auth_check.php';
require_once __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT CourseID, Title, CourseImage FROM Course WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';

// Only a POST request deletes. A plain link never can.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Course WHERE CourseID = :id');
        $del->execute(['id' => $id]);

        // The row is gone, so remove its image file too
        if (!empty($record['CourseImage'])) {
            $path = __DIR__ . '/uploads/' . basename($record['CourseImage']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This course could not be deleted. It may still have resources attached.';
    }
}

$pageTitle = 'Delete course';
$mainClass = 'single';
require __DIR__ . '/header.php';
?>

    <div class="content">
      <h2>Delete course</h2>

      <?php if ($error): ?>
        <p class="errors"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>

      <p>Are you sure you want to delete
         <strong><?= htmlspecialchars($record['Title']) ?></strong>?</p>

      <form method="post">
        <button type="submit" class="btn-danger">Yes, delete</button>
        <a href="index.php">Cancel</a>
      </form>
    </div>

<?php require __DIR__ . '/footer.php'; ?>