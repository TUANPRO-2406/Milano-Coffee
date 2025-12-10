<?php
    session_start();
    include'../database.php';

    $database = new Database();
    if(!isset($_GET['product_id']) || $_GET['product_id'] == NULL){
        echo "<script>window.location = 'product_list.php'</script>";
    }
    else{
        $product_id = $_GET['product_id'];

        $sql = "DELETE FROM product_size WHERE product_id = ?";
        $params = array($product_id);
        $delete_product_size = $database->execute($sql, $params);

        if($delete_product_size){
            $sql = "DELETE FROM product WHERE product_id = ?";
            $params = array($product_id);
            $delete_product = $database->execute($sql, $params);
            if($delete_product){
                $_SESSION['success'] = "Xóa sản phẩm thành công!";
            } else {
                $_SESSION['error'] = "Xóa sản phẩm không thành công!";
            }
        } else {
            $_SESSION['error'] = "Xóa sản phẩm không thành công!";
        }
    }
    $database->close();
    header('Location: product_list.php');
    exit();
?>