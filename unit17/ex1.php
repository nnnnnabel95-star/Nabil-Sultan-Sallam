<?php
// مصفوفة رئيسية تضم عدة طلاب، وكل طالب عبارة عن مصفوفة ترابطية
$students = [
    [
        "name" => "نبيل السلطان",
        "grade" => 95
    ],
    [
        "name" => "أحمد القباطي",
        "grade" => 88
    ],
    [
        "name" => "سالم الحميدي",
        "grade" => 91
    ],
    [
        "name" => "مريم الشرعبي",
        "grade" => 84
    ],
    [
        "name" => "هدى الصبري",
        "grade" => 97
    ]
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>الوحدة 17 - تمرين 1</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 30px;
    }
    table {
      border-collapse: collapse;
      width: 450px;
      margin-top: 15px;
    }
    th, td {
      border: 1px solid #333;
      padding: 10px;
      text-align: center;
    }
    th {
      background-color: #2c3e50;
      color: white;
    }
    tr:nth-child(even) {
      background-color: #f4f6f8;
    }
  </style>
</head>
<body>
  <h2>قائمة الطلاب (مصفوفة ترابطية في PHP)</h2>

  <table>
    <thead>
      <tr>
        <th>اسم الطالب</th>
        <th>الدرجة</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($students as $student): ?>
        <tr>
          <?php foreach ($student as $key => $value): ?>
            <td><?php echo htmlspecialchars($value); ?></td>
          <?php endforeach; ?>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>