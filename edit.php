<?php
require __DIR__ . '/auth_check.php';
require_once __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// Load the course we are editing
$stmt = $pdo->prepare(
    'SELECT CourseID, Title, Description, LengthWeeks, LevelID, CourseImage
     FROM Course WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$levels      = $pdo->query('SELECT LevelID, LevelName FROM CourseLevel ORDER BY LevelID')->fetchAll();
$validLevels = array_map('intval', array_column($levels, 'LevelID'));

// Start with the saved values
$title        = $record['Title'];
$description  = $record['Description'];
$length       = $record['LengthWeeks'];
$levelId      = $record['LevelID'];
$currentImage = $record['CourseImage'];
$errors       = [];
$imageFile    = null;
$imagePath    = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $length      = trim($_POST['length'] ?? '');
    $levelId     = trim($_POST['level'] ?? '');

    // ---------- Validate the text fields ----------
    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required (maximum 100 characters).';
    }
    if ($description === '' || mb_strlen($description) > 255) {
        $errors[] = 'Description is required (maximum 255 characters).';
    }
    $lengthInt = filter_var($length, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 52],
    ]);
    if ($lengthInt === false) {
        $errors[] = 'Length must be a whole number of weeks from 1 to 52.';
    }
    if (!in_array((int) $levelId, $validLevels, true)) {
        $errors[] = 'Please choose a level from the list.';
    }

    // ---------- Validate the image (optional) ----------
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime  = $finfo->file($file['tmp_name']);      // the real type
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    // ---------- Save the file under a name we choose ----------
    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[]  = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    // ---------- Update the course ----------
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Course
                 SET Title = :title,
                     Description = :description,
                     LengthWeeks = :length,
                     LevelID = :level,
                     CourseImage = COALESCE(:image, CourseImage)
                 WHERE CourseID = :id'
            );
            $stmt->execute([
                'title'       => $title,
                'description' => $description,
                'length'      => $lengthInt,
                'level'       => (int) $levelId,
                'image'       => $imageFile,   // NULL keeps the current image
                'id'          => $id,
            ]);

            // A new image was saved, so remove the old file
            if ($imageFile !== null && !empty($record['CourseImage'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['CourseImage']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The course could not be saved. Please try again.';
        }
    }
}

$pageTitle  = 'Edit course';
$mainClass  = 'single';
$buttonText = 'Save changes';
require __DIR__ . '/header.php';
?>

    <div class="content">
      <h2>Edit course</h2>
      <?php require __DIR__ . '/form.php'; ?>
      <p><a href="index.php">Back to courses</a></p>
    </div>

<?php require __DIR__ . '/footer.php'; ?>