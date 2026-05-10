<style>
    body { font-family: 'Sarabun', sans-serif; background-color: #f8f9fa; margin: 0; padding: 20px; }
    .navbar { background-color: #212529; overflow: hidden; margin-bottom: 25px; border-radius: 8px; display: flex; align-items: center; }
    .navbar a { color: #f8f9fa; padding: 14px 20px; text-decoration: none; font-size: 16px; }
    .navbar a:hover { background-color: #495057; }
    .navbar a.active { background-color: #0d6efd; }
    .logout-btn { background-color: #dc3545 !important; margin-left: auto; }
    .container { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { padding: 12px; border: 1px solid #dee2e6; text-align: left; }
    th { background-color: #e9ecef; }
</style>

<div class="navbar">
    <a href="index.php">🏠 คลังวัสดุ</a>
    <a href="update_stock.php">📦 รับ/โอนวัสดุ</a>
    <a href="stock_history.php">📜 ประวัติเคลื่อนไหว</a>
    <a href="manage_admins.php">👤 สมาชิก</a>
    <a href="logout.php" class="logout-btn">🔴 ออกจากระบบ</a>
</div>