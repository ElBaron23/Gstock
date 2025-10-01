<?php
session_start();


include 'inc/conn.php';

// جلب بيانات المستخدم
$stmt = $conn->prepare("SELECT * FROM login WHERE id = :id");
$stmt->bindParam(":id", $_SESSION['user']);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// إحصائيات سريعة
$total_products = $conn->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_quantity = $conn->query("SELECT SUM(quantity) FROM products")->fetchColumn();
$total_value = $conn->query("SELECT SUM(quantity * price) FROM products")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
     <link rel="shortcut icon" href="./img/in-stock.png" type="image/x-icon">
    <title>الرئيسية - إدارة المخزن</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { transition: 0.3s; cursor: pointer; }
        .card:hover { transform: scale(1.05); }
    </style>
</head>
<body dir="rtl">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="home.php">إدارة المخزن</a>
    <div class="d-flex">
        <a class="btn btn-outline-light ms-2" href="settings.php">⚙️ الإعدادات</a>
        <a class="btn btn-outline-danger" href="logout.php">تسجيل الخروج</a>
    </div>
  </div>
</nav>


<div class="container mt-5">
    <h2 class="mb-4 text-center">لوحة التحكم</h2>

    <!-- إحصائيات سريعة -->
    <div class="row text-center mb-5">
        <div class="col-md-4">
            <div class="card bg-primary text-white mb-3">
                <div class="card-body">
                    <h4><?= $total_products ?></h4>
                    <p>عدد المنتجات</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white mb-3">
                <div class="card-body">
                    <h4><?= $total_quantity ?></h4>
                    <p>إجمالي الكمية</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-dark mb-3">
                <div class="card-body">
                    <h4><?= number_format($total_value, 2) ?>درهم</h4>
                    <p>القيمة الكلية</p>
                </div>
            </div>
        </div>
    </div>
<hr>
    <!-- روابط الأقسام -->
    <div class="row text-center">
        <div class="col-md-4 p-3">
            <a href="addnew.php" class="text-decoration-none">
                <div class="card shadow-sm">
                    <div class="card-body" style="height: 100px;">
                        <h5>➕ إضافة منتج جديد</h5>
                        <p>أدخل بيانات وصورة المنتج الجديد</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 p-3">
            <a href="showall.php" class="text-decoration-none">
                <div class="card shadow-sm">
                    <div class="card-body" style="height: 100px;">
                        <h5>📋 عرض المنتجات</h5>
                        <p>شاهد كل المنتجات المخزنة</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 p-3">
            <a href="statistics.php" class="text-decoration-none">
                <div class="card shadow-sm">
                    <div class="card-body" style="height: 100px;">
                        <h5>📊 الإحصائيات</h5>
                        <p>إحصائيات ورسوم بيانية عن المخزن</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
