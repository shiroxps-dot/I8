<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เขียนรีวิวของคุณ - I-INSURE 8</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@200;300;400;500;600&display=swap" rel="stylesheet">
    <style>
        /* CSS เดิมของคุณคงไว้ทั้งหมด */
        body { background-color: #f8fafc; font-family: 'Kanit', sans-serif; }
        .form-container { max-width: 600px; margin: 60px auto; background: white; padding: 50px; border-radius: 30px; box-shadow: 0 20px 50px rgba(26, 42, 108, 0.05); }
        .form-header { text-align: center; margin-bottom: 40px; }
        .form-header h1 { color: #1a2a6c; font-weight: 600; font-size: 2rem; margin-bottom: 10px; }
        .form-header p { color: #64748b; font-weight: 200; }
        .rating-input { display: flex; flex-direction: row-reverse; justify-content: center; gap: 10px; margin-bottom: 30px; }
        .rating-input input { display: none; }
        .rating-input label { font-size: 2.5rem; color: #e2e8f0; cursor: pointer; transition: 0.3s; }
        .rating-input input:checked ~ label, .rating-input label:hover, .rating-input label:hover ~ label { color: #fbbf24; }
        .input-group { margin-bottom: 25px; }
        .input-group label { display: block; margin-bottom: 10px; color: #1a2a6c; font-weight: 400; font-size: 0.95rem; }
        .input-group input, .input-group select, .input-group textarea { width: 100%; padding: 15px 20px; border: 1px solid #e2e8f0; border-radius: 15px; font-family: 'Kanit', sans-serif; font-weight: 300; box-sizing: border-box; transition: 0.3s; }
        .input-group input:focus, .input-group textarea:focus { outline: none; border-color: #007bff; box-shadow: 0 0 0 4px rgba(0, 123, 255, 0.1); }
        .btn-submit { width: 100%; padding: 16px; background: linear-gradient(135deg, #1a2a6c 0%, #007bff 100%); color: white; border: none; border-radius: 50px; font-size: 1.1rem; font-weight: 500; cursor: pointer; transition: 0.4s; box-shadow: 0 10px 20px rgba(0, 123, 255, 0.2); }
        .btn-submit:hover { transform: translateY(-3px); box-shadow: 0 15px 30px rgba(0, 123, 255, 0.3); }
    </style>
</head>
<body>

<?php 
    if (session_status() === PHP_SESSION_NONE) { session_start(); }

    // ตรวจสอบว่า Login หรือยังก่อนให้เขียนรีวิว
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['error'] = "กรุณาเข้าสู่ระบบก่อนเขียนรีวิวเพื่อความน่าเชื่อถือของข้อมูล";
        header("location: login.php");
        exit();
    }

    $pageTitle = "เขียนรีวิว"; 
    include 'header.php'; 
?>

<div class="form-container">
    <div class="form-header">
        <div style="width: 70px; height: 70px; background: #eef2ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: #007bff; font-size: 1.8rem;">
            <i class="fa-solid fa-pen-fancy"></i>
        </div>
        <h1>แบ่งปันประสบการณ์</h1>
        <p>ความคิดเห็นของคุณต่อหลักสูตร **I-INSURE 8** ช่วยให้เราพัฒนาให้ดียิ่งขึ้น</p>
    </div>

    <form action="review_db.php" method="POST">
    <div class="rating-input">
        <input type="radio" name="rating" id="star5" value="5" required><label for="star5">★</label>
        <input type="radio" name="rating" id="star4" value="4"><label for="star4">★</label>
        <input type="radio" name="rating" id="star3" value="3"><label for="star3">★</label>
        <input type="radio" name="rating" id="star2" value="2"><label for="star2">★</label>
        <input type="radio" name="rating" id="star1" value="1"><label for="star1">★</label>
    </div>

    <div class="input-group">
        <label>หลักสูตรที่เรียน</label>
        <select name="course_name" required style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; font-family: 'Kanit', sans-serif; font-size: 1rem; color: #475569; background-color: #fff;">
        <option value="" disabled selected>เลือกหลักสูตรที่คุณต้องการรีวิว</option>
        <option value="ความเสี่ยง และความรู้พื้นฐานการประกันวินาศภัย">ความเสี่ยง และความรู้พื้นฐานการประกันวินาศภัย

</option>
        <option value="กฎหมายที่เกี่ยวข้องกับการประกันวินาศภัย และระเบียบข้อบังคับ">กฎหมายที่เกี่ยวข้องกับการประกันวินาศภัย และระเบียบข้อบังคับ</option>
        <option value="การพิจารณารับประกันภัย">การพิจารณารับประกันภัย</option>
        <option value="สินไหมทดแทน">สินไหมทดแทน</option>
        <option value="ผลิตภัณฑ์ประกันวินาศภัย">ผลิตภัณฑ์ประกันวินาศภัย</option>
        <option value="การตลาดประกันวินาศภัย">การตลาดประกันวินาศภัย</option>
        <option value="จรรยาบรรณวิชาชีพนายหน้าประกันวินาศภัย">จรรยาบรรณวิชาชีพนายหน้าประกันวินาศภัย</option>
        <option value="การจัดการนวัตกรรมกับการเปลี่ยนแปลงของธุรกิจประกันวินาศภัยในประเทศไทย">การจัดการนวัตกรรมกับการเปลี่ยนแปลงของธุรกิจประกันวินาศภัยในประเทศไทย</option>
        <option value="อบรมรวมทั้ง 8 หลักสูตร">อบรมรวมทั้ง 8 หลักสูตร</option>
    </select>
    </div>

    <div class="input-group">
    <label>ความรู้สึกหลังเรียน (ไม่บังคับ)</label>
    <textarea name="comment" rows="5" placeholder="แบ่งปันประสบการณ์การเรียนของคุณที่นี่ (ถ้ามี)..."></textarea>
</div>

    <button type="submit" name="submit_review" class="btn-submit">ส่งรีวิวความประทับใจ</button>
</form>
</div>

<?php include 'footer.php'; ?>

</body>
</html>