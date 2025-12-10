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
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cartegory_name'])) {
        if(empty($_POST['cartegory_name'])){
            $_SESSION['error'] = 'Tên danh mục không được để trống';
            header("Location: cartegory_add.php");
            exit();
        }
        $cartegory_name = $_POST['cartegory_name'];
        $sql = "INSERT INTO cartegory (cartegory_name) VALUES (?)";
        $params = [$cartegory_name];
        $result = $database->execute($sql, $params);

        if($result){
            $_SESSION['success'] = 'Thêm danh mục thành công';
        } else {
            $_SESSION['error'] = 'Thêm danh mục thất bại';
        }

        header("Location: cartegory_list.php");
        exit();

    } 
?>


<div class="admin-content-right">
            <div class="admin-content-right-cartegory_add">
                <h1>Thêm danh mục</h1>
                <form action="" method="POST">
                    <input type="text" name="cartegory_name" placeholder="Nhập tên danh mục">
                    <button type="submit" class="btn btn-primary">Thêm</button>
                </form>
            </div>
        </div>
    </section>
</body>
</html>