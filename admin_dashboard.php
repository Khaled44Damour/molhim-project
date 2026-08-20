<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "molhim_db";

$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}

$sql = "SELECT * FROM users";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة تحكم الأدمن - منصة مُلهم</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #0b0f19;
            color: #ffffff;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #111827;
            padding: 15px 25px;
            border-radius: 12px;
            border: 1px solid #1f2937;
            margin-bottom: 25px;
        }

        .header-bar h1 {
            font-size: 20px;
            color: #f3f4f6;
        }

        .btn-logout {
            background-color: #dc2626;
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            border: none;
            cursor: pointer;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            padding: 20px;
            border-radius: 12px;
            color: white;
        }

        .card-green {
            background: linear-gradient(135deg, #059669, #10b981);
        }

        .card-blue {
            background: linear-gradient(135deg, #2563eb, #3b82f6);
        }

        .stat-card h3 {
            font-size: 16px;
            margin-bottom: 8px;
            opacity: 0.9;
        }

        .stat-card .value {
            font-size: 24px;
            font-weight: bold;
        }

        .table-section {
            background: #111827;
            border-radius: 12px;
            border: 1px solid #1f2937;
            padding: 20px;
            overflow-x: auto;
        }

        .table-section h2 {
            font-size: 18px;
            margin-bottom: 15px;
            color: #e5e7eb;
        }

        /* تنسيق الجدول النظامي */
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: right;
        }

        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #1f2937;
            font-size: 14px;
        }

        th {
            background-color: #1f2937;
            color: #9ca3af;
            font-weight: 600;
        }

        tr:hover {
            background-color: rgba(255, 255, 255, 0.02);
        }

        .btn-delete {
            background-color: rgba(220, 38, 38, 0.15);
            color: #ef4444;
            border: 1px solid rgba(220, 38, 38, 0.3);
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-delete:hover {
            background-color: #dc2626;
            color: white;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header-bar">
            <h1>لوحة تحكم الأدمن (منصة مُلهم)</h1>
            <a href="logout.php" class="btn-logout">تسجيل الخروج</a>
        </div>

        <div class="stats-grid">
            <div class="stat-card card-green">
                <h3>حالة النظام</h3>
                <div class="value" style="font-size: 20px;">متصل بنجاح</div>
            </div>
            <div class="stat-card card-blue">
                <h3>إجمالي المستخدمين</h3>
                <div class="value">7</div>
            </div>
        </div>
        <div class="table-section">
            <h2>إدارة حسابات المستخدمين</h2>
            <table>
                <thead>
                    <tr>
                        <th>المعرف (ID)</th>
                        <th>اسم المستخدم</th>
                        <th>البريد الإلكتروني</th>
                        <th>تاريخ الانضمام</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result && mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                            echo "<td>" . $row['created_at'] . "</td>";
                            echo "<td>
                                    <form action='delete_user.php' method='POST' style='display:inline;'>
                                        <input type='hidden' name='id' value='" . $row['id'] . "'>
                                        <button type='submit' class='btn-delete'>حذف</button>
                                    </form>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align: center;'>لا يوجد مستخدمين</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>