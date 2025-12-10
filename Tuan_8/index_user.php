<?php
session_start();
include 'connect.php';

// Kiểm tra nếu người dùng chưa đăng nhập, chuyển hướng về trang login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Kiểm tra quyền của người dùng
$is_user = $_SESSION['role'] == 0; // User có role = 0

// Xử lý tìm kiếm nếu có
$search_results = [];
if ($is_user && isset($_GET['keyword'])) {
    $keyword = $_GET['keyword'];
    try {
        $stmt = $conn->prepare("SELECT * FROM diem WHERE hoten LIKE :keyword");
        $stmt->bindValue(':keyword', '%' . $keyword . '%');
        $stmt->execute();
        $search_results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $error_message = "Lỗi truy vấn: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style1.css">
</head>
<body>
    <div class="container">
        <h2 class="text-center mt-5">Trang chủ</h2>

        <!-- Hiển thị thông tin người dùng -->
        <div class="text-center mb-4">
            <h4>Chào, <?php echo $_SESSION['name']; ?></h4>
            <p>Quyền: <?php echo ($_SESSION['role'] == 1) ? 'Admin' : 'User'; ?></p>
        </div>

        <!-- Form tìm kiếm -->
        <?php if ($is_user) { ?>
            <h3>Tìm kiếm sinh viên</h3>
            <form method="GET" action="index_user.php">
                <div class="form-group">
                    <input type="text" class="form-control" name="keyword" placeholder="Nhập tên sinh viên" required>
                </div>
                <button type="submit" class="btn btn-primary">Tìm kiếm</button>
            </form>

            <!-- Hiển thị kết quả tìm kiếm -->
            <?php if (!empty($search_results)) { ?>
                <h4>Kết quả tìm kiếm:</h4>
                <ul class="list-group">
                    <?php foreach ($search_results as $student) { ?>
                        <li class="list-group-item">
                            <?php echo $student['hoten']; ?> - Điểm: <?php echo $student['diem']; ?>
                        </li>
                    <?php } ?>
                </ul>
            <?php } elseif (isset($keyword)) { ?>
                <p>Không tìm thấy sinh viên nào với từ khóa "<?php echo $keyword; ?>".</p>
            <?php } ?>

            <!-- Gửi tin nhắn cho admin -->
            <h3>Gửi tin nhắn cho Admin</h3>
            <form method="POST" action="send_message.php">
                <div class="form-group">
                    <textarea class="form-control" name="message" rows="4" placeholder="Nhập tin nhắn" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Gửi tin nhắn</button>
            </form>
        <?php } else { ?>
            <p>Quyền admin không có chức năng này.</p>
        <?php } ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
