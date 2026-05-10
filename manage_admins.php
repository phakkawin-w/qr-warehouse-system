<?php
include 'connect.php';
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

// ลบ Admin
if (isset($_GET['delete_admin'])) {
    $id = $_GET['delete_admin'];
    if($id != $_SESSION['user_id']) { // ห้ามลบตัวเอง
        mysqli_query($conn, "DELETE FROM admins WHERE id = $id");
    }
    header("Location: manage_admins.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Admins</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .navbar { background-color: #333; overflow: hidden; margin-bottom: 20px; border-radius: 5px; }
        .navbar a { float: left; display: block; color: white; padding: 14px 20px; text-decoration: none; }
        .navbar a:hover { background-color: #ddd; color: black; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="index.php">🏠 คลังวัสดุ</a>
        <a href="stock_history.php">📜 ประวัติการเบิกจ่าย</a>
        <a href="manage_admins.php" style="background-color: #007bff;">👤 จัดการสมาชิก</a>
        <a href="logout.php" style="float:right; background-color: #dc3545;">🔴 ออกจากระบบ</a>
    </div>

    <h3>👤 รายชื่อผู้ดูแลระบบ (Admins)</h3>
    <table>
        <tr>
            <th>Username</th>
            <th>ชื่อ-นามสกุล</th>
            <th>อีเมล</th>
            <th>บทบาท</th>
            <th>จัดการ</th>
        </tr>
        <?php
        $sql = "SELECT * FROM admins";
        $result = mysqli_query($conn, $sql);
        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['username']}</td>
                    <td>{$row['full_name']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['role']}</td>
                    <td>
                        <a href='manage_admins.php?delete_admin={$row['id']}' 
                           onclick='return confirm(\"ต้องการลบผู้ใช้นี้?\")' 
                           style='color:red;'>ลบ</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>
</body>
<style>
    .navbar {
        background-color: #333;
        overflow: hidden;
        margin-bottom: 20px;
        border-radius: 5px;
        font-family: Arial, sans-serif;
    }
    .navbar a {
        float: left;
        display: block;
        color: white;
        text-align: center;
        padding: 14px 20px;
        text-decoration: none;
    }
    .navbar a:hover {
        background-color: #ddd;
        color: black;
    }
    .navbar a.active {
        background-color: #007bff;
        color: white;
    }
</style>

<div class="navbar">
    <a href="index.php">🏠 หน้าแรก/คลังวัสดุ</a>
    <a href="add_material.php">➕ เพิ่มวัสดุ</a>
    <a href="stock_history.php">📜 ประวัติการเบิกจ่าย</a>
    <a href="manage_admins.php">👤 จัดการสมาชิก</a>
    <a href="logout.php" style="float:right; background-color: #dc3545;">🔴 ออกจากระบบ</a>
</div>
</html>