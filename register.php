<?php

require 'inc.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    $validRole = in_array($role, ['farmer', 'buyer'], true);

    if ($name === '' || $email === '' || strlen($password) < 6 || !$validRole) {
        $message = '<div class="msg err">Fill in all fields. Password needs at least 6 characters.</div>';
    } else {
        $statement = $db->prepare('SELECT id FROM users WHERE email = ?');
        $statement->bind_param('s', $email);
        $statement->execute();

        if ($statement->get_result()->num_rows > 0) {
            $message = '<div class="msg err">Email is already registered.</div>';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $wallet = $role === 'buyer' ? 10000 : 0;

            $statement = $db->prepare(
                'INSERT INTO users (name, email, password, role, wallet) VALUES (?, ?, ?, ?, ?)'
            );
            $statement->bind_param('ssssd', $name, $email, $hash, $role, $wallet);
            $statement->execute();

            header('Location: login.php?registered=1');
            exit;
        }
    }
}

head('Register');
?>
<h2>Create an account</h2><?= $message ?>
<form class="box" method="post">
  <label>Full name</label><input name="name" required>
  <label>Email</label><input type="email" name="email" required>
  <label>Password</label><input type="password" name="password" required>
  <label>I am a</label><select name="role"><option value="farmer">Farmer (seller)</option><option value="buyer">Buyer</option></select>
  <button>Register</button> <a href="login.php">Already have an account?</a>
</form>
<?php foot();
