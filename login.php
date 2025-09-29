<?php
session_start();

// If already logged in, go straight to welcome page
if (isset($_SESSION['user'])) {
    header('Location: welcome.php');
    exit;
}

// Grab and clear any flash error message
$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Simple Login</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body{
        font-family: 'Cairo', Arial, sans-serif;
        background: #f5f7fb;
        margin: 0;
        direction: rtl;
    }
    .container{
        max-width: 380px;
        margin: 8vh auto;
        background: #fff;
        padding: 24px;
        border-radius: 12px;
        box-shadow: 0 6px 24px rgba(0,0,0,0.08);
    }
    h1{
        font-size: 1.25rem;
        margin: 0 0 16px;
    }
    label{
        display: block;
        font-size: 0.9rem;
        margin-bottom: 6px;
    }
    input[type="text"], input[type="password"]{
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #d9dbe7;
        border-radius: 8px;
        font-size: 0.95rem;
        box-sizing: border-box;
    }
    .field{
        margin-bottom: 14px;
    }
    .btn {
        width: 100%;
        padding: 12px;
        border: 0;
        border-radius: 8px;
        background: #4f46e5;
        color: #fff;
        font-weight: 600;
        cursor: pointer;
    }
    .btn:hover {
        background: #4338ca;
    }
    .hint {
        font-size: 0.8rem;
        color: #6b7280;
        margin-top: 8px;
    }
    .error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 12px;
    }
    .footer{
        text-align: center;
        color: #9ca3af;
        font-size: 0.8rem;
        margin-top: 16px;
    }
    code{
        background: #f3f4f6;
        padding: 2px 6px;
        border-radius: 6px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>تسجيل الدخول</h1>

    <?php if (!empty($error)): ?>
      <div class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form method="post" action="authenticate.php" autocomplete="off">
      <div class="field">
        <label for="username">اسم المستخدم</label>
        <input type="text" id="username" name="username" required autofocus>
      </div>
      <div class="field">
        <label for="password">كلمة المرور</label>
        <input type="password" id="password" name="password" required>
      </div>
      <button class="btn" type="submit">تسجيل الدخول</button>
    </form>
    <!-- <p class="hint">
      القيم الافتراضية: <code>hamza</code> / <code>123321</code>
    </p> -->
  </div>
</body>
</html>
