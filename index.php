<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-F3w7mX95PdgyTmZZMECAngseQB83DfGTowi0iMjiWaeVhAn4FJkqJByhZMI3AhiU" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/css.css">
    <title>🍗 Menu Management - ร้านไก่ทอด</title>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12"> <br>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold">🍗 รายการอาหารภายในร้าน</h3>
                    <a href="addfood_dropdownlist.php" class="btn btn-success shadow-sm">+ เพิ่มเมนูอาหารใหม่</a>
                </div>

                <table class="table table-striped table-hover table-bordered shadow-sm">
                    <thead class="table-dark text-center">
                        <tr>
                            <th width="10%">รหัสอาหาร</th>
                            <th width="20%">ชื่อเมนู</th>
                            <th width="30%">รายละเอียด</th>
                            <th width="12%">ราคา/หน่วย</th>
                            <th width="10%">สต็อก</th>
                            <th width="18%">จัดการ</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        require 'connect.php'; 

                        // ดึงข้อมูลจากตาราง friedchicken เรียงตามรหัส
                        $sql = "SELECT * FROM friedchicken ORDER BY FC_ID ASC";
                        $res = mysqli_query($conn, $sql);
                        
                        // ตรวจสอบว่ามีข้อมูลหรือไม่
                        if (mysqli_num_rows($res) > 0) {
                            while($r = mysqli_fetch_array($res)) {
                        ?>
                            <tr>
                                <td align="center" class="fw-bold"><?= $r['FC_ID'] ?></td>
                                <td><?= $r['FC_Name'] ?></td>
                                <td class="text-muted small"><?= $r['FC_Description'] ?></td>
                                <td align="right" class="text-primary fw-bold">
                                    <?= number_format($r['FC_Price'], 2) ?> บาท
                                </td>
                                <td align="center">
                                    <span class="badge <?= ($r['FC_Stock'] > 5) ? 'bg-info' : 'bg-danger' ?>">
                                        <?= $r['FC_Stock'] ?>
                                    </span>
                                </td>
                                <td align="center">
                                    <div class="btn-group">
                                        <a href="updatelistfrom.php?FC_ID=<?= $r['FC_ID'] ?>" class="btn btn-warning btn-sm">แก้ไข</a>
                                        
                                        <a href="deletemenulist.php?FC_ID=<?= $r['FC_ID'] ?>" 
                                           class="btn btn-danger btn-sm" 
                                           onclick="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบเมนู: <?= $r['FC_Name'] ?> ?');">
                                           ลบ
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center py-5 text-muted'>ยังไม่มีข้อมูลอาหารในระบบ</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
                
                <p class="text-end text-muted italic" style="font-size: 0.85rem;">
                    * ข้อมูลอัปเดตล่าสุดจากฐานข้อมูล <strong>firechicken</strong>
                </p>
            </div>
        </div>
    </div>
</body>
</html>