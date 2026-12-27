<?php
// form.php: the course form, shared by add.php and edit.php
// Needs: $errors, $title, $description, $length, $levelId, $levels, $buttonText
// Optional: $currentImage (edit page only)
?>
<?php if ($errors): ?>
  <ul class="errors">
    <?php foreach ($errors as $error): ?>
      <li><?= htmlspecialchars($error) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="form-card">

  <label for="title">Title</label>
  <input type="text" id="title" name="title"
         value="<?= htmlspecialchars((string) $title) ?>">

  <label for="description">Description</label>
  <textarea id="description" name="description" rows="3"><?= htmlspecialchars((string) $description) ?></textarea>

  <label for="length">Length (weeks)</label>
  <input type="text" id="length" name="length"
         value="<?= htmlspecialchars((string) $length) ?>">

  <label for="level">Level</label>
  <select id="level" name="level">
    <option value="">Choose a level</option>
    <?php foreach ($levels as $level): ?>
      <option value="<?= (int) $level['LevelID'] ?>"
        <?= (string) $levelId === (string) $level['LevelID'] ? 'selected' : '' ?>>
        <?= htmlspecialchars($level['LevelName']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
  <?php if (!empty($currentImage)): ?>
    <img class="current-image" src="uploads/<?= rawurlencode($currentImage) ?>" alt="Current course image">
    <p class="hint">Choose a new file to replace it, or leave this empty to keep it.</p>
  <?php endif; ?>
  <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

  <button type="submit"><?= htmlspecialchars($buttonText) ?></button>
</form>