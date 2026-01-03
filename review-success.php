<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>บันทึกข้อมูลสำเร็จ - I-INSURE 8</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;500&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Kanit', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        .success-card {
            background: white;
            padding: 50px;
            border-radius: 30px;
            box-shadow: 0 20px 60px rgba(26, 42, 108, 0.1);
            text-align: center;
            max-width: 450px;
            animation: slideUp 0.6s ease-out;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .icon-circle {
            width: 100px;
            height: 100px;
            background: #ecfdf5;
            color: #10b981;
            font-size: 3rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            animation: scaleIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) 0.3s both;
        }
        @keyframes scaleIn {
            from { transform: scale(0); }
            to { transform: scale(1); }
        }
        h1 { color: #1a2a6c; margin-bottom: 15px; font-weight: 500; }
        p { color: #64748b; line-height: 1.6; margin-bottom: 35px; font-weight: 300; }
        .btn-back {
            display: inline-block;
            padding: 15px 40px;
            background: linear-gradient(135deg, #1a2a6c 0%, #007bff 100%);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 500;
            transition: 0.3s;
            box-shadow: 0 10px 20px rgba(0, 123, 255, 0.2);
        }
        .btn-back:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(0, 123, 255, 0.3);
        }
    </style>
</head>
<body>

<div class="success-card">
    <div class="icon-circle">
        <i class="fa-solid fa-check"></i>
    </div>
    <h1>ส่งรีวิวเรียบร้อยแล้ว!</h1>
    <p>ขอบคุณที่ร่วมเป็นส่วนหนึ่งในการพัฒนา <br><strong>I-INSURE 8</strong> ความคิดเห็นของคุณช่วยให้ <br>เพื่อนผู้เรียนนำไปปรับใช้และสร้างรายได้ได้จริง</p>
    <a href="reviews.php" class="btn-back">กลับไปยังหน้ารีวิว</a>
</div>

</body>
</html>