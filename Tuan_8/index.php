<?php
    session_start();
    if (!isset($_SESSION['user'])) {
        header("Location: login.php");
        exit;
    }

    include 'connect.php';
    if($conn){
        echo "Kết nối thành công";
    }
    else{
        echo "Kết nối thất bại";
    }
    $sql = "SELECT * FROM diem";
    $stmt = $conn->prepare($sql);
    $query = $stmt->execute();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TEST DOC</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <button><a href="add_student.php" class="btn btn-primary">THÊM SINH VIÊN</a></button>
    <button><a href="logout.php" class="btn btn-danger">ĐĂNG XUẤT</a></button>
    <div class="container">
        <table class="table table-inverse">
            <thead>
                <tr>
                    <th>Họ tên</th>
                    <th>Mã SV</th>
                    <th>Điểm</th>
                    <th>Ảnh</th>
                    <th>Thao tác</th>
                </tr>
            </thead><tbody>

            <?php
                if($query){
                    while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                        //mysqli_fetch_assoc($query)
            ?>

            <tr>

                <td><?php echo $row['hoten']?></td>
                <td><?php echo $row['masv']?></td>
                <td><?php echo $row['diem']?></td>
                <td>
                    <?php
                        if (!empty($row['anh_sinhvien'])) {
                            echo "<img src='" . htmlspecialchars($row['anh_sinhvien']) . "' alt='Ảnh của " . htmlspecialchars($row['hoten']) . "' width='50'>";
                        } else {
                            echo "Không có ảnh";
                        }
                    ?>
                </td>
                <td>
                    <a href="edit.php?ID=<?php echo$row['stt']?>">Sửa</a>
                    <a href="delete.php?ID=<?php echo $row['stt']?>">Xóa</a>
                </td>
            </tr>
        <?php
                }
            }
        ?>
        </tbody>
        </table>
    </div>
</body>
</html>