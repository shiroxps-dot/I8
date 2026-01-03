<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InSure | เริ่มต้นเลยวันนี้</title>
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


    <main>
    <section class="hero-section">
        <div class="hero-container" style="display: flex; align-items: center; gap: 50px; text-align: left;">
            <div class="hero-content" style="flex: 1;">
                <h1 style="line-height: 1.2;">ยกระดับความเป็นมืออาชีพ <br><span style="color: #007bff;">นายหน้าประกันวินาศภัย</span></h1>
                <p>I-INSURE 8 ให้บริการคอร์สเรียนสำหรับนายหน้าประกันวินาศภัย เจาะลึก เนื้อหากระชับ เข้าใจง่าย และนำไปใช้ได้จริงทันที</p>
                <div style="display: flex; gap: 15px;">
                    <a href="courses.php" class="btn-review-highlight" style="padding: 15px 40px; font-size: 1.1rem;">ดูคอร์สเรียนทั้งหมด</a>
                    <a href="about.php" class="btn-login-round" style="display: flex; align-items: center; padding: 10px 30px;">ทำความรู้จักเรา</a>
                </div>
            </div>
            <div class="hero-image" style="flex: 1; border-radius: 30px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.1);">
                <img src="index.avif" alt="InSure Presentation" style="width: 100%; display: block; object-fit: cover;">
            </div>
        </div>
    </section>

    <section class="container" style="padding: 80px 5%;">
        <div style="text-align: center; margin-bottom: 50px;">
            <h2 style="font-size: 2.2rem; color: #1a2a6c;">ทำไมต้องใช้ ชุดพัฒนาทักษะด้านการประกันวินาศภัย</h2>
            <div style="width: 60px; height: 4px; background: #007bff; margin: 20px auto;"></div>
        </div>
        
        <div class="grid-container">
            <div class="card" style="text-align: center;">
                <i class="fas fa-bolt" style="font-size: 2.5rem; color: #007bff; margin-bottom: 20px;"></i>
                <h3>เรียนลัด เข้าใจไว</h3>
                <p>หลักสูตรออกแบบมาเพื่อคนทำงาน ตัดเนื้อหาน้ำ เน้นเนื้อหาที่ใช้ปิดการขายได้จริง</p>
            </div>
            <div class="card" style="text-align: center;">
                <i class="fas fa-clock" style="font-size: 2.5rem; color: #007bff; margin-bottom: 20px;"></i>
                <h3>เรียนได้ทุกที่ 24 ชม.</h3>
                <p>ไม่ว่าจะอยู่ที่ไหน หรือเวลาใด คุณสามารถเข้าถึงคอร์สเรียนได้ตลอดเวลาผ่านมือถือ</p>
            </div>
            <div class="card" style="text-align: center;">
                <i class="fas fa-certificate" style="font-size: 2.5rem; color: #007bff; margin-bottom: 20px;"></i>
                <h3>สอนโดยผู้เชี่ยวชาญ</h3>
                <p>ถ่ายทอดประสบการณ์ตรงจาก  </p>
                <p>ผู้เชี่ยวชาญในวงการประกันวินาศภัย  </p>
            </div>
        </div>
    </section>

    <section class="about-home" style="background: #ffffff; padding: 100px 4%;">
        <div class="about-home-container" style="max-width: 1200px; margin: 0 auto;">
            <div class="about-header-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center;">
                <div class="about-main-image">
                    <img src="index1.avif" alt="About InSure" style="width: 100%; border-radius: 20px; box-shadow: 0 15px 30px rgba(0,0,0,0.05);">
                </div>
                <div class="about-title-box">
                    <h2 style="font-size: 2.5rem; margin-bottom: 25px;">เปลี่ยนคุณเป็น <br><span style="color: #007bff;">นายหน้าประกันวินาศภัยมืออาชีพ</span></h2>
                    <p style="color: #64748b; font-size: 1.1rem; margin-bottom: 20px;">เราไม่ได้สอนแค่ทฤษฎี แต่เราสอนวิธีการสร้างความเชื่อมั่นให้กับลูกค้า และการเลือกผลิตภัณฑ์ที่ตอบโจทย์ที่สุด</p>
                    <p style="color: #64748b; font-size: 1.1rem; margin-bottom: 30px;">ด้วยชุดพัฒนาทักษะด้านการประกันวินาศภัยของนายหน้าประกันวินาศภัย</p>
                    <a href="about.php" class="btn-history-outline" style="border-color: #007bff; color: #007bff;">อ่านประวัติความเป็นมา</a>
                </div>
            </div>
        </div>
    </section>

    <section style="background: linear-gradient(135deg, #0056b3, #00a2ff); padding: 80px 4%; text-align: center; color: #fff;">
        <h2 style="font-size: 2.5rem; margin-bottom: 20px;">พร้อมพัฒนาทักษะด้านการประกันวินาศภัยของคุณหรือยัง?</h2>
        <p style="font-size: 1.2rem; opacity: 0.9; margin-bottom: 40px; max-width: 600px; margin-left: auto; margin-right: auto;">
            สมัครสมาชิกวันนี้ เพื่อรับสิทธิ์เข้าถึงคอร์สเรียนพื้นฐานฟรี และอัปเดตความรู้ใหม่ๆ ก่อนใคร
        </p>
        <div class="review-action-container" style="margin: 0;">
            <a href="register.php" class="btn-review-highlight" style="background: #ffffff; color: #007bff; box-shadow: 0 10px 20px rgba(0,0,0,0.1);">สมัครสมาชิกใหม่</a>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>
</body>
</html>