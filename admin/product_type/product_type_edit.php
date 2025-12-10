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
    if(!isset($_GET['product_type_id']) || $_GET['product_type_id'] == NULL){
        echo "<script>window.location = 'product_type_list.php'</script>";
    }
    else{
        $type_id = $_GET['product_type_id'];
    }
    $sql = "SELECT * FROM product_type WHERE product_type_id = ?";
    $params = [$type_id];
    $result_type = $database->query($sql, $params)->fetch_assoc();
    if($result_type == NULL){
        echo "<script>window.location = 'product_type_list.php'</script>";
    }


    if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_type_name']) ) {
        $cartegory_id = $_POST['cartegory_id']; 
        $type_name = $_POST['product_type_name'];
        if(empty($cartegory_id) || empty($type_name)){
            $_SESSION['error'] = 'Tên loại sản phẩm không được để trống';
            header("Location: product_type_edit.php?product_type_id=$type_id");
            exit();
        }  
        $sql = "UPDATE product_type SET cartegory_id = ?, product_type_name = ? WHERE product_type_id = ?";
        $params = [$cartegory_id, $type_name, $type_id];
        $result = $database->execute($sql, $params);
        if($result){
            $_SESSION['success'] = 'Sửa loại sản phẩm thành công';
        } else {
            $_SESSION['error'] = 'Sửa loại sản phẩm thất bại';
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
        padding: 5px;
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
                            $show_cartegory = $database->query("SELECT * FROM cartegory");
                            if($show_cartegory){
                                while($result = $show_cartegory->fetch_assoc()){
                        ?>

                        <option 
                        <?php 
                            if($result_type['cartegory_id'] == $result['cartegory_id'] ){
                                echo 'selected';
                            }
                        ?>
                             value="<?php echo $result['cartegory_id'] ?>"><?php echo $result['cartegory_name'] ?>
                        </option>

                        <?php
                        }
                            }
                        ?>
                    </select>
                    <input type="text" name="product_type_name" placeholder="Nhập tên loại đồ uống" 
                    value="<?php echo $result_type['product_type_name'] ?>">
                    <button type="submit" class="btn btn-primary">Sửa</button>
                </form>
            </div>
        </div>
    </section>
</body>
</html>