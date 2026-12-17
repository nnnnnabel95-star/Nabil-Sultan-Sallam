<?php
date_default_timezone_set("Asia/Aden");

$currentTime = date("Y-m-d H:i:s");
$entry = "زيارة بتاريخ ووقت: " . $currentTime . PHP_EOL;

file_put_contents("visitors_log.txt", $entry, FILE_APPEND);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>الوحدة 21 - تسجيل زيارة</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 30px;
    }
    .box {
      border: 1px solid #2c3e50;
      background-color: #f4f7fa;
      padding: 20px;
      width: 420px;
      border-radius: 6px;
      line-height: 1.8;
    }
    a {
      display: inline-block;
      margin-top: 15px;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <h2>تم تسجيل زيارتك بنجاح</h2>
  <div class="box">
    <p><strong>وقت الزيارة المسجل:</strong> <?php echo htmlspecialchars($currentTime); ?></p>
    <p>تمت إضافة السجل إلى ملف <code>visitors_log.txt</code>.</p>
  </div>

  <a href="show_log.php">عرض سجل الزوار (من الأحدث للأقدم)</a>
</body>
</html>