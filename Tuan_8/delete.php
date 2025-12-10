<?php
    include('connect.php');
    
    $ID = $_GET['ID'];
    $sql1 = "DELETE FROM diem WHERE stt = :id";
    $stmt = $conn->prepare($sql1);
    $query = $stmt->execute([':id' => $ID]);

    if ($query) {
        header("Location: index.php");
        exit;
    } else {
        echo "Xóa thất bại.";
    }
?>