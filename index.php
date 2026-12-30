<?php
require 'config.php';
$q = trim($_GET['q'] ?? '');
$cat = $_GET['category'] ?? '';
$sql = 'SELECT * FROM notices WHERE 1';
$args = [];
if ($q !== '') { $sql .= ' AND (title LIKE ? OR body LIKE ?)'; array_push($args, "%$q%", "%$q%"); }
if (in_array($cat, CATEGORIES, true)) { $sql .= ' AND category = ?'; $args[] = $cat; }
$stmt = $db->prepare($sql . ' ORDER BY important DESC, created_at DESC, id DESC');
$stmt->execute($args);
$notices = $stmt->fetchAll();
page_top('Notices');
?>
<h1>Latest notices</h1>
<form class="filter" method="get">
  <input name="q" value="<?= e($q) ?>" placeholder="Search notices" aria-label="Search notices">
  <select name="category" aria-label="Category">
    <option value="">All categories</option>
    <?php foreach (CATEGORIES as $c): ?><option <?= $c === $cat ? 'selected' : '' ?>><?= $c ?></option><?php endforeach; ?>
  </select>
  <button>Search</button>
</form>
<?php if (!$notices): ?><p>No notices found. Try another word or category.</p><?php endif; ?>
<div class="board">
<?php foreach ($notices as $n): ?>
  <article class="<?= $n['important'] ? 'important' : '' ?>">
    <h2><?= e($n['title']) ?></h2>
    <p class="meta"><?= e($n['category']) ?>, <?= date('d M Y', strtotime($n['created_at'])) ?><?= $n['important'] ? ' <strong>Important</strong>' : '' ?></p>
    <p><?= nl2br(e($n['body'])) ?></p>
  </article>
<?php endforeach; ?>
</div>
<?php page_end();
