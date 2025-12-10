<?php
    session_start();

    include '../database.php';
    $database = new Database();
    if(!isset($_GET['cartegory_id']) || $_GET['cartegory_id'] == NULL){
        echo "<script>window.location = 'cartegory_list.php'</script>";
    }
    else{
        $id = $_GET['cartegory_id'];
    }
    $sql = "DELETE FROM cartegory WHERE cartegory_id = ?";
    $params = [$id];
    $result = $database->execute($sql, $params);
    if($result){
        $_SESSION['success'] = "Xóa danh mục thành công";
        header("Location: cartegory_list.php");
        exit();
    } else {
        $_SESSION['error'] = "Xóa danh mục thất bại";
        header("Location: cartegory_list.php");
        exit();
    }
?>