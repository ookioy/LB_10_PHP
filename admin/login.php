<?php
require_once '../logic/db.php';
require_once '../logic/auth.php';

if (isAdminLoggedIn()) {
    header('Location: /LB_10/admin/index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';
    if (loginAdmin($mysqli, $user, $pass)) {
        header('Location: /LB_10/admin/index.php');
        exit;
    }
    $error = 'Невірний логін або пароль.';
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Вхід в адмін-панель | Дмитро Донцов</title>
  <link rel="stylesheet" href="/LB_10/style.css">
  <style>
    body { display:flex; align-items:center; justify-content:center; min-height:100vh; }
    .login-box {
      width: 100%;
      max-width: 400px;
      background: var(--bg2);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 40px;
    }
    .login-box h1 {
      font-family: var(--font-head);
      font-size: 1.6rem;
      color: var(--gold-light);
      margin-bottom: 6px;
    }
    .login-box p.sub { font-size:.85rem; color:var(--text-dim); margin-bottom:28px; }
    .login-back { display:block; margin-top:20px; text-align:center; font-size:.85rem; color:var(--text-dim); }
  </style>
</head>
<body>
  <div class="login-box">
    <h1>Адмін-панель</h1>
    <p class="sub">Дмитро Донцов — сайт</p>

    <?php if ($error): ?>
      <div class="msg msg-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="form-group">
        <label>Логін</label>
        <input type="text" name="username" required autofocus value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
      </div>
      <div class="form-group">
        <label>Пароль</label>
        <input type="password" name="password" required>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;">Увійти</button>
    </form>

    <a class="login-back" href="/LB_10/index.php">← На головну</a>
  </div>
</body>
</html>
