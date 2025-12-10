<?php
    session_start();
    if(isset($_SESSION['error'])) {
        echo "<script>alert('{$_SESSION['error']}');</script>";
        unset($_SESSION['error']);
    }

    include '../header.php';
    include '../slider.php';
    include '../database.php';

    $database = new Database();
    if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_prize']) && isset($_POST['desc']) && isset($_POST['product_type_id'])) {
        $product_type_id = $_POST['product_type_id'];
        $product_name = $_POST['product_name'];
        $size_id = $_POST['size_id'];
        $product_prize = $_POST['product_prize'];
        $description = $_POST['desc'];
        $product_image = $_FILES['product_image']['name'];

        if (!is_numeric($product_prize)) {
            $_SESSION['error'] = "Giá sản phẩm phải là số.";
            header('Location: product_add.php?product_id='.$product_id);
            exit();
        }

        $sql = "INSERT INTO product(product_type_id, product_name,description, product_image) VALUES(?, ?, ?, ?)";
        $params = array($product_type_id, $product_name, $description, $product_image);
        $insert_product = $database->execute($sql, $params);

        $sql = "SELECT product_id FROM product WHERE product_name = ?";
        $params = array($product_name);
        $getID = $database->query($sql, $params);

        if($getID && $row = $getID->fetch_assoc()) {
            $product_id = $row['product_id'];
            $sql = "INSERT INTO product_size (product_id, size_id, price) VALUES(?, ?, ?)";
            $params = array($product_id, $size_id, $product_prize);
            $insert_product_size = $database->execute($sql, $params);
        } else {
            $_SESSION['error'] = "Lỗi khi lấy ID sản phẩm.";
            header('Location: product_add.php');
            exit();
        }

        $product_image = "";

        if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
            $target_dir = "../../uploads/";
            $filename = basename($_FILES["product_image"]["name"]);
            $target_file = $target_dir . $filename;

            if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
                $product_image = $filename; // Lưu tên file vào CSDL
            } else {
                echo "Lỗi khi upload ảnh.";
            }
        }

        header('Location: product_list.php');
        $database->close();
        exit();
    }

?>

<div class="admin-content-right">
            <div class="admin-content-right-product_add">
                <h1>Thêm Đồ uống</h1>
                <form action="" method="POST" enctype="multipart/form-data">
                    <label for="">Nhập tên sản phẩm <span style="color:red">*</span></label>
                    <input required name="product_name" type="text">
                    <label for="">Chọn Loại đồ uống <span style="color:red">*</span></label>
                    <select name="product_type_id" id="">
                        <option value="#">-- Chọn --</option>
                        <?php
                            $sql = "SELECT * FROM product_type";
                            $show_type = $database->query($sql);
                            if($show_type){
                                while($result = $show_type->fetch_assoc()){
                        ?>
                        <option value="<?php echo $result['product_type_id'] ?>"><?php echo $result['product_type_name'] ?></option>
                        <?php
                        }
                            }
                        ?>
                    </select>
                    <label for="">Nhập size sản phẩm <span style="color:red">*</span></label>
                    <select name="size_id" id="">
                        <option value="#">-- Chọn --</option>
                        <?php
                            $sql = "SELECT * FROM size";
                            $show_size = $database->query($sql);
                            if($show_size){
                                while($size = $show_size->fetch_assoc()){
                        ?>
                        <option value="<?php echo $size['size_id'] ?>"><?php echo $size['size_name'] ?></option>
                        <?php
                                }
                            }
                        ?>
                    </select>
                    <label for="">Nhập giá sản phẩm <span style="color:red">*</span></label>
                    <input required name="product_prize" type="text">
                    <label for="">Mô tả sản phẩm <span style="color:red">*</span></label>
                    <textarea required name="desc" id="" cols="30" rows="10">
                    </textarea>
                    <label for="">Ảnh sản phẩm <span style="color:red">*</span></label>
                    <input required type="file" name="product_image" id="">
                    <button type="submit" class="btn btn-primary">Thêm</button>
                </form>
            </div>
        </div>
    </section>
</body>
</html>

