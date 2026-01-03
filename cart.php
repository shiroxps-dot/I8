<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รถเข็นของฉัน - I-INSURE 8</title>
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


<main class="container" style="padding-top: 40px; padding-bottom: 80px; max-width: 1200px; margin: 0 auto;">
    <h1 class="page-title" style="margin-bottom: 30px; font-weight: 600; color: #1a2a6c;">รถเข็นของฉัน (คอร์สเรียนฟรี)</h1>
    
    <div class="cart-wrapper" style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px; align-items: start;">
        
        <div id="cart-items-column">
            <div id="cart-items-container">
                </div>
            
            <div style="margin-top: 20px;">
                <a href="courses.php" style="text-decoration: none; color: #1a2a6c; font-weight: 500;">
                    <i class="fas fa-arrow-left"></i> เลือกคอร์สเรียนเพิ่มเติม
                </a>
            </div>
        </div>

        <div class="card" style="position: sticky; top: 100px; padding: 25px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); background: white;">
            <h3 style="margin-bottom: 20px; color: #1a2a6c; border-bottom: 1px solid #eee; padding-bottom: 15px;">สรุปการสมัครเรียน</h3>
            
            <div style="display: flex; justify-content: space-between; margin-bottom: 15px; color: #64748b;">
                <span>จำนวนคอร์สทั้งหมด</span>
                <span id="total-count" style="font-weight: bold; color: #1a2a6c;">0</span>
            </div>
            
            <div style="display: flex; justify-content: space-between; margin-bottom: 25px; font-size: 1.2rem; font-weight: 800; color: #16a34a;">
                <span>ยอดชำระสุทธิ</span>
                <span id="total-price">฿0</span>
            </div>
            
            <button onclick="goToCheckout()" class="btn-buy-now" style="width: 100%; padding: 15px; font-size: 1.1rem; margin-bottom: 15px; background: #1a2a6c; color: white; border: none; border-radius: 10px; cursor: pointer;">
                ยืนยันการสมัครเรียน <i class="fas fa-check-circle" style="margin-left: 8px;"></i>
            </button>
            
            <button onclick="clearCart()" style="background:none; border:none; color:#94a3b8; width:100%; cursor:pointer; font-size:0.9rem; transition: 0.3s;">
                <i class="fas fa-trash-alt"></i> ล้างรถเข็นทั้งหมด
            </button>
        </div>
    </div>
</main>

<script>
    function displayCart() {
        const cartContainer = document.getElementById('cart-items-container');
        const totalCountElement = document.getElementById('total-count');
        const totalPriceElement = document.getElementById('total-price');
        
        let cart = JSON.parse(localStorage.getItem('insureCart')) || [];
        
        if (cart.length === 0) {
            cartContainer.innerHTML = `
                <div class="card" style="text-align: center; padding: 60px 20px; background: white; border-radius: 15px;">
                    <i class="fas fa-shopping-basket" style="font-size: 4rem; color: #f1f5f9; margin-bottom: 20px;"></i>
                    <h3 style="color: #64748b;">รถเข็นของคุณว่างเปล่า</h3>
                    <p style="color: #94a3b8; margin-bottom: 25px;">ไปเลือกคอร์สเรียนฟรีที่น่าสนใจได้เลย!</p>
                    <a href="courses.php" style="display: inline-block; text-decoration: none; background: #1a2a6c; color: white; padding: 12px 25px; border-radius: 8px;">ไปหน้าคอร์สเรียน</a>
                </div>`;
            totalCountElement.innerText = '0';
            totalPriceElement.innerText = '฿0';
            return;
        }

        let html = '';
        // ปรับยอดรวมให้เป็น 0 เสมอ
        let total = 0;

        cart.forEach((item, index) => {
            // บังคับให้ราคาส่วนแสดงผลเป็น 0
            html += `
                <div class="card" style="display: flex; align-items: center; gap: 20px; padding: 20px; margin-bottom:15px; border-radius: 12px; background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.02);">
                    <div style="width: 80px; height: 60px; background: #f0f7ff; border-radius: 8px; display:flex; align-items:center; justify-content:center;">
                        <i class="fas fa-graduation-cap" style="color:#1a2a6c; font-size: 1.5rem;"></i>
                    </div>
                    <div style="flex-grow: 1;">
                        <h4 style="margin: 0 0 5px 0; color: #1a2a6c;">${item.name}</h4>
                    </div>
                    <div style="font-weight: 800; color: #16a34a; font-size: 1.1rem;">฿0</div>
                    <button onclick="removeItem(${index})" style="background: #fff1f2; border: none; color: #e11d48; width: 35px; height: 35px; border-radius: 8px; cursor: pointer;">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            `;
        });

        cartContainer.innerHTML = html;
        totalCountElement.innerText = cart.length;
        totalPriceElement.innerText = '฿0';
    }

    function removeItem(index) {
        let cart = JSON.parse(localStorage.getItem('insureCart')) || [];
        cart.splice(index, 1);
        localStorage.setItem('insureCart', JSON.stringify(cart));
        displayCart();
    }

    function clearCart() {
        if(confirm('คุณต้องการล้างรายการทั้งหมดใช่หรือไม่?')) {
            localStorage.removeItem('insureCart');
            displayCart();
        }
    }

    function goToCheckout() {
        let cart = JSON.parse(localStorage.getItem('insureCart')) || [];
        if (cart.length === 0) {
            alert('ไม่มีสินค้าในรถเข็นครับ');
            return;
        }
        // ในกรณีคอร์สฟรี อาจจะเปลี่ยนหน้าไปที่ 'complete.php' หรือหน้ายืนยันรับสิทธิ์โดยตรง
        window.location.href = 'checkout.php';
    }

    window.onload = displayCart;
</script>

<?php include 'footer.php'; ?>
</body>
</html>