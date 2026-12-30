<?php
require 'config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_token();
    $stmt = $db->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $user = $stmt->fetch();
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin'] = $user['id'];
        header('Location: admin.php'); exit;
    }
    $error = 'Wrong username or password.';
}
page_top('Admin login');
?>
<h1>Admin login</h1>
<p class="error"><?= e($error) ?></p>
<form class="box" method="post">
  <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
  <label>Username <input name="username" required></label>
  <label>Password <input type="password" name="password" required></label>
  <button>Log in</button>
</form>
<?php page_end();
