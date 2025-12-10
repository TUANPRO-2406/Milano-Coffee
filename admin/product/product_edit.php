<?php
    session_start();
    if(isset($_SESSION['error'])) {
        echo "<script>alert('{$_SESSION['error']}');</script>";
        unset($_SESSION['error']);
    }

    include '../header.php';
    include '../slider.php';
    include '../database.php';
?>
<?php
    $database = new Database();
    if(!isset($_GET['product_id']) || $_GET['product_id'] == NULL){
        echo "<script>window.location = 'product_list.php'</script>";
    }
    else{
        $product_id = $_GET['product_id'];
    }
    $sql = "SELECT product.*, size_name, product_type_name, price, size.size_id
            FROM product INNER JOIN product_size ON product.product_id = product_size.product_id
            INNER JOIN size ON product_size.size_id = size.size_id
            INNER JOIN product_type ON product.product_type_id = product_type.product_type_id
            WHERE product.product_id = ?";
    $params = [$product_id];
    $result_prod = $database->query($sql, $params)->fetch_assoc();
    if($result_prod == NULL){
        echo "<script>window.location = 'product_list.php'</script>";
    }
?>
<?php
    if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_prize']) && isset($_POST['desc']) && isset($_POST['product_type_id'])) {
        $product_type_id = $_POST['product_type_id'];
        $product_name = $_POST['product_name'];
        $size_id = $_POST['size_id'];
        $product_prize = $_POST['product_prize'];
        $description = $_POST['desc'];

        $product_image = $result_prod['product_image']; // dùng ảnh cũ mặc định
        if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
            if (!in_array($_FILES['product_image']['type'], $allowed_types)) {
                $_SESSION['error'] = "Chỉ cho phép upload ảnh JPG, JPEG, PNG hoặc GIF.";
                header('Location: product_edit.php?product_id=' . $product_id);
                exit();
            }

            $product_image = $_FILES['product_image']['name'];
        }

        if (!is_numeric($product_prize)) {
            $_SESSION['error'] = "Giá sản phẩm phải là số.";
            header('Location: product_edit.php?product_id='.$product_id);
            exit();
        }


        $sql = "UPDATE product SET product_type_id = ?, product_name = ?, description = ?, product_image = ? WHERE product_id = ?";
        $params = array($product_type_id, $product_name, $description, $product_image, $product_id);
        $update_product = $database->execute($sql, $params);

        if($update_product){
            $sql = "UPDATE product_size SET size_id = ?, price = ? WHERE product_id = ?";
            $params = array($size_id, $product_prize, $product_id);
            $update_product_size = $database->execute($sql, $params);
            
            if (!$update_product_size) {
                $_SESSION['error'] = "Lỗi khi cập nhật size đồ uống.";
                header('Location: product_edit.php?product_id='.$product_id);
                exit();
            }

        } else {
            $_SESSION['error'] = "Lỗi khi cập nhật sản phẩm.";
            header('Location: product_edit.php?product_id='.$product_id);
            exit();
        }

        if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
            $target_dir = "/milano_cafe/uploads/";
            $filename = basename($_FILES["product_image"]["name"]);
            $target_file = $target_dir . $filename;

            if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
                // Cập nhật tên file vào CSDL
                // Không cần làm gì ở đây vì đã cập nhật ở trên
            } else {
                echo "Lỗi khi upload ảnh.";
            }
        }

        header('Location: product_list.php');
        exit();
    }
?>
<div class="admin-content-right">
            <div class="admin-content-right-product_add">
                <h1>Sửa Đồ uống</h1>
                <form action="" method="POST" enctype="multipart/form-data">
                    <label for="">Nhập tên sản phẩm <span style="color:red">*</span></label>
                    <input required name="product_name" type="text" 
                    value="<?php echo $result_prod['product_name'] ?>">
                    <label for="">Chọn Loại đồ uống <span style="color:red">*</span></label>
                    <select name="product_type_id" id="">
                        <option value="#">-- Chọn --</option>
                        <?php
                            $sql = "SELECT * FROM product_type";
                            $show_type = $database->query($sql);
                            if($show_type){
                                while($result = $show_type->fetch_assoc()){
                        ?>
                        <option
                            <?php
                                if($result_prod['product_type_id'] == $result['product_type_id']){
                                    echo 'selected';
                                }
                            ?>
                            value="<?php echo $result['product_type_id'] ?>"><?php echo $result['product_type_name'] ?>
                        </option>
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
                        <option
                            <?php
                                if($result_prod['size_id'] == $size['size_id']){
                                    echo 'selected';
                                }
                            ?>
                            value="<?php echo $size['size_id'] ?>"><?php echo $size['size_name'] ?>
                        </option>
                        <?php
                                }
                            }
                        ?>
                    </select>
                    <label for="">Nhập giá sản phẩm <span style="color:red">*</span></label>
                    <input required name="product_prize" type="text"
                    value ="<?php echo $result_prod['price'] ?>">
                    <label for="">Mô tả sản phẩm <span style="color:red">*</span></label>
                    <textarea required name="desc" id="" cols="30" rows="10"><?php echo $result_prod['description'] ?></textarea>
                    <label for="">Ảnh sản phẩm <span style="color:red">*</span></label>
                    <input type="file" name="product_image" id="">
                    <img src="/milano_cafe/uploads/<?php echo $result_prod['product_image'] ?>" alt="" width="100px">
                    <button type="submit" class="btn btn-primary">Cập nhật</button>
                </form>
            </div>
        </div>
    </section>
</body>
</html>

