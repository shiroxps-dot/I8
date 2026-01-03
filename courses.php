<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>คอร์สเรียนทั้งหมด - InSure</title>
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
    <h1 class="page-title">ชุดพัฒนาทักษะด้านการประกันวินาศภัย</h1>
    <div class="grid-container" id="course-grid">
        
        <div class="card">
    <a href="course-detail1.php" style="text-decoration: none; color: inherit; display: block;">
        <div class="course-image-container" style="position: relative; overflow: hidden; border-radius: 15px;">
            <img src="รูป1.png" alt="คอร์สพื้นฐานประกันภัย" class="course-img" style="transition: 0.5s;">
            <div class="course-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(26, 42, 108, 0.1); opacity: 0; transition: 0.3s; display: flex; align-items: center; justify-content: center;">
                <span style="background: white; padding: 10px 20px; border-radius: 50px; font-size: 0.9rem; font-weight: 500; color: #1a2a6c; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">ดูรายละเอียด</span>
            </div>
        </div>
        <h3 style="margin: 20px 0 15px; font-size: 1.15rem; line-height: 1.5; height: 3.4em; overflow: hidden; font-weight: 600;">
            ความเสี่ยง และความรู้พื้นฐานการประกันวินาศภัย
        </h3>
    </a>

    <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1f5f9; pt: 15px; padding-top: 15px;">
        <span class="course-price">฿0.00</span>
        <button onclick="addToCart('คอร์สพื้นฐานประกันภัย', 1900)" class="btn-add-cart">หยิบลงตะกร้า</button>
    </div>
</div>

        <div class="card">
    <a href="course-detail2.php" style="text-decoration: none; color: inherit; display: block;">
        <div class="course-image-container" style="position: relative; overflow: hidden; border-radius: 15px;">
            <img src="รูป2.png" alt="คอร์สพื้นฐานประกันภัย" class="course-img" style="transition: 0.5s;">
            <div class="course-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(26, 42, 108, 0.1); opacity: 0; transition: 0.3s; display: flex; align-items: center; justify-content: center;">
                <span style="background: white; padding: 10px 20px; border-radius: 50px; font-size: 0.9rem; font-weight: 500; color: #1a2a6c; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">ดูรายละเอียด</span>
            </div>
        </div>
        <h3 style="margin: 20px 0 15px; font-size: 1.15rem; line-height: 1.5; height: 3.4em; overflow: hidden; font-weight: 600;">
            กฎหมายที่เกี่ยวข้องกับการประกันวินาศภัย
และระเบียบข้อบังคับ
        </h3>
    </a>

    <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1f5f9; pt: 15px; padding-top: 15px;">
        <span class="course-price">฿0.00</span>
        <button onclick="addToCart('คอร์สพื้นฐานประกันภัย', 1900)" class="btn-add-cart">หยิบลงตะกร้า</button>
    </div>
</div>

        <div class="card">
    <a href="course-detail3.php" style="text-decoration: none; color: inherit; display: block;">
        <div class="course-image-container" style="position: relative; overflow: hidden; border-radius: 15px;">
            <img src="รูป3.png" alt="คอร์สพื้นฐานประกันภัย" class="course-img" style="transition: 0.5s;">
            <div class="course-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(26, 42, 108, 0.1); opacity: 0; transition: 0.3s; display: flex; align-items: center; justify-content: center;">
                <span style="background: white; padding: 10px 20px; border-radius: 50px; font-size: 0.9rem; font-weight: 500; color: #1a2a6c; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">ดูรายละเอียด</span>
            </div>
        </div>
        <h3 style="margin: 20px 0 15px; font-size: 1.15rem; line-height: 1.5; height: 3.4em; overflow: hidden; font-weight: 600;">
            การพิจารณารับประกันภัย
        </h3>
    </a>

    <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1f5f9; pt: 15px; padding-top: 15px;">
        <span class="course-price">฿0.00</span>
        <button onclick="addToCart('คอร์สพื้นฐานประกันภัย', 1900)" class="btn-add-cart">หยิบลงตะกร้า</button>
    </div>
</div>
        <div class="card">
    <a href="course-detail4.php" style="text-decoration: none; color: inherit; display: block;">
        <div class="course-image-container" style="position: relative; overflow: hidden; border-radius: 15px;">
            <img src="รูป4.png" alt="คอร์สพื้นฐานประกันภัย" class="course-img" style="transition: 0.5s;">
            <div class="course-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(26, 42, 108, 0.1); opacity: 0; transition: 0.3s; display: flex; align-items: center; justify-content: center;">
                <span style="background: white; padding: 10px 20px; border-radius: 50px; font-size: 0.9rem; font-weight: 500; color: #1a2a6c; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">ดูรายละเอียด</span>
            </div>
        </div>
        <h3 style="margin: 20px 0 15px; font-size: 1.15rem; line-height: 1.5; height: 3.4em; overflow: hidden; font-weight: 600;">
            สินไหมทดแทน
        </h3>
    </a>

    <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1f5f9; pt: 15px; padding-top: 15px;">
        <span class="course-price">฿0.00</span>
        <button onclick="addToCart('คอร์สพื้นฐานประกันภัย', 1900)" class="btn-add-cart">หยิบลงตะกร้า</button>
    </div>
</div>

        <div class="card">
    <a href="course-detail5.php" style="text-decoration: none; color: inherit; display: block;">
        <div class="course-image-container" style="position: relative; overflow: hidden; border-radius: 15px;">
            <img src="รูป5.png" alt="คอร์สพื้นฐานประกันภัย" class="course-img" style="transition: 0.5s;">
            <div class="course-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(26, 42, 108, 0.1); opacity: 0; transition: 0.3s; display: flex; align-items: center; justify-content: center;">
                <span style="background: white; padding: 10px 20px; border-radius: 50px; font-size: 0.9rem; font-weight: 500; color: #1a2a6c; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">ดูรายละเอียด</span>
            </div>
        </div>
        <h3 style="margin: 20px 0 15px; font-size: 1.15rem; line-height: 1.5; height: 3.4em; overflow: hidden; font-weight: 600;">
            ผลิตภัณฑ์ประกันวินาศภัย
        </h3>
    </a>

    <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1f5f9; pt: 15px; padding-top: 15px;">
        <span class="course-price">฿0.00</span>
        <button onclick="addToCart('คอร์สพื้นฐานประกันภัย', 1900)" class="btn-add-cart">หยิบลงตะกร้า</button>
    </div>
</div>

<div class="card">
    <a href="course-detail6.php" style="text-decoration: none; color: inherit; display: block;">
        <div class="course-image-container" style="position: relative; overflow: hidden; border-radius: 15px;">
            <img src="รูป6.png" alt="คอร์สพื้นฐานประกันภัย" class="course-img" style="transition: 0.5s;">
            <div class="course-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(26, 42, 108, 0.1); opacity: 0; transition: 0.3s; display: flex; align-items: center; justify-content: center;">
                <span style="background: white; padding: 10px 20px; border-radius: 50px; font-size: 0.9rem; font-weight: 500; color: #1a2a6c; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">ดูรายละเอียด</span>
            </div>
        </div>
        <h3 style="margin: 20px 0 15px; font-size: 1.15rem; line-height: 1.5; height: 3.4em; overflow: hidden; font-weight: 600;">
            การตลาดประกันวินาศภัย
        </h3>
    </a>

    <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1f5f9; pt: 15px; padding-top: 15px;">
        <span class="course-price">฿0.00</span>
        <button onclick="addToCart('คอร์สพื้นฐานประกันภัย', 1900)" class="btn-add-cart">หยิบลงตะกร้า</button>
    </div>
</div>

<div class="card">
    <a href="course-detail7.php" style="text-decoration: none; color: inherit; display: block;">
        <div class="course-image-container" style="position: relative; overflow: hidden; border-radius: 15px;">
            <img src="รูป7.png" alt="คอร์สพื้นฐานประกันภัย" class="course-img" style="transition: 0.5s;">
            <div class="course-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(26, 42, 108, 0.1); opacity: 0; transition: 0.3s; display: flex; align-items: center; justify-content: center;">
                <span style="background: white; padding: 10px 20px; border-radius: 50px; font-size: 0.9rem; font-weight: 500; color: #1a2a6c; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">ดูรายละเอียด</span>
            </div>
        </div>
        <h3 style="margin: 20px 0 15px; font-size: 1.15rem; line-height: 1.5; height: 3.4em; overflow: hidden; font-weight: 600;">
            จรรยาบรรณวิชาชีพนายหน้าประกันวินาศภัย
        </h3>
    </a>

    <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1f5f9; pt: 15px; padding-top: 15px;">
        <span class="course-price">฿0.00</span>
        <button onclick="addToCart('คอร์สพื้นฐานประกันภัย', 1900)" class="btn-add-cart">หยิบลงตะกร้า</button>
    </div>
</div>

<div class="card">
    <a href="course-detail8.php" style="text-decoration: none; color: inherit; display: block;">
        <div class="course-image-container" style="position: relative; overflow: hidden; border-radius: 15px;">
            <img src="รูป8.png" alt="คอร์สพื้นฐานประกันภัย" class="course-img" style="transition: 0.5s;">
            <div class="course-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(26, 42, 108, 0.1); opacity: 0; transition: 0.3s; display: flex; align-items: center; justify-content: center;">
                <span style="background: white; padding: 10px 20px; border-radius: 50px; font-size: 0.9rem; font-weight: 500; color: #1a2a6c; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">ดูรายละเอียด</span>
            </div>
        </div>
        <h3 style="margin: 20px 0 15px; font-size: 1.15rem; line-height: 1.5; height: 3.4em; overflow: hidden; font-weight: 600;">
            การจัดการนวัตกรรมกับการเปลี่ยนแปลงของธุรกิจประกันวินาศภัยในประเทศไทย
        </h3>
    </a>

    <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1f5f9; pt: 15px; padding-top: 15px;">
        <span class="course-price">฿0.00</span>
        <button onclick="addToCart('คอร์สพื้นฐานประกันภัย', 1900)" class="btn-add-cart">หยิบลงตะกร้า</button>
    </div>
</div> 
</main>



<script>
function addToCart(name, price) {
    let cart = JSON.parse(localStorage.getItem('insureCart')) || [];
    cart.push({ name: name, price: price });
    localStorage.setItem('insureCart', JSON.stringify(cart));
    
    // เมื่อกดแล้วให้เด้งไปหน้ารถเข็นทันที หรือโชว์ Alert
    if(confirm('เพิ่มลงรถเข็นแล้ว! ต้องการไปที่รถเข็นเลยหรือไม่?')) {
        window.location.href = 'cart.php';
    }
}
</script>

<?php include 'footer.php'; ?>
</body>
</html>