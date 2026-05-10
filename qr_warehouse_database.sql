-- =============================================
-- ระบบ QR Code คลังสินค้า (QR Warehouse System)
-- Database Schema
-- =============================================

-- ตาราง: ผู้ดูแลระบบ
CREATE TABLE admins (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    username        VARCHAR(100) NOT NULL UNIQUE,
    password_hash   VARCHAR(255) NOT NULL,
    full_name       VARCHAR(200) NOT NULL,
    email           VARCHAR(200) NOT NULL UNIQUE,
    role            ENUM('superadmin', 'admin', 'viewer') NOT NULL DEFAULT 'admin',
    is_active       BOOLEAN NOT NULL DEFAULT TRUE,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ตาราง: วัสดุก่อสร้าง
CREATE TABLE materials (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    material_code   VARCHAR(50)  NOT NULL UNIQUE,
    material_name   VARCHAR(300) NOT NULL,
    unit            VARCHAR(50)  NOT NULL,       -- เช่น ชิ้น, กิโล, เมตร
    category        VARCHAR(100),
    description     TEXT,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- ตาราง: QR Code
CREATE TABLE qr_codes (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    qr_code_string  VARCHAR(500) NOT NULL UNIQUE,   -- ข้อความใน QR Code
    qr_type         ENUM('material', 'purchase_order') NOT NULL,
    ref_id          INT NOT NULL,                    -- FK ไปยัง materials หรือ purchase_orders
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    scanned_at      TIMESTAMP NULL,
    scanned_by      INT NULL,
    FOREIGN KEY (scanned_by) REFERENCES admins(id) ON DELETE SET NULL
);

-- ตาราง: สต็อกกลาง (Central Stock)
CREATE TABLE central_stock (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    material_id     INT  NOT NULL UNIQUE,
    quantity        INT  NOT NULL DEFAULT 0,
    min_quantity    INT  NOT NULL DEFAULT 0,         -- จำนวนขั้นต่ำ (alert)
    max_quantity    INT  NULL,                       -- จำนวนสูงสุด
    updated_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    updated_by      INT NULL,
    FOREIGN KEY (material_id) REFERENCES materials(id) ON DELETE CASCADE,
    FOREIGN KEY (updated_by)  REFERENCES admins(id)   ON DELETE SET NULL
);

-- ตาราง: สต็อกหน้างาน (Site Stock)
CREATE TABLE site_stock (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    material_id     INT          NOT NULL,
    site_name       VARCHAR(200) NOT NULL,           -- ชื่อหน้างาน/โครงการ
    quantity        INT          NOT NULL DEFAULT 0,
    updated_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    updated_by      INT NULL,
    UNIQUE KEY uq_site_material (material_id, site_name),
    FOREIGN KEY (material_id) REFERENCES materials(id) ON DELETE CASCADE,
    FOREIGN KEY (updated_by)  REFERENCES admins(id)   ON DELETE SET NULL
);

-- ตาราง: ฝ่ายจัดซื้อ (Procurement)
CREATE TABLE procurement (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    department_name VARCHAR(200) NOT NULL,
    contact_person  VARCHAR(200),
    email           VARCHAR(200),
    phone           VARCHAR(50),
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- ตาราง: ใบสั่งซื้อ (Purchase Orders)
CREATE TABLE purchase_orders (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    po_number       VARCHAR(100) NOT NULL UNIQUE,
    material_id     INT          NOT NULL,
    quantity        INT          NOT NULL,
    unit_price      DECIMAL(15,2) NULL,
    status          ENUM('pending', 'approved', 'received', 'cancelled') NOT NULL DEFAULT 'pending',
    procurement_id  INT NULL,
    created_by      INT NULL,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    approved_at     TIMESTAMP NULL,
    received_at     TIMESTAMP NULL,
    note            TEXT,
    FOREIGN KEY (material_id)    REFERENCES materials(id)   ON DELETE RESTRICT,
    FOREIGN KEY (procurement_id) REFERENCES procurement(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by)     REFERENCES admins(id)      ON DELETE SET NULL
);

-- ตาราง: ประวัติการเคลื่อนไหวสต็อก (Stock Transactions)
CREATE TABLE stock_transactions (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    transaction_type    ENUM('receive_central', 'transfer_to_site', 'return_to_central', 'adjust') NOT NULL,
    material_id         INT NOT NULL,
    from_location       VARCHAR(200) NULL,           -- 'central' หรือชื่อหน้างาน
    to_location         VARCHAR(200) NULL,
    quantity            INT NOT NULL,
    qr_code_id          INT NULL,
    performed_by        INT NULL,
    note                TEXT,
    created_at          TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (material_id)  REFERENCES materials(id)  ON DELETE RESTRICT,
    FOREIGN KEY (qr_code_id)   REFERENCES qr_codes(id)   ON DELETE SET NULL,
    FOREIGN KEY (performed_by) REFERENCES admins(id)     ON DELETE SET NULL
);

-- =============================================
-- Indexes เพิ่มประสิทธิภาพการค้นหา
-- =============================================

CREATE INDEX idx_qr_codes_type_ref      ON qr_codes (qr_type, ref_id);
CREATE INDEX idx_qr_codes_string        ON qr_codes (qr_code_string);
CREATE INDEX idx_stock_tx_material      ON stock_transactions (material_id);
CREATE INDEX idx_stock_tx_date         ON stock_transactions (created_at);
CREATE INDEX idx_purchase_orders_status ON purchase_orders (status);
CREATE INDEX idx_central_stock_material ON central_stock (material_id);
CREATE INDEX idx_site_stock_site        ON site_stock (site_name);

-- =============================================
-- ข้อมูลตัวอย่าง (Sample Data)
-- =============================================

INSERT INTO admins (username, password_hash, full_name, email, role) VALUES
('admin01', SHA2('password123', 256), 'สมชาย ใจดี',    'somchai@company.com',  'superadmin'),
('store01', SHA2('password123', 256), 'สมหญิง แสงทอง', 'somying@company.com',  'admin'),
('site01',  SHA2('password123', 256), 'วิชัย มั่นคง',   'wichai@company.com',   'admin');

INSERT INTO materials (material_code, material_name, unit, category) VALUES
('MAT001', 'ปูนซีเมนต์ปอร์ตแลนด์',   'ถุง',  'วัสดุก่อสร้าง'),
('MAT002', 'เหล็กเส้น DB12',           'เส้น', 'เหล็ก'),
('MAT003', 'ทรายละเอียด',             'ลบ.ม.','วัสดุก่อสร้าง'),
('MAT004', 'สีทาภายนอก กล. 5 ลิตร',  'กล.',  'สี'),
('MAT005', 'กระเบื้องหลังคาลอนคู่',   'แผ่น', 'หลังคา');

INSERT INTO procurement (department_name, contact_person, email, phone) VALUES
('ฝ่ายจัดซื้อ สำนักงานใหญ่', 'นางสาวมาลี ดีงาม', 'malee@company.com', '02-111-2222');

INSERT INTO central_stock (material_id, quantity, min_quantity, max_quantity, updated_by) VALUES
(1, 500, 100, 2000, 1),
(2, 300, 50,  1000, 1),
(3, 120, 20,  500,  1),
(4, 80,  10,  200,  1),
(5, 400, 50,  1500, 1);
