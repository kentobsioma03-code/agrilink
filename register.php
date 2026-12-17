<?php require 'inc.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']); $email = trim($_POST['email']); $role = $_POST['role'];
  if ($name === '' || $email === '' || strlen($_POST['password']) < 6 || !in_array($role, ['farmer','buyer'])) {
    $msg = '<div class="msg err">Fill in all fields. Password needs at least 6 characters.</div>';
  } else {
    $st = $db->prepare('SELECT id FROM users WHERE email=?'); $st->bind_param('s', $email); $st->execute();
    if ($st->get_result()->num_rows) { $msg = '<div class="msg err">Email is already registered.</div>'; }
    else {
      $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
      $wallet = $role === 'buyer' ? 10000 : 0; // starting test balance for buyers
      $st = $db->prepare('INSERT INTO users(name,email,password,role,wallet) VALUES(?,?,?,?,?)');
      $st->bind_param('ssssd', $name, $email, $hash, $role, $wallet); $st->execute();
      header('Location: login.php?registered=1'); exit;
    }
  }
}
head('Register'); ?>
<h2>Create an account</h2><?= $msg ?>
<form class="box" method="post">
  <label>Full name</label><input name="name" required>
  <label>Email</label><input type="email" name="email" required>
  <label>Password</label><input type="password" name="password" required>
  <label>I am a</label><select name="role"><option value="farmer">Farmer (seller)</option><option value="buyer">Buyer</option></select>
  <button>Register</button> <a href="login.php">Already have an account?</a>
</form>
<?php foot();
