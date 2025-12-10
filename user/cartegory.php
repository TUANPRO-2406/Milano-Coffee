<?php
    include '../admin/database.php';

    $database = new Database();

    $sql = "SELECT * FROM cartegory";
    $cartegories = $database->query($sql);

    $cartegory_id = isset($_GET['cartegory_id']) ? (int)$_GET['cartegory_id'] : 0;

    $sql = "SELECT product.*, product_type.cartegory_id, price, size_name 
        FROM product
        INNER JOIN product_type ON product.product_type_id = product_type.product_type_id
        INNER JOIN product_size ON product.product_id = product_size.product_id
        INNER JOIN size ON product_size.size_id = size.size_id
        WHERE product_type.cartegory_id = ?";

    $params = [$cartegory_id];
    $products = $database->query($sql, $params);

    $breadcrumb_name = ""; // Mặc định rỗng

    if (isset($_GET['cartegory_id'])) {
        $id = $_GET['cartegory_id'];
        $sql = "SELECT cartegory_name FROM cartegory WHERE cartegory_id = ?";
        $result = $database->query($sql, [$id]);
        if ($result && $row = $result->fetch_assoc()) {
            $breadcrumb_name = $row['cartegory_name'];
        }
    } else if (isset($_GET['product_type_id'])) {
        $id = $_GET['product_type_id'];
        $sql = "SELECT product_type_name FROM product_type WHERE product_type_id = ?";
        $result = $database->query($sql, [$id]);
        if ($result && $row = $result->fetch_assoc()) {
            $breadcrumb_name = $row['product_type_name'];
        }
    }

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Milano Cafe - Trang Chủ</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="/milano_cafe/css/home.css">
    <link rel="stylesheet" href="/milano_cafe/css/cartegory.css">
</head>
<body>
    <header>
        <div class="logo">
            <img src="/milano_cafe/images/logo.jpg" alt="Milano Cafe">
        </div>
        <nav class="menu">
            <ul>
                <li><a href="home.php">Trang Chủ</a></li>
                <li><a href="cartegory.php">Thực Đơn</a></li>
                <li><a href="#order">Đặt Hàng</a></li>
                <li><a href="#service">Dịch Vụ</a></li>
            </ul>
        </nav>
        <div class="others">
            <div class="search-box">
                <input type="text" placeholder="Tìm kiếm...">
                <i class="bi bi-search"></i>
            </div>
            <li><a href="#" class="bi bi-person"></a></li>
            <li><a href="#" class="bi bi-cart"></a></li>
        </div>
    </header>
    <!-- --------CARTEGORY---------- -->

    <section class="cartegory">
        <div class="container">
            <div class="cartegory-top row">
                <p><a href="home.php">Trang chủ</a></p> <span>&#10140;</span> <p><a href="cartegory.php">Thực đơn</a></p><span>&#10140;</span><p><?php echo htmlspecialchars($breadcrumb_name); ?></p>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="cartegory-left">
                    <ul>
                        <?php
                            if ($cartegories) {
                                while ($get_cart = $cartegories->fetch_assoc()) {
                        ?>
                        <li class="cartegory-left-li">
                            <a href="cartegory.php?cartegory_id=<?php echo $get_cart['cartegory_id']; ?>"><?php echo $get_cart['cartegory_name']; ?></a>
                            <ul>
                                <?php
                                    $cartegory_id = $get_cart['cartegory_id'];
                                    $sql = "SELECT * FROM product_type WHERE cartegory_id = $cartegory_id";
                                    $types = $database->query($sql);

                                    if ($types) {
                                        while ($get_type = $types->fetch_assoc()) {
                                ?>

                                <li><a href="cartegory.php?product_type_id=<?php echo $get_type['product_type_id']; ?>"> 
                                    <?php echo $get_type['product_type_name']; ?>
                                </a></li>
                                <?php
                                        }
                                    }
                                ?>
                            </ul>
                        </li>
                        <?php
                                }
                            }   
                        ?>
                    </ul> 
                </div>
                <div class="cartegory-right row">
                    <div class="cartegory-right-top-item">
                        <h2><?php echo htmlspecialchars($breadcrumb_name); ?></h2>
                        <!-- <p>Thưởng thức những ly cà phê thơm ngon nhất tại Milano Cafe.</p> -->
                    </div>
                    <div class="cartegory-right-top-item">
                        <select name="" id="">
                            <option value="">Sắp xếp</option>
                            <option value="">Giá thấp đến cao</option>
                            <option value="">Giá cao đến thấp</option>
                        </select>
                    </div>

                    <div class="cartegory-right-content row">
                        <?php if ($products && $products->num_rows > 0): ?>
                            <?php while ($row = $products->fetch_assoc()): ?>
                                <div class="cartegory-right-content-item">
                                    <a href="product.php?product_id=<?php echo $row['product_id']; ?>">
                                        <img src="/milano_cafe/uploads/<?php echo htmlspecialchars($row['product_image']); ?>" alt="">
                                    </a>
                                    
                                    <h1><?php echo htmlspecialchars($row['product_name']); ?></h1>
                                    <p>
                                        <?php echo htmlspecialchars($row['size_name']); ?> 
                                        <?php echo number_format($row['price']); ?><sup>đ</sup>
                                    </p>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p>Không có sản phẩm nào trong danh mục này.</p>
                        <?php endif; ?>
                    </div>

                    <div class="cartegory-right-bottom row">
                        <div class="cartegory-right-bottom-items">
                            <p>Hiển thị 2<span>|</span> 4 sản phẩm</p>
                        </div>
                        <div class="cartegory-right-bottom-items">
                            <p><span>&laquo;</span>1 2 3<span>&raquo;</span>Trang cuối</p>
                        </div>    
                    </div>

                </div>   
            </div>
        </div>
    </section>

<!-- ----------- FOOTER --------------------- -->
    <footer>
        <p>&copy; 2025 Milano Cafe. Tất cả các quyền được bảo lưu.</p>
    </footer>

    <!-- <script src="/milano_cafe/js/cartegory.js"></script> -->

</body>
</html>
