<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เกี่ยวกับเรา - I-INSURE 8</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body style="background-color: #ffffff; margin: 0; font-family: 'Kanit', sans-serif;">

<?php 
    // ตรวจสอบว่ามีการเปิด Session หรือยัง (สำคัญมากสำหรับการแสดง Error)
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $pageTitle = "เข้าสู่ระบบ"; 
    include 'header.php'; 
?>


<style>
    .nav-item:hover { color: #007bff !important; transform: translateY(-1px); }
    header a:hover { opacity: 0.9; }
</style>

<main class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
    
    <section style="text-align: center; margin-bottom: 80px; padding-top: 60px;">
        <h1 style="font-size: 3.5rem; color: #1a2a6c; margin-bottom: 20px; font-weight: 800;">เกี่ยวกับเรา</h1>
        <p style="font-size: 1.3rem; color: #64748b; max-width: 850px; margin: 0 auto; line-height: 1.8;">
            I-INSURE 8 คือแพลตฟอร์มการเรียนรู้ ที่ออกแบบมาเพื่อเปลี่ยนนายหน้าประกันภัยทั่วไปให้ก้าวสู่ความเป็น <span style="color: #007bff; font-weight: 600;">"มืออาชีพ"</span>
        </p>
    </section>

    <section style="display: flex; gap: 80px; align-items: center; margin-bottom: 120px; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 300px;">
            <img src="logo I-Insure 8.png" alt="InSure Academy Platform" style="width: 100%; border-radius: 40px; box-shadow: 0 30px 60px rgba(26, 42, 108, 0.15);">
        </div>
        <div style="flex: 1.2; min-width: 300px;">
            <h2 style="font-size: 2.5rem; color: #1a2a6c; margin-bottom: 30px; position: relative; padding-bottom: 15px;">
                เราคือใคร?
                <div style="position: absolute; bottom: 0; left: 0; width: 60px; height: 4px; background: #007bff;"></div>
            </h2>
            <p style="color: #475569; font-size: 1.15rem; line-height: 1.9; margin-bottom: 25px;">
                <strong>I-INSURE 8</strong> ไม่ใช่เพียงแค่เว็บขายคอร์สเรียน แต่เราเป็นศูนย์กลางความรู้ที่รวบรวมเทคนิค การวิเคราะห์ความเสี่ยง และกลยุทธ์การขายประกันภัยวินาศภัยแบบครบวงจร 
            </p>
            <p style="color: #475569; font-size: 1.15rem; line-height: 1.9;">
                เราเชื่อว่าหัวใจสำคัญของตัวแทนประกันภัยคือ <strong>"ความเชื่อมั่น"</strong> ซึ่งเกิดจากความรู้ที่แม่นยำ ระบบของเราจึงเน้นเนื้อหาที่อัปเดตตามสถานการณ์จริง เพื่อให้ผู้เรียนสามารถนำไปปรับใช้และสร้างรายได้ได้ทันที
            </p>
        </div>
    </section>

    <section style="background: #f8fafc; padding: 80px 40px; border-radius: 50px; margin-bottom: 120px;">
        <h2 style="text-align: center; color: #1a2a6c; margin-bottom: 60px; font-size: 2.5rem; font-weight: 700;">ทำไมต้องเรียนกับ InSure?</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 40px;">
            
            <div style="background: white; padding: 40px 30px; border-radius: 25px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.03); transition: transform 0.3s;">
                <img src="ab1.png" alt="Learn Anywhere" style="width: 120px; height: 120px; object-fit: contain; margin-bottom: 25px;">
                <h4 style="font-size: 1.4rem; color: #1a2a6c; margin-bottom: 15px;">เรียนได้ทุกที่ 24 ชม.</h4>
                <p style="font-size: 1rem; color: #64748b; line-height: 1.6;">เข้าถึงบทเรียนออนไลน์ได้จากทุกอุปกรณ์ ไม่ว่าจะเป็นมือถือ แท็บเล็ต หรือคอมพิวเตอร์</p>
            </div>

            <div style="background: white; padding: 40px 30px; border-radius: 25px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.03); transition: transform 0.3s;">
                <img src="ab2.png" alt="Certificate" style="width: 120px; height: 120px; object-fit: contain; margin-bottom: 25px;">
                <h4 style="font-size: 1.4rem; color: #1a2a6c; margin-bottom: 15px;">ใบประกาศรับรอง</h4>
                <p style="font-size: 1rem; color: #64748b; line-height: 1.6;">รับใบประกาศนียบัตรเมื่อเรียนจบหลักสูตร เพื่อเพิ่มความน่าเชื่อถือให้กับตัวคุณในสายงาน</p>
            </div>

            <div style="background: white; padding: 40px 30px; border-radius: 25px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.03); transition: transform 0.3s;">
                <img src="ab3.png" alt="Mentor" style="width: 120px; height: 120px; object-fit: contain; margin-bottom: 25px;">
                <h4 style="font-size: 1.4rem; color: #1a2a6c; margin-bottom: 15px;">ที่ปรึกษาส่วนตัว</h4>
                <p style="font-size: 1rem; color: #64748b; line-height: 1.6;">มีทีมงานและผู้เชี่ยวชาญคอยตอบข้อสงสัยในบทเรียนผ่านช่องทางต่างๆ ของเรา</p>
            </div>

        </div>
    </section>

    <section style="display: flex; gap: 80px; align-items: center; margin-bottom: 120px; padding: 60px; background: white; border-radius: 40px; box-shadow: 0 40px 80px rgba(0,0,0,0.05); border: 1px solid #f1f5f9; flex-wrap: wrap;">
        <div style="flex: 1; position: relative; min-width: 300px;">
            <div style="position: absolute; top: -20px; left: -20px; width: 100%; height: 100%; border: 3px solid #007bff; border-radius: 30px; z-index: 0;"></div>
            <img src="about.png" alt="วิทยา อบโอ" style="width: 100%; border-radius: 30px; position: relative; z-index: 1; filter: drop-shadow(0 20px 30px rgba(0,0,0,0.15));">
        </div>
        <div style="flex: 1.5; min-width: 300px;">
            <h2 style="font-size: 3.5rem; color: #1a2a6c; margin: 15px 0 25px; font-weight: 800;">วิทยา อบโอ</h2>
            <p style="color: #475569; font-size: 1.2rem; line-height: 2; margin-bottom: 30px;">
                นักศึกษาปริญญาเอก หลักสูตรปรัชญาดุษฎีบัณฑิต สาขาวิชาการจัดการนวัตกรรมเพื่อการพัฒนา มหาวิทยาลัยราชภัฏนครศรีธรรมราช
            </p>
            <p style="color: #475569; font-size: 1rem; line-height: 2; margin-bottom: 30px;">
                โดยมีวัตถุประสงค์เพื่อศึกษาและวิเคราะห์องค์ประกอบของชุดพัฒนาทักษะด้านการประกันวินาศภัยของนาย หน้าประกันวินาศภัย
            </p>
            
    </section>

</main>

<?php include 'footer.php'; ?>

</body>
</html>