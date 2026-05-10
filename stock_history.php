<?php
include 'connect.php';
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container">
        <h3>📜 ประวัติการรับเข้า - โอนย้ายล่าสุด</h3>
        <table>
            <tr>
                <th>วัน-เวลา</th>
                <th>รายการ</th>
                <th>ประเภท</th>
                <th>จำนวน</th>
                <th>ผู้ดำเนินการ</th>
            </tr>
            <?php
            $sql = "SELECT st.*, m.material_name, a.full_name 
                    FROM stock_transactions st
                    JOIN materials m ON st.material_id = m.id
                    LEFT JOIN admins a ON st.performed_by = a.id 
                    ORDER BY st.created_at DESC";
            $result = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['created_at']}</td>
                        <td>{$row['material_name']}</td>
                        <td>{$row['transaction_type']}</td>
                        <td><strong>{$row['quantity']}</strong></td>
                        <td>{$row['full_name']}</td>
                      </tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>