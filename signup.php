<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>I-INSURE 8 - สมัครสมาชิก</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="auth-page">
<?php 
    // ตรวจสอบว่ามีการเปิด Session หรือยัง (สำคัญมากสำหรับการแสดง Error)
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $pageTitle = "เข้าสู่ระบบ"; 
    include 'header.php'; 
?>


<main class="container" style="max-width: 500px; margin-top: 50px; margin-bottom: 80px;">
    <h1 class="page-title" style="text-align: center; color: #1a2a6c;">สร้างบัญชีผู้ใช้</h1>
    
    <div class="card" style="padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); background: #fff;">
        
        <?php if(isset($_SESSION['error'])): ?>
            <div style="background: #fee2e2; color: #dc2626; padding: 10px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; text-align: center;">
                <?php 
                    echo $_SESSION['error']; 
                    unset($_SESSION['error']);
                ?>
            </div>
        <?php endif; ?>

        <form action="signup_db.php" method="POST">
            <div class="input-group" style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">ชื่อ-นามสกุล</label>
                <input type="text" name="fullname" placeholder="Full Name" required 
                       style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px;">
            </div>

            <div class="input-group" style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">อีเมล</label>
                <input type="email" name="email" placeholder="example@email.com" required 
                       style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px;">
            </div>

            <div class="input-group" style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">รหัสผ่าน</label>
                <input type="password" name="password" placeholder="อย่างน้อย 6 ตัวอักษร" required 
                       style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px;">
            </div>

            <div class="input-group" style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">ยืนยันรหัสผ่าน</label>
                <input type="password" name="confirm_password" placeholder="Confirm Password" required 
                       style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px;">
            </div>

            <button type="submit" name="signup" class="btn-primary" style="width: 100%; padding: 14px; border-radius: 8px; font-weight: 600; cursor: pointer;">
                สร้างบัญชี
            </button>
        </form>

        <p style="text-align: center; margin-top: 20px; font-size: 0.9rem; color: #64748b;">
            มีบัญชีอยู่แล้ว? <a href="login.php" style="color: #1a2a6c; font-weight: 600; text-decoration: none;">เข้าสู่ระบบ</a>
        </p>
    </div>
</main>

<?php include 'footer.php'; ?>
</body>
</html>