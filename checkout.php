<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ชำระเงิน | I-INSURE 8</title>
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


<main class="container" style="max-width: 1000px; margin: 40px auto; padding: 0 20px;">
    
    <div style="margin-bottom: 20px;">
        <a href="cart.php" style="text-decoration: none; color: #64748b; display: flex; align-items: center; gap: 8px; font-size: 0.95rem; transition: 0.3s;" onmouseover="this.style.color='#1a2a6c'" onmouseout="this.style.color='#64748b'">
            <i class="fas fa-arrow-left"></i> ย้อนกลับไปรถเข็น
        </a>
    </div>

    <h1 class="page-title" style="margin-bottom: 30px;">ชำระเงินด้วย PromptPay</h1>
    
    <div class="cart-wrapper" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
        
        <div class="card" style="text-align: center; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            <h3 style="margin-bottom: 20px; color: #1a2a6c;">สแกนเพื่อชำระเงิน</h3>
            <div id="qr-container" style="background: #fff; padding: 15px; display: inline-block; border: 1px solid #eee; border-radius: 10px; margin-bottom: 20px;">
                <img id="promptpay-qr" src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=PROMPTPAY_ID" alt="PromptPay QR Code" style="width: 250px; height: 250px;">
            </div>
            <div style="text-align: left; background: #f8fafc; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0;">
                <p style="font-size: 0.85rem; color: #64748b; margin: 0;">ชื่อบัญชี: บจก. อินชัวร์ อะคาเดมี่</p>
                <p style="font-size: 1.2rem; font-weight: 600; color: #1a2a6c; margin: 5px 0 0 0;">ยอดเงินที่ต้องโอน: <span id="checkout-total">฿0</span></p>
            </div>
            <p style="font-size: 0.75rem; color: #94a3b8; margin-top: 15px;">* โปรดโอนยอดเงินให้ตรงตามที่ระบุเพื่อความรวดเร็วในการตรวจสอบ</p>
        </div>

        <div class="card" style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            <h3 style="color: #1a2a6c; margin-bottom: 15px;"><i class="fas fa-check-circle" style="color: #10b981;"></i> ยืนยันการชำระเงิน</h3>
            <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 25px;">เมื่อโอนเงินเสร็จแล้ว ให้อัปโหลดสลิปที่นี่</p>
            
            <form id="slip-form" enctype="multipart/form-data">
    <div class="input-group">
        <label>อัปโหลดสลิปธนาคาร</label>
        <input type="file" id="slip-file" name="slip_image" accept="image/*" required>
    </div>
    <button type="submit" id="verify-btn" class="btn-primary">ส่งหลักฐานการโอนเงิน</button>
</form>

<script>
document.getElementById('slip-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const btn = document.getElementById('verify-btn');
    const formData = new FormData();
    const fileInput = document.getElementById('slip-file');
    
    if (fileInput.files.length === 0) {
        alert('กรุณาเลือกไฟล์สลิปก่อนครับ');
        return;
    }

    formData.append('slip_image', fileInput.files[0]);
    btn.innerText = 'กำลังส่งข้อมูล...';
    btn.disabled = true;

    // ใช้ Fetch API ส่งข้อมูลไปที่ PHP
    fetch('upload_handler.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert('อัปโหลดสำเร็จ! เจ้าหน้าที่จะตรวจสอบข้อมูลสักครู่');
            localStorage.removeItem('insureCart');
            window.location.href = 'payment-success.php';
        } else {
            alert('เกิดข้อผิดพลาด: ' + data.message);
            btn.innerText = 'ลองใหม่อีกครั้ง';
            btn.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('การเชื่อมต่อมีปัญหา');
        btn.disabled = false;
    });
});
</script>

</main>

    <?php 
        // เรียกใช้ footer.php ที่เราสร้างไว้ร่วมกัน
        include 'footer.php'; 
    ?>

    <script>
        // ฟังก์ชันดึงข้อมูลและปรับยอดเงินเป็น 0
        function loadCheckoutData() {
            const totalDisplay = document.getElementById('checkout-total');
            // แม้จะมีของในรถเข็น แต่เราจะแสดงผลเป็น 0 ตามที่คุณต้องการ
            let cart = JSON.parse(localStorage.getItem('insureCart')) || [];
            
            if (cart.length === 0) {
                window.location.href = 'courses.php';
                return;
            }

            // แสดงยอดเงินเป็น 0 (สำหรับคอร์สฟรีหรือโปรโมชั่น)
            totalDisplay.innerText = '฿0';
            
            // ปรับ QR Code ให้รองรับยอดเงิน 0 หรือข้อความพิเศษ (ถ้ามี API)
            // ตัวอย่าง: การใช้ภาพ QR กลางที่แสดงยอด 0
            const qrImg = document.getElementById('promptpay-qr');
            qrImg.src = "https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=PROMPTPAY_ID_0_BAHT";
        }

        // จัดการการส่งสลิปผ่าน upload_handler.php
        document.getElementById('slip-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const btn = document.getElementById('verify-btn');
            const formData = new FormData();
            const fileInput = document.getElementById('slip-file');
            
            if (fileInput.files.length === 0) {
                alert('กรุณาอัปโหลดรูปภาพสลิปเพื่อยืนยันครับ');
                return;
            }

            formData.append('slip_image', fileInput.files[0]);
            btn.innerText = 'กำลังส่งหลักฐาน...';
            btn.disabled = true;

            fetch('upload_handler.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // ล้างรถเข็นเมื่อสมัครสำเร็จ
                    localStorage.removeItem('insureCart');
                    // ไปที่หน้าลิงก์ความสำเร็จที่เราสร้างไว้
                    window.location.href = 'payment-success.php';
                } else {
                    alert('เกิดข้อผิดพลาด: ' + data.message);
                    btn.innerText = 'ลองใหม่อีกครั้ง';
                    btn.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('ไม่สามารถเชื่อมต่อเซิร์ฟเวอร์ได้');
                btn.disabled = false;
            });
        });

        window.onload = loadCheckoutData;
    </script>
</body>
</html>
</body>
</html>