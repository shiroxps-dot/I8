<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รีวิวทั้งหมดจากผู้เรียน - I-INSURE 8</title>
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

    $pageTitle = "รีวิวทั้งหมด"; 
    include 'header.php'; 

    // ดึงข้อมูลรีวิวทั้งหมด (ไม่มี LIMIT) และเรียงจากล่าสุดไปเก่าสุด
    $sql = "SELECT * FROM reviews ORDER BY created_at DESC";
    $result = mysqli_query($conn, $sql);
    
    // นับจำนวนรีวิวทั้งหมด
    $total_reviews = mysqli_num_rows($result);
?>

<main class="reviews-container" style="padding: 60px 20px; max-width: 1200px; margin: 0 auto;">
    <div class="all-reviews-header" style="text-align: left; margin-bottom: 40px; display: flex; justify-content: space-between; align-items: flex-end; border-bottom: 2px solid #eef2ff; padding-bottom: 20px;">
        <div>
            <h1 style="color: #1a2a6c; font-size: 2.2rem; margin: 0;">รีวิวจากนักเรียน</h1>
            <p style="color: #64748b; margin-top: 5px;">พบทั้งหมด <strong><?php echo $total_reviews; ?></strong> ความคิดเห็น</p>
        </div>
        <a href="reviews.php" style="text-decoration: none; color: #1a2a6c; font-weight: 500; font-size: 0.9rem;">
            <i class="fa-solid fa-arrow-left"></i> กลับหน้าสรุป
        </a>
    </div>

    <div class="review-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px;">
        
        <?php 
        if ($total_reviews > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                $displayName = "";
        ?>
            <div class="review-card" style="background: white; padding: 25px; border-radius: 15px; border: 1px solid #eef2ff; box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px;">
                    <div class="stars" style="color: #f59e0b; font-size: 0.8rem;">
                        <?php 
                            for($i=1; $i<=5; $i++) {
                                echo ($i <= $row['rating']) ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
                            }
                        ?>
                    </div>
                    <span style="font-size: 0.75rem; color: #cbd5e1;">
                        <?php echo date('d/m/Y', strtotime($row['created_at'])); ?>
                    </span>
                </div>
                
                <p style="color: #475569; font-size: 0.95rem; line-height: 1.6; font-style: italic; margin-bottom: 20px;">
                    <?php echo !empty($row['comment']) ? '"'.htmlspecialchars($row['comment']).'"' : '(ผู้เรียนประทับใจในหลักสูตรนี้)'; ?>
                </p>

                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 35px; height: 35px; background: #f1f5f9; color: #94a3b8; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1rem;">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="reviewer-info">
                        <h4 style="margin: 0; color: #1a2a6c; font-size: 0.85rem; font-weight: 600;"><?php echo $displayName; ?></h4>
                        <span style="font-size: 0.75rem; color: #6366f1; display: block;">
                            <?php echo htmlspecialchars($row['course_name']); ?>
                        </span>
                    </div>
                </div>
            </div>
        <?php 
            }
        } else {
            echo '<div style="grid-column: 1/-1; text-align: center; padding: 100px; color: #94a3b8;">ยังไม่มีรีวิวในระบบ</div>';
        } 
        ?>

    </div>

    <div style="text-align: center; margin-top: 60px;">
        <p style="color: #94a3b8; font-size: 0.85rem;">สิ้นสุดการแสดงผลรีวิว</p>
    </div>
</main>

<?php include 'footer.php'; ?>
</body>
</html>