s<?php

require 'inc.php';

$message = isset($_GET['registered'])
    ? '<div class="msg ok">Account created. Please log in.</div>'
    : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $statement = $db->prepare('SELECT * FROM users WHERE email = ?');
    $statement->bind_param('s', $_POST['email']);
    $statement->execute();

    $user = $statement->get_result()->fetch_assoc();

    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['u'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'role' => $user['role'],
        ];

        header('Location: dashboard.php');
        exit;
    }

    $message = '<div class="msg err">Wrong email or password.</div>';
}

head('Login');
?>
<h2>Log in</h2><?= $message ?>
<form class="box" method="post">
  <label>Email</label><input type="email" name="email" required>
  <label>Password</label><input type="password" name="password" required>
  <button>Log in</button> <a href="register.php">Create an account</a>
</form>
<?php foot();
