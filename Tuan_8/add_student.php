<?php
include 'connect.php';

if(!empty($_POST['submit'])){
    if(isset($_POST['hoten']) && isset($_POST['masv']) && isset($_POST['diem'])){
        $hoten = $_POST['hoten'];
        $masv = $_POST['masv'];
        $diem = $_POST['diem'];
        $anh_sinhvien = ""; // Khởi tạo biến để lưu đường dẫn ảnh
        $upload_method = $_POST['upload_method'];

        if ($upload_method == 'local' && !empty($_FILES["anh_sinhvien_local"]["name"])) {
            $target_dir = "uploads/"; // Thư mục lưu trữ ảnh (cần tạo thư mục này nếu chưa có)
            $target_file = $target_dir . basename($_FILES["anh_sinhvien_local"]["name"]);
            $uploadOk = 1;
            $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

            // Kiểm tra xem có phải là ảnh thật hay không
            $check = getimagesize($_FILES["anh_sinhvien_local"]["tmp_name"]);
            if($check !== false) {
                $uploadOk = 1;
            } else {
                echo "File không phải là ảnh.";
                $uploadOk = 0;
            }

            // Kiểm tra nếu file đã tồn tại
            if (file_exists($target_file)) {
                echo "Xin lỗi, file đã tồn tại.";
                $uploadOk = 0;
            }

            // Kiểm tra kích thước file (ví dụ giới hạn 5MB)
            if ($_FILES["anh_sinhvien_local"]["size"] > 5000000) {
                echo "Xin lỗi, file quá lớn.";
                $uploadOk = 0;
            }

            // Cho phép một số định dạng file nhất định
            if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) {
                echo "Xin lỗi, chỉ cho phép file JPG, JPEG, PNG & GIF.";
                $uploadOk = 0;
            }

            // Nếu mọi thứ đều ổn, thử tải file lên
            if ($uploadOk == 1) {
                if (move_uploaded_file($_FILES["anh_sinhvien_local"]["tmp_name"], $target_file)) {
                    $anh_sinhvien = $target_file;
                } else {
                    echo "Lỗi khi tải file lên.";
                }
            }
        } elseif ($upload_method == 'url' && !empty($_POST["anh_sinhvien_url"])) {
            $anh_sinhvien = filter_var($_POST["anh_sinhvien_url"], FILTER_SANITIZE_URL);
            if (!filter_var($anh_sinhvien, FILTER_VALIDATE_URL)) {
                echo "URL không hợp lệ.";
                $anh_sinhvien = ""; // Đặt thành rỗng nếu URL không hợp lệ
            }
            // Nếu URL hợp lệ, chúng ta sẽ lưu trực tiếp URL này vào cơ sở dữ liệu.
            // Bạn có thể thêm các kiểm tra khác nếu cần (ví dụ: kiểm tra xem URL có trỏ đến một ảnh không).
        }

        // Thêm dữ liệu sinh viên (bao gồm cả đường dẫn ảnh) vào cơ sở dữ liệu
        $sql = "INSERT INTO diem (masv, hoten, diem, anh_sinhvien) VALUES (:masv, :hoten, :diem, :anh_sinhvien)";
        $stmt = $conn->prepare($sql);
        $query = $stmt->execute([
            ':masv' => $masv,
            ':hoten' => $hoten,
            ':diem' => $diem,
            ':anh_sinhvien' => $anh_sinhvien
        ]);

        if($query){
            header("Location: index.php");
            exit;
        } else{
            echo "Thêm dữ liệu thất bại.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm sinh viên</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <form method="post" action="add_student.php" enctype="multipart/form-data">
            <table class="table table-inverse">
                <tbody>
                    <tr>
                        <td>Nhập họ tên</td>
                        <td><input type="text" name="hoten"></td>
                    </tr>
                    <tr>
                        <td>Nhập mã sinh viên</td>
                        <td><input type="text" name="masv"></td>
                    </tr>
                    <tr>
                        <td>Nhập điểm</td>
                        <td><input type="text" name="diem"></td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <label>Chọn phương thức tải ảnh:</label><br>
                            <input type="radio" name="upload_method" value="local" checked> Tải lên từ máy tính<br>
                            <input type="radio" name="upload_method" value="url"> Nhập URL từ internet<br>

                            <div id="local_upload_field">
                                <label for="anh_sinhvien_local">Chọn ảnh từ máy tính:</label>
                                <input type="file" name="anh_sinhvien_local" id="anh_sinhvien_local">
                            </div>

                            <div id="url_upload_field" style="display:none;">
                                <label for="anh_sinhvien_url">Nhập URL của ảnh:</label>
                                <input type="text" name="anh_sinhvien_url" id="anh_sinhvien_url">
                            </div>

                            <script>
                                const localUpload = document.getElementById('local_upload_field');
                                const urlUpload = document.getElementById('url_upload_field');
                                const uploadMethod = document.querySelectorAll('input[name="upload_method"]');

                                uploadMethod.forEach(method => {
                                    method.addEventListener('change', function() {
                                        if (this.value === 'local') {
                                            localUpload.style.display = 'block';
                                            urlUpload.style.display = 'none';
                                        } else if (this.value === 'url') {
                                            localUpload.style.display = 'none';
                                            urlUpload.style.display = 'block';
                                        }
                                    });
                                });
                            </script>
                        </td>
                    </tr>
                </tbody>
            </table>
            <button type="submit" name="submit" value="submit" class="btn btn-primary">LƯU</button>
        </form>
    </div>
</body>
</html>