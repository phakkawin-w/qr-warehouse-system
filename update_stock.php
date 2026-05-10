<?php
include 'connect.php';
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$status_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $m_id = $_POST['material_id'];
    $type = $_POST['type'];
    $qty = $_POST['qty'];
    $from = $_POST['from_location'];
    $to = $_POST['to_location'];
    $u_id = $_SESSION['user_id']; // ผู้ดำเนินการโอนย้าย

    // 1. บันทึกประวัติการเคลื่อนไหวลงตาราง stock_transactions
    $log_sql = "INSERT INTO stock_transactions (transaction_type, material_id, from_location, to_location, quantity, performed_by) 
                VALUES ('$type', '$m_id', '$from', '$to', '$qty', '$u_id')";
    
    if (mysqli_query($conn, $log_sql)) {
        // 2. จัดการจำนวนในคลังตามประเภทการโอน
        if ($type == 'receive_central') {
            // รับเข้าคลังกลางจากภายนอก
            mysqli_query($conn, "INSERT INTO central_stock (material_id, quantity, updated_by) VALUES ('$m_id', '$qty', '$u_id') 
                                ON DUPLICATE KEY UPDATE quantity = quantity + $qty, updated_by = $u_id");
        } 
        elseif ($type == 'transfer_to_site') {
            // โอนจากคลังกลาง -> ไปหน้างาน (ลดกลาง เพิ่มหน้างาน)
            mysqli_query($conn, "UPDATE central_stock SET quantity = quantity - $qty WHERE material_id = '$m_id'");
            mysqli_query($conn, "INSERT INTO site_stock (material_id, site_name, quantity, updated_by) VALUES ('$m_id', '$to', '$qty', '$u_id') 
                                ON DUPLICATE KEY UPDATE quantity = quantity + $qty, updated_by = $u_id");
        } 
        elseif ($type == 'return_to_central') {
            // โอนจากหน้างาน -> กลับคลังกลาง (ลดหน้างาน เพิ่มกลาง)
            mysqli_query($conn, "UPDATE site_stock SET quantity = quantity - $qty WHERE material_id = '$m_id' AND site_name = '$from'");
            mysqli_query($conn, "UPDATE central_stock SET quantity = quantity + $qty, updated_by = $u_id WHERE material_id = '$m_id'");
        }

        $status_msg = "<div class='alert-success'>✅ บันทึกการโอนย้ายโดย " . $_SESSION['full_name'] . " สำเร็จ!</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>โอนย้ายวัสดุ - QR Warehouse</title>
    <style>
        body { font-family: 'Sarabun', sans-serif; background-color: #f8f9fa; padding: 20px; display: flex; flex-direction: column; align-items: center; }
        .card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 500px; }
        select, input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .btn-submit { background-color: #198754; color: white; border: none; padding: 15px; width: 100%; border-radius: 8px; cursor: pointer; font-weight: bold; }
        .alert-success { background: #d1e7dd; color: #0f5132; padding: 15px; border-radius: 8px; margin-bottom: 20px; width: 100%; max-width: 500px; text-align: center; }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="card">
        <h3 style="text-align:center;">🔄 บันทึกการรับและโอนย้ายวัสดุ</h3>
        <?php echo $status_msg; ?>
        
        <form method="POST">
            <label>เลือกวัสดุ:</label>
            <select name="material_id" required>
                <?php
                $res = mysqli_query($conn, "SELECT id, material_name FROM materials");
                while($r = mysqli_fetch_assoc($res)) echo "<option value='{$r['id']}'>{$r['material_name']}</option>";
                ?>
            </select>

            <label>ประเภทการโอนย้าย:</label>
            <select name="type" id="trans_type" onchange="updateLocations()" required>
                <option value="receive_central">➕ รับเข้าคลังกลาง (จาก Supplier)</option>
                <option value="transfer_to_site">🚛 โอนจากคลังกลาง -> ไปหน้างาน</option>
                <option value="return_to_central">🔙 คืนจากหน้างาน -> กลับเข้าคลังกลาง</option>
            </select>

            <label>จำนวน:</label>
            <input type="number" name="qty" min="1" required>

            <label>ต้นทาง (From):</label>
            <input type="text" name="from_location" id="from_loc" required>

            <label>ปลายทาง (To):</label>
            <input type="text" name="to_location" id="to_loc" required>

            <p style="font-size: 14px; color: #666;">👤 ผู้ดำเนินการ: <strong><?php echo $_SESSION['full_name']; ?></strong></p>
            <button type="submit" class="btn-submit">ยืนยันการทำรายการ</button>
        </form>
    </div>

    <script>
    function updateLocations() {
        const type = document.getElementById('trans_type').value;
        const from = document.getElementById('from_loc');
        const to = document.getElementById('to_loc');
        
        if(type === 'receive_central') {
            from.value = 'Supplier';
            to.value = 'Central Warehouse';
            from.readOnly = true; to.readOnly = true;
        } else if(type === 'transfer_to_site') {
            from.value = 'Central Warehouse';
            to.value = '';
            to.placeholder = 'ระบุชื่อหน้างาน';
            from.readOnly = true; to.readOnly = false;
        } else if(type === 'return_to_central') {
            from.value = '';
            from.placeholder = 'ระบุชื่อหน้างานที่ส่งคืน';
            to.value = 'Central Warehouse';
            from.readOnly = false; to.readOnly = true;
        }
    }
    updateLocations(); // ตั้งค่าเริ่มต้นเมื่อโหลดหน้า
    </script>
</body>
</html>