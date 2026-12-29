<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$error    = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } elseif (mb_strlen($username) > 50) {
        $error = 'The username can have at most 50 characters.';
    } else {
        // username already taken?
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            // store only the hash, never the plain password
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}

$pageTitle = 'Register';
$mainClass = 'single';
require __DIR__ . '/header.php';
?>

    <div class="content">
      <h2>Register</h2>

      <?php if ($error): ?>
        <p class="errors"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>

      <form method="post" class="form-card">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" autocomplete="username"
               value="<?= htmlspecialchars($username) ?>">

        <label for="password">Password</label>
        <input type="password" id="password" name="password" autocomplete="new-password">

        <button type="submit">Register</button>
      </form>

      <p>Already have an account? <a href="login.php">Log in</a></p>
    </div>

<?php require __DIR__ . '/footer.php'; ?>