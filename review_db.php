<?php
session_start();
include('db_connect.php');

if (isset($_POST['submit_review'])) {
    if (!isset($_SESSION['user_id'])) {
        header("location: login.php");
        exit();
    }

    $user_id = $_SESSION['user_id'];
    $course_name = mysqli_real_escape_string($conn, $_POST['course_name']);
    $rating = (int)$_POST['rating'];
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);

    $sql = "INSERT INTO reviews (user_id, course_name, rating, comment) 
            VALUES ('$user_id', '$course_name', '$rating', '$comment')";

    if (mysqli_query($conn, $sql)) {
        // บันทึกสำเร็จ ส่งไปหน้า success
        header("location: review-success.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>