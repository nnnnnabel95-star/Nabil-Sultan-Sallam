<?php
$logFile = "visitors_log.txt";
$visits = [];

if (file_exists($logFile)) {
    $lines = file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $visits = array_reverse($lines);
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>الوحدة 21 - عرض سجل الزوار</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 30px;
    }
    ul {
      width: 420px;
      padding-right: 20px;
      line-height: 1.9;
    }
    li {
      background: #f9f9f9;
      border: 1px solid #ddd;
      margin-bottom: 8px;
      padding: 8px 12px;
      border-radius: 4px;
    }
    a {
      display: inline-block;
      margin-top: 15px;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <h2>سجل الزوار (من الأحدث إلى الأقدم)</h2>

  <?php if (!empty($visits)): ?>
    <ul>
      <?php foreach ($visits as $visit): ?>
        <li><?php echo htmlspecialchars($visit); ?></li>
      <?php endforeach; ?>
    </ul>
  <?php else: ?>
    <p>لا توجد زيارات مسجلة حتى الآن.</p>
  <?php endif; ?>

  <a href="visit.php">تسجيل زيارة جديدة</a>
</body>
</html>