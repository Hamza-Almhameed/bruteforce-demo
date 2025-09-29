<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>مرحبا</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body{
      font-family: 'Cairo', Arial, sans-serif;
      background: #f5f7fb;
      margin: 0;
    }
    
    .container{
      max-width: 520px;
      margin: 10vh auto;
      background: #fff;
      padding: 24px;
      border-radius: 12px;
      box-shadow: 0 6px 24px rgba(0,0,0,0.08);
      text-align: center;
    }

    h1{
      font-size: 1.5rem;
      margin: 0 0 12px;
    }
    
    p{
      color: #374151;
    }
    
    .btn{
      display: inline-block;
      margin-top: 16px;
      padding: 10px 16px;
      border-radius: 8px;
      background: #ef4444;
      color: #fff;
      text-decoration: none;
      font-weight: 600;
    }

    .btn:hover {
      background: #dc2626;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>مرحبا, <?php echo $user; ?>!</h1>
    <p>تم تسجيل الدخول بنجاح.</p>
    <a class="btn" href="logout.php">تسجيل الخروج</a>
  </div>
</body>
</html>
