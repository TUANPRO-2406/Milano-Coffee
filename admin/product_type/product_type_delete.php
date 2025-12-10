<?php
    session_start();

    include '../database.php';
    $database = new Database();

    if(isset($_GET['product_type_id'])){
        $id = $_GET['product_type_id'];
        $sql = "DELETE FROM product_type WHERE product_type_id = ?";
        $params = [$id];
        $result = $database->execute($sql, $params);
        if($result){
            $_SESSION['success'] = 'Xóa loại sản phẩm thành công';
        } else {
            $_SESSION['error'] = 'Xóa loại sản phẩm thất bại';
        }
    }
    else{
        echo "<script>window.location = 'product_type_list.php'</script>";
    }
    header('Location: product_type_list.php');
    $database->close();
    exit();
?>
