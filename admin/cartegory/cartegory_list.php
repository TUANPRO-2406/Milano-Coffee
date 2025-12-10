<?php
    include '../header.php';
    include '../slider.php';
    include '../database.php';
?>
<?php
    session_start(); // Cũng cần dòng này ở đây

    if (isset($_SESSION['success'])) {
        echo "<script>alert('{$_SESSION['success']}');</script>";
        unset($_SESSION['success']);
    }

    if (isset($_SESSION['error'])) {
        echo "<script>alert('{$_SESSION['error']}');</script>";
        unset($_SESSION['error']);
    }
?>

<?php
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
?>

<?php
    $database = new Database();
    $sql = "SELECT * FROM cartegory ORDER BY cartegory_id DESC";
    $show_cartegory = $database->query($sql);
    $database->close();
?>

<div class="admin-content-right">
            <div class="admin-content-right-cartegory-list">
                <h1>Danh sách danh mục</h1>
                <table>
                    <tr>
                        <th>Số thứ tự</th>
                        <th>ID</th>
                        <th>Danh mục</th>
                        <th>Tùy biến</th>
                    </tr>
                    <?php
                        if($show_cartegory){
                            $i = 0;
                            while($result = $show_cartegory->fetch_assoc()){
                                $i++;
                        
                    ?>
                    <tr>
                        <td><?php echo $i ?></td>
                        <td><?php echo $result['cartegory_id'] ?></td>
                        <td><?php echo $result['cartegory_name'] ?></td>
                        <td><a href="cartegory_edit.php?cartegory_id=<?php echo $result['cartegory_id'] ?>">Sửa</a> | 
                            <a href="cartegory_delete.php?cartegory_id=<?php echo $result['cartegory_id'] ?> ?>">Xóa</a>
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

