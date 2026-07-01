<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
    $row = mysqli_fetch_assoc($result);
    
    if (!$row) {
        die("ไม่พบข้อมูลสินค้านี้");
    }
}

// ลอจิกเมื่อกดปุ่มอัปเดตข้อมูล + บันทึกประวัติ
if (isset($_POST['update_product'])) {
    $id = $_POST['id'];
    $name = $_POST['product_name'];
    $code = $_POST['product_code'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];
    $status = $_POST['status'];

    // อัปเดตข้อมูลสินค้า
    $sql = "UPDATE products SET 
            product_name = '$name', 
            product_code = '$code', 
            category = '$category', 
            quantity = '$quantity',
            status = '$status' 
            WHERE id = $id";
            
    if (mysqli_query($conn, $sql)) {
        
        // บันทึกประวัติการแก้ไข
        $log_sql = "INSERT INTO activity_logs (action, details) VALUES ('แก้ไขข้อมูลสินค้า', 'แก้ไขสินค้า ID: $id เป็นชื่อ: $name, สถานะ: $status, จำนวน: $quantity ชิ้น')";
        mysqli_query($conn, $log_sql);

        header("Location: index.php"); 
    } else {
        echo "เกิดข้อผิดพลาดในการอัปเดต: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขข้อมูลสินค้า</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f7f6; }
        .edit-box { background: white; padding: 30px; border-radius: 8px; max-width: 500px; margin: auto; box-shadow: 0px 0px 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { padding: 8px; width: 100%; box-sizing: border-box; }
        button { padding: 10px 15px; background: #007bff; color: white; border: none; cursor: pointer; width: 100%; }
        .btn-back { display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none; }
    </style>
</head>
<body>

    <div class="edit-box">
        <h2>✏️ แก้ไขข้อมูลสินค้า</h2>
        <form method="POST" action="">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

            <div class="form-group">
                <label>ชื่อสินค้า:</label>
                <input type="text" name="product_name" value="<?php echo $row['product_name']; ?>" required>
            </div>

            <div class="form-group">
                <label>รหัสสินค้า:</label>
                <input type="text" name="product_code" value="<?php echo $row['product_code']; ?>" required>
            </div>

            <div class="form-group">
                <label>หมวดหมู่:</label>
                <select name="category">
                    <option value="Electronics" <?php if($row['category'] == 'Electronics') echo 'selected'; ?>>เครื่องใช้ไฟฟ้า</option>
                    <option value="Apparel" <?php if($row['category'] == 'Apparel') echo 'selected'; ?>>เสื้อผ้าเครื่องนุ่งห่ม</option>
                    <option value="Food & Beverage" <?php if($row['category'] == 'Food & Beverage') echo 'selected'; ?>>อาหารและเครื่องดื่ม</option>
                </select>
            </div>

            <div class="form-group">
                <label>จำนวน:</label>
                <input type="number" name="quantity" value="<?php echo $row['quantity']; ?>" required>
            </div>

            <div class="form-group">
                <label>สถานะสินค้า:</label>
                <select name="status">
                    <option value="In Stock" <?php if($row['status'] == 'In Stock') echo 'selected'; ?>>In Stock (มีสินค้า)</option>
                    <option value="Out of Stock" <?php if($row['status'] == 'Out of Stock') echo 'selected'; ?>>Out of Stock (สินค้าหมด)</option>
                    <option value="Shipping" <?php if($row['status'] == 'Shipping') echo 'selected'; ?>>Shipping (กำลังจัดส่ง)</option>
                </select>
            </div>

            <button type="submit" name="update_product">อัปเดตข้อมูลสินค้า</button>
            <a href="index.php" class="btn-back">กลับหน้าแรกโดยไม่แก้ไข</a>
        </form>
    </div>

</body>
</html>