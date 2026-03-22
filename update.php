<!DOCTYPE html>
<html lang="en">
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<?php
include 'connect.php';

if (isset($_POST['FC_ID'])) {
    $id = $_POST['FC_ID'];
    $name = mysqli_real_escape_string($conn, $_POST['FC_Name']);
    $price = $_POST['FC_Price'];

    // คำสั่ง SQL Update
    $sql = "UPDATE friedchicken SET FC_Name='$name', FC_Price='$price' WHERE FC_ID='$id'";

    if (mysqli_query($conn, $sql)) {
        echo "
        <script>
            Swal.fire({
                title: 'แก้ไขข้อมูลสำเร็จ!',
                text: 'รายการอาหารถูกปรับปรุงเรียบร้อยแล้ว',
                icon: 'success',
                confirmButtonText: 'ตกลง'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'index.php';
                }
            });
        </script>";
    } else {
        echo "<script>Swal.fire('เกิดข้อผิดพลาด!', '" . mysqli_error($conn) . "', 'error');</script>";
    }
}
?>
</body>
</html>