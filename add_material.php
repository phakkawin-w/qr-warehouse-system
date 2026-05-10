<?php
include 'connect.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $code = $_POST['code'];
    $name = $_POST['name'];
    $unit = $_POST['unit'];

    $sql = "INSERT INTO materials (material_code, material_name, unit) VALUES ('$code', '$name', '$unit')";
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
    }
}
?>

<h2>เพิ่มวัสดุใหม่</h2>
<form method="post">
    Code: <input type="text" name="code" placeholder="เช่น MAT006" required><br><br>
    ชื่อวัสดุ: <input type="text" name="name" required><br><br>
    หน่วย: <input type="text" name="unit" placeholder="เช่น ถุง, เส้น, อัน" required><br><br>
    <button type="submit">บันทึกข้อมูล</button> 
    <a href="index.php">ยกเลิก</a>
</form>