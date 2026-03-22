<?php 
include 'connect.php';
$id = $_GET['FC_ID'];
$res = mysqli_query($conn, "SELECT * FROM friedchicken WHERE FC_ID = '$id'");
$data = mysqli_fetch_array($res);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Edit Menu</title>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5 card p-4 shadow-sm">
                <h4 class="text-center mb-4">📝 แก้ไขรายการอาหาร</h4>
                <form action="update.php" method="POST">
                    <input type="hidden" name="FC_ID" value="<?= $data['FC_ID']; ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">ชื่อเมนู:</label>
                        <input type="text" name="FC_Name" class="form-control" value="<?= $data['FC_Name']; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">ราคา:</label>
                        <input type="number" step="0.01" name="FC_Price" class="form-control" value="<?= $data['FC_Price']; ?>" required>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" name="submit_update" class="btn btn-warning">ยืนยันการแก้ไข</button>
                        <a href="index.php" class="btn btn-secondary">ยกเลิก</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>