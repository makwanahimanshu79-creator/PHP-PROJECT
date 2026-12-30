<?php
require 'config.php';
if (empty($_SESSION['admin'])) { header('Location: login.php'); exit; }
$error = '';
$edit = ['id' => '', 'title' => '', 'category' => 'General', 'body' => '', 'important' => 0];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_token();
    if (isset($_POST['delete'])) {
        $db->prepare('DELETE FROM notices WHERE id = ?')->execute([(int)$_POST['delete']]);
        header('Location: admin.php'); exit;
    }
    $edit = [
        'id' => (int)($_POST['id'] ?? 0),
        'title' => trim($_POST['title'] ?? ''),
        'category' => $_POST['category'] ?? '',
        'body' => trim($_POST['body'] ?? ''),
        'important' => isset($_POST['important']) ? 1 : 0,
    ];
    if ($edit['title'] === '' || $edit['body'] === '' || !in_array($edit['category'], CATEGORIES, true)) {
        $error = 'Fill in the title, category and details.';
    } else {
        $data = [$edit['title'], $edit['category'], $edit['body'], $edit['important']];
        if ($edit['id']) {
            $data[] = $edit['id'];
            $db->prepare('UPDATE notices SET title=?, category=?, body=?, important=? WHERE id=?')->execute($data);
        } else {
            $db->prepare('INSERT INTO notices (title, category, body, important) VALUES (?,?,?,?)')->execute($data);
        }
        header('Location: admin.php'); exit;
    }
} elseif (isset($_GET['edit'])) {
    $stmt = $db->prepare('SELECT * FROM notices WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch() ?: $edit;
}
$notices = $db->query('SELECT * FROM notices ORDER BY created_at DESC, id DESC')->fetchAll();
page_top('Manage notices');
?>
<h1><?= $edit['id'] ? 'Edit notice' : 'Add notice' ?></h1>
<p class="error"><?= e($error) ?></p>
<form class="box" method="post" action="admin.php">
  <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
  <input type="hidden" name="id" value="<?= e($edit['id']) ?>">
  <label>Title <input name="title" maxlength="150" value="<?= e($edit['title']) ?>" required></label>
  <label>Category <select name="category">
    <?php foreach (CATEGORIES as $c): ?><option <?= $c === $edit['category'] ? 'selected' : '' ?>><?= $c ?></option><?php endforeach; ?>
  </select></label>
  <label>Details <textarea name="body" rows="5" required><?= e($edit['body']) ?></textarea></label>
  <label><input type="checkbox" name="important" <?= $edit['important'] ? 'checked' : '' ?>> Mark as important</label>
  <button>Save notice</button>
</form>
<h2>All notices</h2>
<?php foreach ($notices as $n): ?>
<div class="row">
  <span><?= e($n['title']) ?></span>
  <a href="admin.php?edit=<?= $n['id'] ?>">Edit</a>
  <form method="post" onsubmit="return confirm('Delete this notice?')">
    <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
    <button name="delete" value="<?= $n['id'] ?>">Delete</button>
  </form>
</div>
<?php endforeach; page_end();
