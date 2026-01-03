<?php
// 1. ตั้งค่าการเชื่อมต่อหรือการจัดการโฟลเดอร์
$target_dir = "uploads/";
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}

// 2. ตรวจสอบว่ามีการส่งไฟล์มาจริงไหม
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['slip_image'])) {
    
    $file = $_FILES['slip_image'];
    $fileName = time() . '_' . basename($file["name"]); // ตั้งชื่อใหม่กันชื่อซ้ำ
    $target_file = $target_dir . $fileName;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // ตรวจสอบว่าเป็นรูปภาพจริงไหม
    $check = getimagesize($file["tmp_name"]);
    if($check !== false) {
        // ย้ายไฟล์จากโฟลเดอร์ชั่วคราวไปยังโฟลเดอร์ uploads
        if (move_uploaded_file($file["tmp_name"], $target_file)) {
            // ตรงนี้คุณสามารถเพิ่มคำสั่ง SQL เพื่อบันทึกชื่อไฟล์ $fileName ลง Database ได้
            echo json_encode(["status" => "success", "message" => "อัปโหลดสลิปเรียบร้อย", "file" => $fileName]);
        } else {
            echo json_encode(["status" => "error", "message" => "เกิดข้อผิดพลาดในการย้ายไฟล์"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "ไฟล์ที่อัปโหลดไม่ใช่รูปภาพ"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "ไม่พบข้อมูลการส่งไฟล์"]);
}
?>