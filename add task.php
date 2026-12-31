<?php
declare(strict_types=1);
require __DIR__.'/conn.php';
session_start(['cookie_httponly'=>true, 'cookie_samesite'=>'Lax']);
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$db = database();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_string($_POST['csrf'] ?? null) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        http_response_code(403); exit('Refresh the page and try again.');
    }
    if (isset($_POST['delete'])) {
        $id = filter_var($_POST['delete'], FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
        if (!$id) { http_response_code(400); exit('Invalid task.'); }
        $db->prepare('DELETE FROM tasks WHERE TASK_ITEM=?')->execute([$id]);
    } else {
        $task = is_string($_POST['task_text'] ?? null) ? trim($_POST['task_text']) : '';
        if ($task === '' || strlen($task)>2000) { http_response_code(400); exit('Enter a shorter nonempty task.'); }
        $db->prepare('INSERT INTO tasks (TASK) VALUES (?)')->execute([$task]);
    }
    header('Location: add%20task.php', true, 303);
    exit;
}
$rows = $db->query('SELECT TASK_ITEM, TASK FROM tasks ORDER BY TASK_ITEM DESC');
?>
<!doctype html><html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Task list</title><link rel="stylesheet" href="style.css"></head>
<body><main><h1>Task list</h1>
<form method="post"><input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
<label>New task <input type="text" name="task_text" maxlength="500" required></label>
<button type="submit">Add task</button></form>
<table><thead><tr><th>Task</th><th>Action</th></tr></thead><tbody>
<?php foreach ($rows as $row): ?>
<tr><td><?= htmlspecialchars($row['TASK'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
<td><form method="post"><input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
<button type="submit" name="delete" value="<?= (int)$row['TASK_ITEM'] ?>">Delete</button></form></td></tr>
<?php endforeach ?>
</tbody></table></main></body></html>
