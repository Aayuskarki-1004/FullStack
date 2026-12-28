<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT course_id, course_name FROM courses WHERE course_id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM courses WHERE course_id = :id');
        $del->execute(['id' => $id]);
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Delete Course | Remontada</title>
<style>
body{font-family:Arial,sans-serif;background:#f5f7fb;color:#263043;max-width:700px;margin:40px auto;padding:20px}
h1{color:#12213f}button{padding:10px 20px;background:#b42318;color:white;border:0;cursor:pointer}
a{color:#c8530a}
</style>
</head>
<body>
<h1>Delete Course</h1>
<?php if ($error): ?>
<p><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
<p>Are you sure you want to delete <strong><?= htmlspecialchars($record['course_name']) ?></strong>?</p>
<form method="post">
<button type="submit">Yes, delete</button>
<a href="index.php">Cancel</a>
</form>
</body>
</html>
