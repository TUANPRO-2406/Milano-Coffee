<?php
    session_start();
    if(isset($_SESSION['success'])) {
        echo "<script>alert('{$_SESSION['success']}');</script>";
        unset($_SESSION['success']);
    }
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
    $sql = "SELECT 
    product.product_id,
    product_type_name,
    product_name,
    size_name,
    price,
    description,
    product_image 
    FROM product
    INNER JOIN product_type ON product.product_type_id = product_type.product_type_id
    INNER JOIN product_size ON product.product_id = product_size.product_id
    INNER JOIN size ON product_size.size_id = size.size_id
    GROUP BY product.product_id, product_name";
    $products = $database->query($sql);
    $database->close();
?>
<style>
    .admin-content-right-product-list table{
        width: 100%;
        text-align: center;
        margin-top: 20px;
    }
</style>
<div class="admin-content-right">
    <div class="admin-content-right-product-list">
        <h1>Danh sách Đồ uống</h1>
        <table>
            <tr>
                <th>STT</th>
                <th>ID</th>
                <th>Loại Đồ uống</th>
                <th>Tên Đồ uống</th>
                <th>Size</th>
                <th>Giá</th>
                <th>Mô tả</th>
                <th>Hình ảnh</th>
                <th>Thao tác</th>
            </tr>
            <?php
                if($products){
                    $i = 0;
                    while($result = $products->fetch_assoc()){
                        $i++;
            ?>
            <tr>
                <td><?php echo $i ?></td>
                <td><?php echo $result['product_id'] ?></td>
                <td><?php echo $result['product_type_name'] ?></td>
                <td><?php echo $result['product_name'] ?></td>
                <td><?php echo $result['size_name'] ?></td>
                <td><?php echo $result['price'] ?><sup>đ</sup></td>
                <td><?php echo $result['description'] ?></td>
                <td>
                    <?php
                        if (!empty($result['product_image'])) {
                            echo "<img src='/milano_cafe/uploads/" . htmlspecialchars($result['product_image']) . "' alt='Ảnh sản phẩm' width='80'>";
                        } else {
                            echo "Không có ảnh";
                        }
                    ?>
                </td>
                <td>
                    <a href="product_edit.php?product_id=<?php echo $result['product_id'] ?>">Sửa</a> |
                    <a href="product_delete.php?product_id=<?php echo $result['product_id'] ?>">Xóa</a>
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

