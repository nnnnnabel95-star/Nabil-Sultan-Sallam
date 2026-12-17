<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = htmlspecialchars(trim($_POST["name"] ?? ""), ENT_QUOTES, "UTF-8");
    $email = htmlspecialchars(trim($_POST["email"] ?? ""), ENT_QUOTES, "UTF-8");
    $message = htmlspecialchars(trim($_POST["message"] ?? ""), ENT_QUOTES, "UTF-8");
} else {
    header("Location: ex1.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>بيانات التواصل المستلمة</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 30px;
    }
    .card {
      border: 1px solid #ccc;
      background-color: #f9f9f9;
      padding: 20px;
      width: 420px;
      border-radius: 6px;
      line-height: 1.8;
    }
    a {
      display: inline-block;
      margin-top: 15px;
    }
  </style>
</head>
<body>
  <h2>تم استلام رسالتك بنجاح</h2>

  <div class="card">
    <p><strong>الاسم:</strong> <?php echo $name; ?></p>
    <p><strong>البريد الإلكتروني:</strong> <?php echo $email; ?></p>
    <p><strong>الرسالة:</strong> <?php echo nl2br($message); ?></p>
  </div>

  <a href="ex1.html">العودة إلى نموذج التواصل</a>
</body>
</html>