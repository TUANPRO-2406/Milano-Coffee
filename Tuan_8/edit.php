<?php
include('connect.php');

if (isset($_GET['ID'])) {
    $ID = $_GET['ID'];
    $sql1 = "SELECT * FROM diem WHERE stt = :id";
    $stmt = $conn->prepare($sql1);
    $stmt->execute([':id' => $ID]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!empty($_POST['submit'])){
        if(isset($_POST['hoten']) && isset($_POST['masv']) && isset($_POST['diem'])){
            $hoten = $_POST['hoten'];
            $masv = $_POST['masv'];
            $diem = $_POST['diem'];
            $anh_sinhvien_moi = ""; // Biến để lưu đường dẫn ảnh mới
            $upload_method = $_POST['upload_method'];

            if ($upload_method == 'local' && !empty($_FILES["anh_sinhvien_local"]["name"])) {
                $target_dir = "uploads/";
                $target_file = $target_dir . basename($_FILES["anh_sinhvien_local"]["name"]);
                $uploadOk = 1;
                $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

                $check = getimagesize($_FILES["anh_sinhvien_local"]["tmp_name"]);
                if($check !== false) {
                    $uploadOk = 1;
                } else {
                    echo "File không phải là ảnh.";
                    $uploadOk = 0;
                }

                if (file_exists($target_file)) {
                    echo "Xin lỗi, file đã tồn tại.";
                    $uploadOk = 0;
                }

                if ($_FILES["anh_sinhvien_local"]["size"] > 5000000) {
                    echo "Xin lỗi, file quá lớn.";
                    $uploadOk = 0;
                }

                if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) {
                    echo "Xin lỗi, chỉ cho phép file JPG, JPEG, PNG & GIF.";
                    $uploadOk = 0;
                }

                if ($uploadOk == 1) {
                    if (move_uploaded_file($_FILES["anh_sinhvien_local"]["tmp_name"], $target_file)) {
                        $anh_sinhvien_moi = $target_file;
                        // Xóa ảnh cũ nếu muốn
                        // if (!empty($result['anh_sinhvien']) && strpos($result['anh_sinhvien'], 'http') === false && file_exists($result['anh_sinhvien'])) {
                        //     unlink($result['anh_sinhvien']);
                        // }
                    } else {
                        echo "Lỗi khi tải file lên.";
                    }
                }
            } elseif ($upload_method == 'url' && !empty($_POST["anh_sinhvien_url"])) {
                $anh_sinhvien_moi = filter_var($_POST["anh_sinhvien_url"], FILTER_SANITIZE_URL);
                if (!filter_var($anh_sinhvien_moi, FILTER_VALIDATE_URL)) {
                    echo "URL không hợp lệ.";
                } else {
                    // Không cần tải xuống, chỉ lưu URL
                    // Xóa ảnh cũ nếu muốn (nếu nó là file cục bộ)
                    // if (!empty($result['anh_sinhvien']) && strpos($result['anh_sinhvien'], 'http') === false && file_exists($result['anh_sinhvien'])) {
                    //     unlink($result['anh_sinhvien']);
                    // }
                }
            }

            // Nếu có ảnh mới (từ local hoặc URL), cập nhật trường ảnh
            if (!empty($anh_sinhvien_moi)) {
                $sql = "UPDATE diem SET hoten = :hoten, masv = :masv, diem = :diem, anh_sinhvien = :anh_sinhvien WHERE stt = :id";
                $stmt = $conn->prepare($sql);
                $query = $stmt->execute([
                    ':hoten' => $hoten,
                    ':masv' => $masv,
                    ':diem' => $diem,
                    ':anh_sinhvien' => $anh_sinhvien_moi,
                    ':id' => $ID
                ]);
            } else {
                // Nếu không có ảnh mới, chỉ cập nhật các trường khác
                $sql = "UPDATE diem SET hoten = :hoten, masv = :masv, diem = :diem WHERE stt = :id";
                $stmt = $conn->prepare($sql);
                $query = $stmt->execute([
                    ':hoten' => $hoten,
                    ':masv' => $masv,
                    ':diem' => $diem,
                    ':id' => $ID
                ]);
            }

            if($query) {
                header("Location: index.php");
                exit;
            } else {
                echo "Cập nhật thất bại, vui lòng thử lại!";
            }
        }
    }
} else {
    echo "Thiếu ID cần sửa!";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>SỬA THÔNG TIN SINH VIÊN</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <form method="post" enctype="multipart/form-data">
            <table class="table table-inverse">
                <tbody>
                    <tr>
                        <td>Nhập mã sinh viên</td>
                        <td><input type="text" name="masv" value="<?php echo htmlspecialchars($result['masv']) ?>"></td>
                    </tr>
                    <tr>
                        <td>Nhập họ tên</td>
                        <td><input type="text" name="hoten" value="<?php echo htmlspecialchars($result['hoten']) ?>"></td>
                    </tr>
                    <tr>
                        <td>Nhập điểm</td>
                        <td><input type="text" name="diem" value="<?php echo htmlspecialchars($result['diem']) ?>"></td>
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
                    <tr>
                        <td colspan="2">
                            <?php if (!empty($result['anh_sinhvien'])): ?>
                                <p>Ảnh hiện tại:</p>
                                <img src="<?php echo htmlspecialchars($result['anh_sinhvien']); ?>" alt="Ảnh hiện tại" width="100">
                            <?php endif; ?>
                        </td>
                    </tr>
                </tbody>
            </table>
            <button type="submit" name="submit" value="submit" class="btn btn-success">LƯU</button>
        </form>
    </div>
</body>
</html>