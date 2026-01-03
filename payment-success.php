<?php 
    $pageTitle = "ชำระเงินสำเร็จ"; 
    include 'header.php'; 
?>

<main class="container" style="max-width: 800px; margin: 80px auto; padding: 0 20px; text-align: center;">
    <div class="card" style="background: white; padding: 60px 40px; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.05);">
        
        <div style="width: 100px; height: 100px; background: #ecfdf5; color: #10b981; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 30px; font-size: 3rem;">
            <i class="fas fa-check-circle"></i>
        </div>

        <h1 style="color: #1a2a6c; margin-bottom: 10px; font-weight: 600;">ส่งหลักฐานเรียบร้อยแล้ว!</h1>
        <p id="status-text" style="color: #64748b; font-size: 1.1rem; margin-bottom: 40px;">
            ระบบกำลังตรวจสอบไฟล์สลิปของคุณเบื้องต้น... <br>
            โปรดรอสักครู่ (ห้ามปิดหน้านี้)
        </p>

        <div style="background: #f8fafc; padding: 25px; border-radius: 12px; margin-bottom: 40px; text-align: left;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                <span style="color: #94a3b8;">สถานะระบบ:</span>
                <span id="process-badge" style="color: #f59e0b; font-weight: 500;">
                    <i class="fas fa-spinner fa-spin"></i> กำลังตรวจสอบไฟล์
                </span>
            </div>
            <div style="display: flex; justify-content: space-between;">
                <span style="color: #94a3b8;">ช่องทาง:</span>
                <span style="color: #1a2a6c; font-weight: 500;">PromptPay / QR Code</span>
            </div>
        </div>

        <div id="action-buttons" style="display: none; flex-direction: column; gap: 15px;">
            <a href="my-courses.php" class="btn-primary" style="background: #1a2a6c; color: white; text-decoration: none; padding: 18px; border-radius: 12px; font-weight: 600; transition: 0.3s; box-shadow: 0 4px 15px rgba(26, 42, 108, 0.2);">
                ไปยังคอร์สเรียนของฉัน
            </a>
            <a href="index.php" style="color: #64748b; text-decoration: none; font-size: 0.95rem;">
                กลับสู่หน้าหลัก
            </a>
        </div>

        <div id="loader" style="margin: 20px 0;">
            <div style="width: 40px; height: 40px; border: 4px solid #f3f3f3; border-top: 4px solid #1a2a6c; border-radius: 50%; animation: spin 1s linear infinite; margin: 0 auto;"></div>
        </div>

    </div>
</main>

<style>
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>

<script>
    // จำลองการตรวจสอบสลิป 3 วินาที
    setTimeout(function() {
        // 1. ซ่อนตัว Loader
        document.getElementById('loader').style.display = 'none';
        
        // 2. แสดงปุ่มกด
        document.getElementById('action-buttons').style.display = 'flex';
        
        // 3. เปลี่ยนข้อความสถานะ
        document.getElementById('status-text').innerHTML = "ตรวจสอบสลิปเบื้องต้นสำเร็จ! <br> คุณสามารถเข้าหน้า 'คอร์สเรียนของฉัน' เพื่อรอการอนุมัติขั้นสุดท้ายได้";
        
        // 4. เปลี่ยน Badge สถานะ
        const badge = document.getElementById('process-badge');
        badge.style.color = "#10b981";
        badge.innerHTML = '<i class="fas fa-check"></i> ตรวจสอบไฟล์สำเร็จ';
    }, 3500); // ตั้งเวลา 3.5 วินาที
</script>

<?php include 'footer.php'; ?>