<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : "I-INSURE 8"; ?></title>
    
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@200;300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        .main-header {
            position: sticky;
            top: 0;
            z-index: 1000;
            width: 100%;
            padding: 15px 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            font-family: 'Kanit', sans-serif;
        }
        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .nav-menu {
            display: flex;
            gap: 25px;
            align-items: center;
        }
        .nav-menu a {
            text-decoration: none;
            color: #475569;
            font-weight: 400;
            transition: 0.3s;
            font-size: 1rem;
        }
        .nav-menu a:hover {
            color: #1a2a6c;
        }
        /* ปรับสไตล์ปุ่มรีวิวให้เด่นขึ้น */
        .btn-review {
            color: #1a2a6c !important;
            font-weight: 500 !important;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .btn-review i {
            color: #ffb800; /* สีทองสำหรับดาวรีวิว */
        }
        .btn-login {
            background: #1a2a6c;
            color: white !important;
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 0.9rem;
            margin-left: 10px;
        }
    </style>
</head>
<body>

<header class="main-header">
    <div class="nav-container">
        <div class="logo-area">
            <a href="index.php" style="text-decoration: none; display: flex; align-items: center; gap: 12px;">
                <div style="width: 45px; height: 45px; background: linear-gradient(135deg, #1a2a6c, #b21f1f); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">I8</div>
                <span style="font-weight: 600; font-size: 1.3rem; color: #1a2a6c;">I-INSURE 8</span>
            </a>
        </div>

        <nav class="nav-menu">
            <a href="index.php">หน้าแรก</a>
            <a href="about.php">เกี่ยวกับเรา</a>
            <a href="courses.php">คอร์สเรียน</a>
            <a href="reviews.php" >รีวิว</a>
            <a href="contact.php">ติดต่อเรา</a>

            <div style="display: flex; gap: 15px; align-items: center; margin-left: 10px; border-left: 1px solid #e2e8f0; padding-left: 20px;">
    <a href="cart.php" title="รถเข็น"><i class="fa-solid fa-cart-shopping"></i></a>
    
    <?php if(isset($_SESSION['user_id'])): ?>
        <span style="color: #1a2a6c; font-weight: 500;">สวัสดี, <?php echo $_SESSION['user_name']; ?></span>
        <a href="logout.php" style="color: #e11d48; font-size: 0.85rem; text-decoration: none;">ออกจากระบบ</a>
    <?php else: ?>
        <a href="login.php" class="btn-login">เข้าสู่ระบบ</a>
    <?php endif; ?>
</div>
        </nav>
    </div>
</header>