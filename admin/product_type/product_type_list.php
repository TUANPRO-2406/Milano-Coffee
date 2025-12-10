<?php
    session_start();

    if (isset($_SESSION['error'])) {
        echo "<script>alert('{$_SESSION['error']}');</script>";
        unset($_SESSION['error']);
    }
    if (isset($_SESSION['success'])) {
        echo "<script>alert('{$_SESSION['success']}');</script>";
        unset($_SESSION['success']);
    }

    include '../header.php';
    include '../slider.php';
    include '../database.php';
?>

<?php
    $database = new Database();
    $sql = "SELECT * FROM product_type INNER JOIN cartegory ON product_type.cartegory_id = cartegory.cartegory_id";
    $show_type = $database->query($sql); 
    $database->close();
?>

<div class="admin-content-right">
            <div class="admin-content-right-cartegory-list">
                <h1>Danh sách Loại sản phẩm</h1>
                <table>
                    <tr>
                        <th>Số thứ tự</th>
                        <th>ID</th>
                        <th>Danh mục</th>
                        <th>Loại sản phẩm</th>
                        <th>Tùy biến</th>
                    </tr>
                    <?php
                        if($show_type){
                            $i = 0;
                            while($result = $show_type->fetch_assoc()){
                                $i++;
                        
                    ?>
                    <tr>
                        <td><?php echo $i ?></td>
                        <td><?php echo $result['product_type_id'] ?></td>
                        <td><?php echo $result['cartegory_name'] ?></td>
                        <td><?php echo $result['product_type_name'] ?></td>
                        <td><a href="product_type_edit.php?product_type_id=<?php echo $result['product_type_id'] ?>">Sửa</a> | 
                            <a href="product_type_delete.php?product_type_id=<?php echo $result['product_type_id'] ?>">Xóa</a>
                        </td>
                    </tr>
                    <?php
                        }
                    }
                    ?>
                </table>
            </div>
        </div>
    </section>
</body>
</html>

