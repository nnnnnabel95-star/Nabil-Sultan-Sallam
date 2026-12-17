<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["name"] ?? "";
    $email = $_POST["email"] ?? "";
    $grade = $_POST["grade"] ?? "";

    $pdo = new PDO("mysql:host=localhost;dbname=school_db;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare("INSERT INTO students (name, email, grade) VALUES (:name, :email, :grade)");
    $stmt->execute([
        ":name" => $name,
        ":email" => $email,
        ":grade" => $grade
    ]);
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>تم الحفظ</title>
</head>
<body>
  <p>تم حفظ بيانات الطالب بنجاح.</p>
  <a href="index.html">العودة إلى النموذج</a>
</body>
</html>