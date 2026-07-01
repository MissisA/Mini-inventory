# 🦅Mini Inventory System

ระบบจัดการคลังสินค้านำเข้า-ส่งออกเบื้องต้น (Web Application) ที่พัฒนาขึ้นด้วยภาษา **PHP** และฐานข้อมูล **SQL (MySQL)** ออกแบบมาให้ใช้งานง่าย ตอบโจทย์ลอจิกการทำงานของธุรกิจรับส่งสินค้าและคลังสินค้าในชีวิตประจำวัน

---

## ✨ ฟีเจอร์เด่นของระบบ (Features)
ระบบทำงานตามหลัก **CRUD** พื้นฐานอย่างสมบูรณ์แบบ และเพิ่มฟังก์ชันความปลอดภัยระดับองค์กร:
* **[C] Create:** เพิ่มสินค้าใหม่เข้าคลัง (ระบุชื่อ, รหัสสินค้า, หมวดหมู่ และจำนวนได้)
* **[R] Read:** แสดงรายการสินค้าทั้งหมดในคลังแบบ Real-time แยกสถานะชัดเจน
* **[U] Update:** แก้ไขข้อมูลสินค้า และอัปเดตสถานะ (In Stock / Out of Stock / Shipping)
* **[D] Delete:** ลบสินค้าออกจากคลังพร้อมระบบป๊อปอัปยืนยันก่อนลบเพื่อป้องกันความผิดพลาด
* **🕒 ระบบบันทึกประวัติ (Activity Logs / Audit Trail):** บันทึกทุกกิจกรรมที่เกิดขึ้นในระบบ (เมื่อมีการเพิ่ม, ลบ, หรือแก้ไขสินค้า) พร้อมระบุรายละเอียดและวันเวลาที่เกิดรายการอย่างแม่นยำ เพื่อความโปร่งใสและตรวจสอบย้อนหลังได้ 100%

---

## 🛠️ เครื่องมือและเทคโนโลยีที่ใช้ (Tools & Tech Stack)
* **Frontend:** HTML5, CSS3 (เน้นหน้าตาแบบคลีน มินิมอล อ่านง่าย เหมาะกับเว็บใช้งานภายใน)
* **Backend:** PHP (Procedural PHP, มีการแยกไฟล์ต่อฐานข้อมูลเป็นสัดส่วน)
* **Database:** MySQL / MariaDB (ออกแบบโครงสร้างตารางสัมพันธ์แบบง่าย)
* **Local Server:** XAMPP (Apache & MySQL)
* **Editor:** Visual Studio Code (VS Code)

---

## 🚀 วิธีการติดตั้งและรันโปรเจกต์ (Installation Guide)

1. **เตรียมโฟลเดอร์:** โหลดไฟล์โปรเจกต์ทั้งหมดไปวางไว้ที่โฟลเดอร์จำลองเซิร์ฟเวอร์ในคอมพิวเตอร์ของคุณ:
   `C:\xampp\htdocs\WebPHP`
2. **เปิดเซิร์ฟเวอร์:** เปิดโปรแกรม **XAMPP Control Panel** แล้วกด **Start** ที่ระบบ `Apache` และ `MySQL`
3. **สร้างฐานข้อมูล:** * เปิดบราวเซอร์ไปที่ลิงก์ `localhost/phpmyadmin/`
   * สร้างฐานข้อมูลใหม่ (Create Database) ตั้งชื่อว่า `eagle_db` เลือก Collation เป็น `utf8mb4_general_ci`
4. **นำเข้าตารางข้อมูล:** ไปที่แท็บ **SQL** ในฐานข้อมูล `eagle_db` แล้วรันคำสั่ง SQL ด้านล่างนี้เพื่อสร้างตาราง:

```sql
-- 1. ตารางเก็บข้อมูลสินค้า
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100) NOT NULL,
    product_code VARCHAR(50) NOT NULL,
    category VARCHAR(50) NOT NULL,
    quantity INT NOT NULL,
    status VARCHAR(20) DEFAULT 'In Stock',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. ตารางเก็บประวัติการทำงาน
CREATE TABLE activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    action VARCHAR(100) NOT NULL,
    details TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
