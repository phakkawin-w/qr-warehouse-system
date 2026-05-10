<?php
include 'connect.php';
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - QR Warehouse</title>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="container">
        <h2>📦 ระบบบริหารจัดการคลังวัสดุ</h2>
        <p>ผู้เข้าใช้งาน: <strong><?php echo $_SESSION['full_name']; ?></strong></p>
        <hr>

        <div style="margin-top: 30px;">
            <h3 style="color: #0d6efd;">อาคารคลังกลาง (Central Warehouse)</h3>
            <table>
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>ชื่อวัสดุ</th>
                        <th>จำนวนคงเหลือ</th>
                        <th>หน่วย</th>
                        <th>อัปเดตล่าสุด</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // ดึงข้อมูลจาก materials JOIN กับ central_stock
                    $sql_central = "SELECT m.material_code, m.material_name, m.unit, cs.quantity, cs.updated_at 
                                    FROM materials m
                                    LEFT JOIN central_stock cs ON m.id = cs.material_id";
                    $res_central = mysqli_query($conn, $sql_central);
                    
                    while($row = mysqli_fetch_assoc($res_central)) {
                        $qty = $row['quantity'] ?? 0;
                        echo "<tr>
                                <td>{$row['material_code']}</td>
                                <td>{$row['material_name']}</td>
                                <td style='font-weight:bold; color:".($qty > 0 ? "#198754":"#dc3545").";'>".number_format($qty)."</td>
                                <td>{$row['unit']}</td>
                                <td><small>{$row['updated_at']}</small></td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <br><br>

        <div style="margin-top: 30px;">
            <h3 style="color: #fd7e14;">คลังหน้างาน / โครงการ (Site Stock)</h3>
            <table>
                <thead>
                    <tr>
                        <th>ชื่อหน้างาน</th>
                        <th>ชื่อวัสดุ</th>
                        <th>จำนวนที่หน้างาน</th>
                        <th>หน่วย</th>
                        <th>อัปเดตล่าสุด</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // ดึงข้อมูลจาก site_stock JOIN กับ materials
                    $sql_site = "SELECT ss.site_name, ss.quantity, ss.updated_at, m.material_name, m.unit 
                                 FROM site_stock ss
                                 JOIN materials m ON ss.material_id = m.id
                                 ORDER BY ss.site_name ASC";
                    $res_site = mysqli_query($conn, $sql_site);
                    
                    if (mysqli_num_rows($res_site) > 0) {
                        while($row = mysqli_fetch_assoc($res_site)) {
                            echo "<tr>
                                    <td style='background-color: #fff4e6; font-weight:bold;'>📍 {$row['site_name']}</td>
                                    <td>{$row['material_name']}</td>
                                    <td style='font-weight:bold;'>".number_format($row['quantity'])."</td>
                                    <td>{$row['unit']}</td>
                                    <td><small>{$row['updated_at']}</small></td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center; color:gray;'>ยังไม่มีการโอนวัสดุไปหน้างาน</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>