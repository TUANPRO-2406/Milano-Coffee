<?php
    session_start();
    if (isset($_SESSION['error'])) {
        echo "<script>alert('{$_SESSION['error']}');</script>";
        unset($_SESSION['error']);
    }

    include '../header.php';
    include '../slider.php';
    include '../database.php';
?>

<?php
    $database = new Database();
    
    if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cartegory_id']) && isset($_POST['product_type_name']) ){
        $cartegory_id = $_POST['cartegory_id'];
        $type_name = $_POST['product_type_name'];
        if(empty($cartegory_id) || empty($type_name)){
            $_SESSION['error'] = 'Tên loại sản phẩm không được để trống';
            header("Location: product_type_add.php");
            exit();
        }
        $sql = "INSERT INTO product_type (cartegory_id, product_type_name) VALUES (?, ?)";
        $params = [$cartegory_id, $type_name];
        $result = $database->execute($sql, $params);  
        if($result){
            $_SESSION['success'] = 'Thêm loại sản phẩm thành công';
        } else {
            $_SESSION['error'] = 'Thêm loại sản phẩm thất bại';
        }
        header("Location: product_type_list.php");
        $database->close();
        exit();
    }   
?>
<style>
    select{
        display: flex;
        width: 20%;
        margin:20px 0 0 12px;
        border-radius: 5px;
        border: 1px solid #ccc;
    }
    input, button{
        margin-left: 12px;
    }
</style>
<div class="admin-content-right">
            <div class="admin-content-right-cartegory_add">
                <h1>Thêm loại sản phẩm</h1>
                <form action="" method="POST">
                    <select name="cartegory_id" id="">
                        <option value="#">-- Chọn danh mục --</option>
                        <?php
                            $sql = "SELECT * FROM cartegory";
                            $show_cartegory = $database->query($sql);
                            if($show_cartegory){
                                while($result = $show_cartegory->fetch_assoc()){
                        ?>
                        <option value="<?php echo $result['cartegory_id'] ?>"><?php echo $result['cartegory_name'] ?></option>
                        <?php
                        }
                            }
                        ?>
                    </select>
                    <input required type="text" name="product_type_name" placeholder="Nhập tên loại đồ uống">
                    <button type="submit" class="btn btn-primary">Thêm</button>
                </form>
            </div>
        </div>
    </section>
</body>
</html>