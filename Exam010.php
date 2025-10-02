<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $std_id = trim($_POST['std_id']);
    $f_name = trim($_POST['f_name']);
    $L_name = trim($_POST['L_name']);
    $mail = trim($_POST['mail']);
    $tel = trim($_POST['tel']);
    $comment = trim($_POST['comment']);


    if (empty($std_id) || empty($f_name) || empty($L_name) || empty($mail) || empty($tel) || empty($comment)) {
        $error[] = "กรุณากรอกข้อมูลให้ครับทุกช่อง";
    } elseif (!filter_var($mail, FILTER_VALIDATE_EMAIL)) {
        $error[] = "อีเมลไม่ถูกต้อง";
    } else {
        $sql = "SELECT * FROM tb_664230010 WHERE std_id = ? OR mail = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$std_id, $mail,]);
        if ($stmt->rowCount() > 0) {
            $error[] = "รหัสนักศึกษาหรืออีเมลนี้ถูกใช้ไปแล้ว";
        }
    }

    if (empty($error)) {
        $sql = "INSERT INTO tb_664230010(std_id,f_name,L_name,mail,tel,comment) VALUES (?,?,?,?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$std_id, $f_name, $L_name, $mail, $tel, $comment]);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        header("Location: index.php?register=success");
        exit();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ฟอร์มเพิ่มข้อมูลนักศึกษา</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" />
    <link href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.min.css" rel="stylesheet" />
    <style>
        h1 {
            margin: auto;
            color: aqua;
        }
    </style>

</head>

<body>
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="card shadow-lg p-4 w-100" style="max-width: 500px;">

            <h1>เพิ่มนักศึกษา</h1>
            <?php if (!empty($error)): // ถ ้ำมีข ้อผิดพลำด ให้แสดงข ้อควำม ?>
                <div class="alert alert-danger">
                    <ul>
                        <?php foreach ($error as $e): ?>
                            <li><?= htmlspecialchars($e) ?></li>
                            <!-- ใช ้ htmlspecialchars เพื่อป้องกัน XSS -->
                            <!-- < ? = คือ short echo tag ?> -->
                            <!-- ถ ้ำเขียนเต็ม จะได ้แบบด ้ำนล่ำง -->
                            <?php //echo "<li>" . htmlspecialchars($e) . "</li>"; ?>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="" method="post">
                <div>
                    <label for="std_id" class="form-label">รหัสนักศึกษา</label>
                    <input type="text" name="std_id" id="std_id" class="form-control" placeholder="รหัสนักศึกษา"
                        value="<?= isset($_POST['std_id']) ? htmlspecialchars($_POST['std_id']) : '' ?>" required>
                </div>
                <br>
                <div>
                    <label for="f_name" class="form-label">ชื่อ</label>
                    <input type="text" name="f_name" id="f_name" class="form-control" placeholder="ชื่อ"
                        value="<?= isset($_POST['f_name']) ? htmlspecialchars($_POST['f_name']) : '' ?>" required>
                </div>
                <br>
                <div>
                    <label for="L_name" class="form-label">สกุล</label>
                    <input type="text" name="L_name" id="L_name" class="form-control" placeholder="สกุล"
                        value="<?= isset($_POST['L_name']) ? htmlspecialchars($_POST['L_name']) : '' ?>" required>
                </div>
                <br>
                <div>
                    <label for="mail" class="form-label">email</label>
                    <input type="mail" name="mail" id="mail" class="form-control" placeholder="mail"
                        value="<?= isset($_POST['mail']) ? htmlspecialchars($_POST['mail']) : '' ?>" required>
                </div>
                <br>
                <div>
                    <label for="tel" class="form-label">เบอร์โทรศัพท์</label>
                    <input type="text" name="tel" id="tel" class="form-control" placeholder="เบอร์โทร"
                        value="<?= isset($_POST['tel']) ? htmlspecialchars($_POST['tel']) : '' ?>" required>
                </div>
                <br>
                <div>
                    <label for="comment" class="form-label">ความคิดเห็น</label>
                    <input type="text" name="comment" id="comment" class="form-control" placeholder="ความคิดเห็นเกี่ยวกับนักศึกษาคนนี้"
                        value="<?= isset($_POST['comment']) ? htmlspecialchars($_POST['comment']) : '' ?>" required>
                </div>
                <br>
                <div class="mt-3">
                    <a href="index.php" class="btn btn-secondary">ดูตาราง</a>
                    <button type="submit" class="btn btn-primary offset-md-7">เพิ่มข้อมูล</button>
                </div>
            </form>


        </div>
    </div>
</body>

</html>