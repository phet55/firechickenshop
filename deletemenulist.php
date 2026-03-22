<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<?php
require 'connect.php';

// รับค่า ID ที่ส่งมาจากปุ่มลบในหน้า index.php
if (isset($_GET['FC_ID'])) {
    $id = $_GET['FC_ID'];

    // คำสั่ง SQL สำหรับลบข้อมูล
    $sql = "DELETE FROM friedchicken WHERE FC_ID = '$id'";

    if (mysqli_query($conn, $sql)) {
        // ถ้าลบสำเร็จ ให้โชว์เครื่องหมายถูก
        echo "
        <script>
            Swal.fire({
                title: 'ลบข้อมูลสำเร็จ!',
                text: 'รายการอาหารถูกลบออกจากระบบแล้ว',
                icon: 'success',
                confirmButtonText: 'ตกลง'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'index.php';
                }
            });
        </script>";
    } else {
        // ถ้าผิดพลาด (เช่น มีการเชื่อมโยงกับตารางอื่น) ให้โชว์ Error
        echo "
        <script>
            Swal.fire({
                title: 'เกิดข้อผิดพลาด!',
                text: '" . mysqli_error($conn) . "',
                icon: 'error'
            }).then(() => {
                window.location.href = 'index.php';
            });
        </script>";
    }
} else {
    // ถ้าไม่มีการส่ง ID มา ให้เด้งกลับหน้าหลัก
    header("location: index.php");
}
?>

</body>
</html>