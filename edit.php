
<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM courses WHERE course_id = :id');
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();
if (!$course) {
    exit('Record not found.');
}

$levels = $pdo->query('SELECT level_id, level_name FROM course_levels ORDER BY level_name')->fetchAll();
$errors = [];
$courseName = $course['course_name'];
$description = $course['description'];
$imageUrl = $course['image_url'];
$imageAlt = $course['image_alt'];
$durationWeeks = (string) $course['duration_weeks'];
$levelId = (string) $course['level_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseName = trim($_POST['course_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $imageUrl = trim($_POST['image_url'] ?? '');
    $imageAlt = trim($_POST['image_alt'] ?? '');
    $durationWeeks = trim($_POST['duration_weeks'] ?? '');
    $levelId = trim($_POST['level_id'] ?? '');

    if ($courseName === '' || strlen($courseName) > 100) {
        $errors[] = 'Course name is required and must be 100 characters or fewer.';
    }
    if ($description === '') {
        $errors[] = 'Description is required.';
    }
    if (strlen($imageUrl) > 500) {
        $errors[] = 'Image URL must be 500 characters or fewer.';
    }
    if (strlen($imageAlt) > 255) {
        $errors[] = 'Image description must be 255 characters or fewer.';
    }

    $validDuration = filter_var($durationWeeks, FILTER_VALIDATE_INT);
    if ($validDuration === false || $validDuration < 1) {
        $errors[] = 'Duration must be a whole number greater than zero.';
    }

    $validLevel = filter_var($levelId, FILTER_VALIDATE_INT);
    $allowedLevelIds = array_map('intval', array_column($levels, 'level_id'));
    if ($validLevel === false || !in_array($validLevel, $allowedLevelIds, true)) {
        $errors[] = 'Please choose a valid course level.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'UPDATE courses
             SET course_name = :course_name, description = :description,
                 image_url = :image_url, image_alt = :image_alt,
                 duration_weeks = :duration_weeks, level_id = :level_id
             WHERE course_id = :id'
        );

        $stmt->execute([
            'course_name' => $courseName,
            'description' => $description,
            'image_url' => $imageUrl,
            'image_alt' => $imageAlt,
            'duration_weeks' => $validDuration,
            'level_id' => $validLevel,
            'id' => $id
        ]);

        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Course | Remontada</title>
<style>
body{font-family:Arial,sans-serif;background:#f5f7fb;color:#263043;max-width:700px;margin:40px auto;padding:20px}
h1{color:#12213f} label{display:block;margin-top:14px;font-weight:bold}
input,textarea,select{width:100%;padding:10px;margin-top:5px;box-sizing:border-box}
button{margin-top:18px;padding:10px 20px;background:#f4701c;color:white;border:0;cursor:pointer}
.errors{color:#b42318}
a{color:#c8530a}
</style>
</head>
<body>
<h1>Edit Course</h1>

<?php if ($errors): ?>
<ul class="errors">
<?php foreach ($errors as $error): ?>
<li><?= htmlspecialchars($error) ?></li>
<?php endforeach; ?>
</ul>
<?php endif; ?>

<form method="post">
<label for="course_name">Course name</label>
<input type="text" id="course_name" name="course_name" maxlength="100" value="<?= htmlspecialchars($courseName) ?>" required>

<label for="description">Description</label>
<textarea id="description" name="description" required><?= htmlspecialchars($description) ?></textarea>

<label for="image_url">Image URL</label>
<input type="text" id="image_url" name="image_url" maxlength="500" value="<?= htmlspecialchars($imageUrl) ?>">

<label for="image_alt">Image description</label>
<input type="text" id="image_alt" name="image_alt" maxlength="255" value="<?= htmlspecialchars($imageAlt) ?>">

<label for="duration_weeks">Duration (weeks)</label>
<input type="number" id="duration_weeks" name="duration_weeks" min="1" step="1" value="<?= htmlspecialchars($durationWeeks) ?>" required>

<label for="level_id">Course level</label>
<select id="level_id" name="level_id" required>
<option value="">Choose a level</option>
<?php foreach ($levels as $level): ?>
<option value="<?= (int) $level['level_id'] ?>" <?= (string) $levelId === (string) $level['level_id'] ? 'selected' : '' ?>><?= htmlspecialchars($level['level_name']) ?></option>
<?php endforeach; ?>
</select>

<button type="submit">Save changes</button>
</form>

<p><a href="index.php">Back to courses</a></p>
</body>
</html>
