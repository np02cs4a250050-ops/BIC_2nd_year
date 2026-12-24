<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT CourseID, CourseTitle, CourseDescription, CourseImage, CourseLevel FROM Courses WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$levels = ['Beginner', 'Intermediate', 'Advanced'];
$maxSize = 2 * 1024 * 1024; // 2 MB
$allowed = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp',
];

$title = $record['CourseTitle'];
$description = $record['CourseDescription'] ?? '';
$level = $record['CourseLevel'] ?? 'Beginner';
$errors = [];
$newImageFile = null;
$newImagePath = null;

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
        $newImageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $newImagePath = __DIR__ . '/uploads/' . $newImageFile;
        if (!move_uploaded_file($file['tmp_name'], $newImagePath)) {
            $errors[] = 'The image could not be saved.';
            $newImageFile = null;
            $newImagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Courses
                 SET CourseTitle = :title,
                     CourseDescription = :description,
                     CourseLevel = :level,
                     CourseImage = COALESCE(:image, CourseImage)
                 WHERE CourseID = :id'
            );
            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'level' => $level,
                'image' => $newImageFile, // NULL keeps the current image
                'id' => $id,
            ]);
            if ($newImageFile !== null && !empty($record['CourseImage'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['CourseImage']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($newImagePath !== null && is_file($newImagePath)) {
                unlink($newImagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$pageTitle = 'Edit Course - StudyHub';
require __DIR__ . '/header.php';
?>
    <div class="layout">
        <main>
            <section>
                <h2>Edit Course</h2>
                <?php if ($errors): ?>
                    <ul class="errors">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <?php if (!empty($record['CourseImage'])): ?>
                    <img class="current-image" src="uploads/<?= htmlspecialchars(rawurlencode($record['CourseImage'])) ?>" alt="<?= htmlspecialchars($record['CourseTitle']) ?>">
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

                    <button type="submit">Save changes</button>
                </form>
                <p><a href="index.php">Back to courses</a></p>
            </section>
        </main>
    </div>
<?php require __DIR__ . '/footer.php'; ?>
