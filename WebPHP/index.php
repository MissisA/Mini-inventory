<?php 
include 'db.php'; 

// 1. ลอจิกเมื่อมีการเพิ่มสินค้า + บันทึกประวัติ
if (isset($_POST['add_product'])) {
    $name = $_POST['product_name'];
    $code = $_POST['product_code'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];

    // เพิ่มสินค้า
    $sql = "INSERT INTO products (product_name, product_code, category, quantity) VALUES ('$name', '$code', '$category', '$quantity')";
    mysqli_query($conn, $sql);

    // บันทึกประวัติ
    $log_sql = "INSERT INTO activity_logs (action, details) VALUES ('เพิ่มสินค้าใหม่', 'เพิ่มสินค้า: $name (รหัส: $code) จำนวน $quantity ชิ้น')";
    mysqli_query($conn, $log_sql);

    header("Location: index.php"); 
}

// 2. ลอจิกเมื่อมีการลบสินค้า + บันทึกประวัติ
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    // ไปดึงชื่อสินค้ามาก่อนจะลบ เพื่อเอามาเขียนในประวัติ
    $prod_res = mysqli_query($conn, "SELECT product_name FROM products WHERE id = $delete_id");
    $prod_data = mysqli_fetch_assoc($prod_res);
    $prod_name = $prod_data['product_name'];

    // ลบสินค้า
    $sql = "DELETE FROM products WHERE id = $delete_id";
    mysqli_query($conn, $sql);

    // บันทึกประวัติ
    $log_sql = "INSERT INTO activity_logs (action, details) VALUES ('ลบสินค้า', 'ลบสินค้าชื่อ: $prod_name (ID: $delete_id) ออกจากคลัง')";
    mysqli_query($conn, $log_sql);

    header("Location: index.php");
}

// ดึงข้อมูลสินค้ามาแสดงผล
$result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");

// ดึงข้อมูลประวัติมาแสดงผล (เอาล่าสุดขึ้นก่อน)
$log_result = mysqli_query($conn, "SELECT * FROM activity_logs ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Eagle Import-Export System</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f7f6; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; background: white; margin-bottom: 40px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #007bff; color: white; }
        .log-th { background-color: #6c757d; } /* สีเทาสำหรับตารางประวัติ */
        .form-group { margin-bottom: 15px; }
        input, select { padding: 8px; width: 170px; margin-right: 5px; }
        button { padding: 8px 15px; background: #28a745; color: white; border: none; cursor: pointer; }
        .btn-edit { color: #007bff; text-decoration: none; margin-right: 10px; font-weight: bold; }
        .btn-delete { color: #dc3545; text-decoration: none; font-weight: bold; }
        hr { border: 0; height: 1px; background: #ccc; margin: 40px 0; }
    </style>
</head>
<body>

    <h2>🦅 ระบบจัดการสินค้านำเข้า-ส่งออก</h2>

    <form method="POST" action="">
        <h3>[+] เพิ่มสินค้าใหม่เข้าคลัง</h3>
        <div class="form-group">
            <input type="text" name="product_name" placeholder="ชื่อสินค้า" required>
            <input type="text" name="product_code" placeholder="รหัสสินค้า" required>
            <select name="category">
                <option value="Electronics">เครื่องใช้ไฟฟ้า</option>
                <option value="Apparel">เสื้อผ้าเครื่องนุ่งห่ม</option>
                <option value="Food & Beverage">อาหารและเครื่องดื่ม</option>
            </select>
            <input type="number" name="quantity" placeholder="จำนวน" required>
            <button type="submit" name="add_product">บันทึกสินค้า</button>
        </div>
    </form>

    <h3>📋 รายการสินค้าทั้งหมดในคลัง</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>ชื่อสินค้า</th>
            <th>รหัสสินค้า</th>
            <th>หมวดหมู่</th>
            <th>จำนวน</th>
            <th>สถานะ</th>
            <th>การจัดการ</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['product_name']; ?></td>
            <td><?php echo $row['product_code']; ?></td>
            <td><?php echo $row['category']; ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td><span style="color: green; font-weight: bold;"><?php echo $row['status']; ?></span></td>
            <td>
                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn-edit">แก้ไข</a>
                <a href="index.php?delete_id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('ยืนยันที่จะลบสินค้าใช่ไหม?')">ลบ</a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <hr>

    <h3>🕒 ประวัติการทำรายการล่าสุด (Log History)</h3>
    <table>
        <tr>
            <th class="log-th" style="width: 8%;">ID</th>
            <th class="log-th" style="width: 15%;">การกระทำ</th>
            <th class="log-th" style="width: 52%;">รายละเอียด</th>
            <th class="log-th" style="width: 25%;">วันเวลาที่ทำรายการ</th>
        </tr>
        <?php while($log = mysqli_fetch_assoc($log_result)) { ?>
        <tr>
            <td><?php echo $log['id']; ?></td>
            <td><strong><?php echo $log['action']; ?></strong></td>
            <td><?php echo $log['details']; ?></td>
            <td><span style="color: #666;"><?php echo $log['created_at']; ?></span></td>
        </tr>
        <?php } ?>
    </table>

</body>
</html>