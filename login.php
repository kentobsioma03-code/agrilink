<?php require 'inc.php';
$msg = isset($_GET['registered']) ? '<div class="msg ok">Account created. Please log in.</div>' : '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $st = $db->prepare('SELECT * FROM users WHERE email=?'); $st->bind_param('s', $_POST['email']); $st->execute();
  $u = $st->get_result()->fetch_assoc();
  if ($u && password_verify($_POST['password'], $u['password'])) {
    $_SESSION['u'] = ['id'=>$u['id'], 'name'=>$u['name'], 'role'=>$u['role']];
    header('Location: dashboard.php'); exit;
  }
  $msg = '<div class="msg err">Wrong email or password.</div>';
}
head('Login'); ?>
<h2>Log in</h2><?= $msg ?>
<form class="box" method="post">
  <label>Email</label><input type="email" name="email" required>
  <label>Password</label><input type="password" name="password" required>
  <button>Log in</button> <a href="register.php">Create an account</a>
</form>
<?php foot();
