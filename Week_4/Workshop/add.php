<?php
require __DIR__ . '/connect.php';

$levels = ['Beginner', 'Intermediate', 'Advanced'];
$maxSize = 2 * 1024 * 1024; // 2 MB
$allowed = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp',
];

$errors = [];
$title = '';
$description = '';
$level = 'Beginner';
$imageFile = null;
$imagePath = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = $_POST['level'] ?? '';

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must be 150 characters or fewer.';
    }
    if (mb_strlen($description) > 2000) {
        $errors[] = 'Description must be 2000 characters or fewer.';
    }
    if (!in_array($level, $levels, true)) {
        $errors[] = 'Please choose a valid level.';
    }

    $mime = null;
    $file = $_FILES['file'] ?? null;
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Courses (CourseTitle, CourseDescription, CourseLevel, CourseImage)
                 VALUES (:title, :description, :level, :image)'
            );
            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'level' => $level,
                'image' => $imageFile, // NULL when no file was chosen
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$pageTitle = 'Add Course - StudyHub';
require __DIR__ . '/header.php';
?>
    <div class="layout">
        <main>
            <section>
                <h2>Add Course</h2>
                <?php if ($errors): ?>
                    <ul class="errors">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <form method="post" enctype="multipart/form-data">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" maxlength="150" value="<?= htmlspecialchars($title) ?>">

                    <label for="description">Description</label>
                    <textarea id="description" name="description" maxlength="2000"><?= htmlspecialchars($description) ?></textarea>

                    <label for="level">Level</label>
                    <select id="level" name="level">
                        <?php foreach ($levels as $option): ?>
                            <option value="<?= htmlspecialchars($option) ?>"<?= $level === $option ? ' selected' : '' ?>><?= htmlspecialchars($option) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
                    <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

                    <button type="submit">Add</button>
                </form>
                <p><a href="index.php">Back to courses</a></p>
            </section>
        </main>
    </div>
<?php require __DIR__ . '/footer.php'; ?>
