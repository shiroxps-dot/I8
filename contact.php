<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - InSure</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<?php 
    // ตรวจสอบว่ามีการเปิด Session หรือยัง (สำคัญมากสำหรับการแสดง Error)
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $pageTitle = "เข้าสู่ระบบ"; 
    include 'header.php'; 
?>

<main class="container">
    <h1 class="page-title">Contact Us</h1>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 50px;">
        <div class="contact-info">
            <h2 style="margin-bottom: 20px;">Get in touch</h2>
            <p style="margin-bottom: 10px; color: #888;"><i class="fas fa-phone"></i> 094-985-8855</p>
            <p style="margin-bottom: 10px; color: #888;"><i class="fas fa-envelope"></i> Shiroxps@gmail.com</p>
            <p style="margin-bottom: 10px; color: #888;"><i class="fas fa-map-marker-alt"></i> Nakhon Si Thammarat, Thailand</p>
        </div>
        <div class="card">
            <form>
                <div class="input-group"><label>ชื่อ</label><input type="text"></div>
                <div class="input-group"><label>อีเมล</label><input type="email"></div>
                <div class="input-group"><label>ข้อความ</label><textarea rows="5"></textarea></div>
                <button type="submit" class="btn-primary" style="width: 100%;">ส่งข้อความ</button>
            </form>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>

</body>
</html>