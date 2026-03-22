<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>Add Chicken Menu</title>
    <style type="text/css">
        body { background-color: #f8f9fa; }
        .form-container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 0 15px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<?php
require 'connect.php';

// ดึงประเภทอาหารมาโชว์ใน Dropdown
$sql_select = 'SELECT * FROM productmenu ORDER BY PD_ID';
$stmt_s = mysqli_query($conn, $sql_select);

if (isset($_POST['submit'])) {
    // รับค่าจากฟอร์ม (ตัดเรื่องไฟล์ออก)
    $FC_ID = mysqli_real_escape_string($conn, $_POST['FC_ID']);
    $FC_Name = mysqli_real_escape_string($conn, $_POST['FC_Name']);
    $FC_Price = $_POST['FC_Price'];
    $FC_Stock = $_POST['FC_Stock']; // เพิ่มให้รับค่า Stock ด้วย
    $PD_ID = $_POST['PD_ID'];
    $FC_Description = mysqli_real_escape_string($conn, $_POST['FC_Description']);

    // SQL INSERT (ตัดคอลัมน์ FC_Photo ออก)
    $sql_insert = "INSERT INTO friedchicken (FC_ID, FC_Name, FC_Description, FC_Price, FC_Stock, PD_ID) 
                   VALUES ('$FC_ID', '$FC_Name', '$FC_Description', '$FC_Price', '$FC_Stock', '$PD_ID')";

    if (mysqli_query($conn, $sql_insert)) {
        echo "
        <script>
            Swal.fire({
                title: 'บันทึกสำเร็จ!',
                text: 'เพิ่มเมนูเรียบร้อยแล้ว',
                icon: 'success',
                confirmButtonText: 'ตกลง'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'index.php';
                }
            });
        </script>";
    } else {
        $error = mysqli_error($conn);
        echo "<script>Swal.fire('ผิดพลาด!', 'เกิดข้อผิดพลาด: $error', 'error');</script>";
    }
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 form-container">
            <h3 class="mb-4 text-primary text-center">🍗 เพิ่มเมนูใหม่</h3>
            <form action="addfood_dropdownlist.php" method="post">
                <div class="mb-3">
                    <label class="form-label">รหัสเมนู (ห้ามซ้ำ)</label>
                    <input type="number" class="form-control" name="FC_ID" placeholder="เช่น 302" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">ชื่อเมนู</label>
                    <input type="text" class="form-control" name="FC_Name" placeholder="เช่น ชาเย็น" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">รายละเอียด</label>
                    <textarea class="form-control" name="FC_Description" rows="2" placeholder="หอมอร่อย"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">ราคา (บาท)</label>
                    <input type="number" step="0.01" class="form-control" name="FC_Price" placeholder="40" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">จำนวนสต็อก</label>
                    <input type="number" class="form-control" name="FC_Stock" placeholder="100" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">เลือกประเภท</label>
                    <select name="PD_ID" class="form-select">
                        <?php while ($cc = mysqli_fetch_array($stmt_s)) { ?>
                            <option value="<?= $cc['PD_ID']; ?>"><?= $cc['PD_Name']; ?></option>
                        <?php } ?>
                    </select>
                </div>
                
                <div class="d-grid mt-4">
                    <button type="submit" name="submit" class="btn btn-primary btn-lg">บันทึกข้อมูล</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>