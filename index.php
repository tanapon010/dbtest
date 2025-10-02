<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Loop For Show Product</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" />
    <link href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .container {
            max-width: 1500px;
        }

        .btn {
            margin: auto;
        }
    </style>
</head>

<body>

<?php
require 'config.php';

// ลบข้อมูลเมื่อมี parameter delete
if (isset($_GET['delete'])) {
    $std_id = (int)$_GET['delete']; // แปลงให้เป็น int เพื่อความปลอดภัย

    try {
        $conn->beginTransaction();
        $del = $conn->prepare("DELETE FROM tb_664230010 WHERE std_id = ?");
        $del->execute([$std_id]);
        $conn->commit();
        header("Location: index.php?deleted=success");
        exit;
    } catch (Exception $e) {
        $conn->rollBack();
        header("Location: index.php?deleted=fail");
        exit;
    }
}

// ดึงข้อมูลทั้งหมดมาแสดง
$sql = "SELECT * FROM tb_664230010";
$stmt = $conn->prepare($sql);
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Alert เมื่อข้อมูลถูกลบ -->
<?php if (isset($_GET['deleted']) && $_GET['deleted'] === 'success'): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'ลบสำเร็จ!',
            text: 'ลบข้อมูลนักศึกษาเรียบร้อยแล้ว',
            timer: 2000,
            showConfirmButton: false
        });
    </script>
<?php endif; ?>

<div class="container mt-5">
    <div class="row">
        <h1 class="col">รายการนักศึกษา</h1>
        <a href="Exam010.php" class="btn btn-success col-lg-2">เพิ่มนักศึกษา+</a>
    </div>

    <table id="producttable" class="table table-striped table-bordered mt-3">
        <thead>
            <tr>
                <th>ลำดับ</th>
                <th>รหัสนักศึกษา</th>
                <th>ชื่อ</th>
                <th>สกุล</th>
                <th>อีเมลล์</th>
                <th>เบอร์โทรศัพท์</th>
                <th>Created At</th>
                <th>ความคิดเห็น</th>
                <th>แก้ไข</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data as $dt): ?>
                <tr>
                    <td><?= $dt['number'] ?></td>
                    <td><?= $dt['std_id'] ?></td>
                    <td><?= $dt['f_name'] ?></td>
                    <td><?= $dt['L_name'] ?></td>
                    <td><?= $dt['mail'] ?></td>
                    <td><?= $dt['tel'] ?></td>
                    <td><?= $dt['created_at'] ?></td>
                    <td><?= $dt['comment'] ?></td>
                    <td>
                        <a href="editstd.php?id=<?= $dt['std_id'] ?>" class="btn btn-sm btn-warning">แก้ไข</a>
                        <a href="index.php" class="delete-button btn btn-danger btn-sm mt-1" data-std-id="<?= $dt['std_id'] ?>">ลบ</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>

<script>
    $(document).ready(function () {
        $('#producttable').DataTable({
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100]
        });

        document.querySelectorAll('.delete-button').forEach(button => {
            button.addEventListener('click', function (event) {
                event.preventDefault();

                const stdId = this.getAttribute('data-std-id');

                Swal.fire({
                    title: 'คุณแน่ใจหรือไม่?',
                    text: 'คุณต้องการลบข้อมูลนักศึกษาคนนี้ใช่ไหม?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'ใช่, ลบเลย!',
                    cancelButtonText: 'ยกเลิก'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // redirect ไปยังหน้า index.php พร้อม delete
                        window.location.href = `index.php?delete=${stdId}`;
                    }
                });
            });
        });
    });
</script>

</body>
</html>
