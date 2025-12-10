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
    if(!isset($_GET['cartegory_id']) || $_GET['cartegory_id'] == NULL){
        echo "<script>window.location = 'cartegory_list.php'</script>";
    }
    else{
        $id = $_GET['cartegory_id'];
    }
    $sql = "SELECT * FROM cartegory WHERE cartegory_id = ?";
    $params = [$id];
    $cartegory = $database->query($sql, $params);
    if($cartegory){
        $result = $cartegory->fetch_assoc();
    }
?>

<?php
    if($_SERVER['REQUEST_METHOD'] == 'POST') {
        $cartegory_name = $_POST['cartegory_name'];
        if(empty($cartegory_name)){
            $_SESSION['error'] = 'Tên danh mục không được để trống';
            header("Location: cartegory_edit.php?cartegory_id=$id");
            exit();
        }

        $sql = "UPDATE cartegory SET cartegory_name = ? WHERE cartegory_id = ?";
        $params = [$cartegory_name, $id];
        $result = $database->execute($sql, $params);
        if($result){
            $_SESSION['success'] = 'Sửa danh mục thành công';
            header("Location: cartegory_list.php");
            exit();
        } else {
            $_SESSION['error'] = 'Sửa danh mục thất bại';
            header("Location: cartegory_edit.php?cartegory_id=$id");
            exit();
        }
    }   
?>

<div class="admin-content-right">
            <div class="admin-content-right-cartegory_add">
                <h1>Thêm danh mục</h1>
                <form action="" method="POST">
                    <input type="text" name="cartegory_name" placeholder="Nhập tên danh mục" 
                    value="<?php echo $result['cartegory_name'] ?>">
                    <button type="submit" class="btn btn-primary">Sửa</button>
                </form>
            </div>
        </div>
    </section>
</body>
</html>