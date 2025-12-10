<?php
include 'connect.php';

session_start();

// Kiểm tra nếu người dùng đã đăng nhập rồi thì chuyển hướng về trang index.php
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['dangnhap'])) {
    $username = $_POST['user'];
    $password = md5($_POST['pass']); // Bạn có thể thay đổi MD5 sang hash bảo mật hơn nếu cần
    try {
        // Truy vấn để tìm kiếm người dùng trong cơ sở dữ liệu
        $stmt = $conn->prepare("SELECT * FROM user WHERE user = :user AND pass = :pass");
        $stmt->bindParam(':user', $username);
        $stmt->bindParam(':pass', $password);
        $stmt->execute();

        // Lấy dữ liệu người dùng
        $user_data = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user_data) {
            // Lưu thông tin người dùng vào session
            $_SESSION['user_id'] = $user_data['id'];
            $_SESSION['user'] = $user_data['user'];
            $_SESSION['name'] = $user_data['name'];
            $_SESSION['role'] = $user_data['role'];

            // Chuyển hướng về trang index.php tùy theo quyền
            if ($_SESSION['role'] == 1) {
                // Admin chuyển hướng đến trang quản lý admin
                header("Location: index.php");
            } else {
                // User chuyển hướng đến trang trang chủ cho user
                header("Location: index_user.php");
            }
            exit();
        } else {
            // Nếu không tìm thấy người dùng hoặc mật khẩu sai
            $error_message = "Tên đăng nhập hoặc mật khẩu không đúng!";
        }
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
    <title>Đăng nhập</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style1.css">
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        <?php if (!empty($error_message)) { ?>
            alert("<?php echo $error_message; ?>");
        <?php } ?>
    </script>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-6">
                <h2 class="text-center mb-4">ĐĂNG NHẬP</h2>
                <form action="login.php" method="post">
                    <div class="form-group">
                        <label for="user">Tên đăng nhập</label>
                        <input type="text" class="form-control" name="user" id="user" placeholder="Nhập tên đăng nhập" required>
                    </div>
                    <div class="form-group">
                        <label for="pass">Mật khẩu</label>
                        <input type="password" class="form-control" name="pass" id="pass" placeholder="Nhập mật khẩu" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block" name="dangnhap" value="Đăng nhập">Đăng nhập</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
