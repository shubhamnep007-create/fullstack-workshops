<?php
require __DIR__ . '/auth_check.php';
require_once __DIR__ . '/connect.php';

$errors      = [];
$title       = '';
$description = '';
$length      = '';
$levelId     = '';
$imageFile   = null;
$imagePath   = null;

// The levels for the dropdown, and the only IDs we accept
$levels      = $pdo->query('SELECT LevelID, LevelName FROM CourseLevel ORDER BY LevelID')->fetchAll();
$validLevels = array_map('intval', array_column($levels, 'LevelID'));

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

    // ---------- Save the course ----------
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Course (Title, Description, LengthWeeks, LevelID, CourseImage)
                 VALUES (:title, :description, :length, :level, :image)'
            );
            $stmt->execute([
                'title'       => $title,
                'description' => $description,
                'length'      => $lengthInt,
                'level'       => (int) $levelId,
                'image'       => $imageFile,   // NULL when no file was chosen
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);            // do not keep a file with no record
            }
            error_log($e->getMessage());
            $errors[] = 'The course could not be saved. Please try again.';
        }
    }
}

$pageTitle  = 'Add course';
$mainClass  = 'single';
$buttonText = 'Add course';
require __DIR__ . '/header.php';
?>

    <div class="content">
      <h2>Add course</h2>
      <?php require __DIR__ . '/form.php'; ?>
      <p><a href="index.php">Back to courses</a></p>
    </div>

<?php require __DIR__ . '/footer.php'; ?>