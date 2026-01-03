<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รีวิวจากนักเรียน - I-INSURE 8</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style-reviews.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body style="background-color: #f8fafc; margin: 0; font-family: 'Kanit', sans-serif;">

<?php 
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    include 'db_connect.php';

    $pageTitle = "รีวิวจากผู้เรียน"; 
    include 'header.php'; 

    // --- แก้ไข SQL ตรงนี้เพื่อดึงมาแค่ 3 รีวิวล่าสุด ---
    $sql = "SELECT * FROM reviews ORDER BY created_at DESC LIMIT 3";
    $result = mysqli_query($conn, $sql);
?>

<main class="reviews-container" style="padding: 60px 20px; max-width: 1200px; margin: 0 auto;">
    <div class="review-header" style="text-align: center; margin-bottom: 50px;">
        <h1 style="color: #1a2a6c; font-size: 2.5rem; margin-bottom: 10px;">รีวิวจากผู้เรียนจริง</h1>
        <p style="color: #64748b; font-size: 1.1rem;">ความสำเร็จของนักเรียน คือความภูมิใจที่สุดของ I-INSURE 8</p>
    </div>

    <div class="review-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 25px;">
        
        <?php 
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                $displayName = "";
        ?>
            <div class="review-card" style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                <div class="stars" style="color: #f59e0b; margin-bottom: 15px;">
                    <?php 
                        for($i=1; $i<=5; $i++) {
                            echo ($i <= $row['rating']) ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
                        }
                    ?>
                </div>
                
                <p class="review-content" style="color: #475569; line-height: 1.6; font-style: italic; margin-bottom: 25px; min-height: 80px;">
                    <?php 
                        // ถ้าไม่มีคอมเมนต์ ให้แสดงข้อความแทนที่ตามที่เคยทำไว้
                        echo !empty($row['comment']) ? '"'.htmlspecialchars($row['comment']).'"' : '(ผู้เรียนประทับใจในหลักสูตรนี้)';
                    ?>
                </p>

                <div class="reviewer-meta" style="display: flex; align-items: center; gap: 15px; border-top: 1px solid #f1f5f9; padding-top: 20px;">
                    <div class="reviewer-avatar" style="width: 45px; height: 45px; background: #f1f5f9; color: #94a3b8; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; border: 1px solid #e2e8f0;">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="reviewer-info">
                        <h4 style="margin: 0; color: #1a2a6c; font-size: 0.95rem;"><?php echo $displayName; ?></h4>
                        <span style="font-size: 0.8rem; color: #94a3b8;">หลักสูตร: <?php echo htmlspecialchars($row['course_name']); ?></span>
                    </div>
                </div>
            </div>
        <?php 
            }
        } 
        ?>
    </div>

    <div style="text-align: center; margin-top: 50px; display: flex; justify-content: center; gap: 20px; flex-wrap: wrap;">
        
        <a href="all-reviews.php" style="display: inline-block; padding: 12px 30px; background: white; color: #1a2a6c; text-decoration: none; border-radius: 50px; font-weight: 500; border: 2px solid #1a2a6c; transition: 0.3s;">
            ดูรีวิวทั้งหมด
        </a>

        <a href="write-review.php" style="display: inline-block; padding: 12px 30px; background: #1a2a6c; color: white; text-decoration: none; border-radius: 50px; font-weight: 500; box-shadow: 0 10px 20px rgba(26,42,108,0.2); transition: 0.3s;">
            <i class="fa-solid fa-pen-fancy" style="margin-right: 8px;"></i> เขียนรีวิวของคุณ
        </a>

    </div>
</main>

<?php include 'footer.php'; ?>
</body>
</html>