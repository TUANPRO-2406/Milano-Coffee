<?php
    include '../admin/database.php';
    $database = new Database();

    if (!isset($_GET['product_id'])) {
        header("Location: cartegory.php");
        exit();
    }

    $product_id = $_GET['product_id'];

    // Lấy thông tin chi tiết sản phẩm
    $sql = "SELECT p.*, ps.price, s.size_name
            FROM product p
            JOIN product_size ps ON p.product_id = ps.product_id
            JOIN size s ON ps.size_id = s.size_id
            WHERE p.product_id = ?";
    $params = [$product_id];
    $result = $database->query($sql, $params);

    $product = [];
    $sizes = [];

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $product['product_name'] = $row['product_name'];
            $product['description'] = $row['description'];
            $product['product_image'] = $row['product_image'];
            $sizes[] = ['size_name' => $row['size_name'], 'price' => $row['price']];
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
    <!-- -----------------------------PRODUCT---------- -->
    <section class="product">
        <div class="container">
            <div class="product-top row">
                <p><a href="home.php">Trang chủ</a></p> <span>&#10140;</span> <p><a href="cartegory.php">Thực đơn</a></p><span>&#10140;</span><p>Cà phê</p> <span>&#10140;</span><p>Bạc xỉu</p>            
            </div>

            <div class="product-content">

                <div class="product-content-left">
                    <img src="/milano_cafe/uploads/<?php echo htmlspecialchars($product['product_image']); ?>" alt="">
                </div>

                <div class="product-content-right">
                    <div class="product-content-right-product-name">
                        <h1><?php echo $product['product_name']; ?></h1>
                    </div>
                    <div class="product-content-right-product-price">
                        <?php foreach ($sizes as $size): ?>
                            <p><?php echo $size['size_name']; ?> <?php echo number_format($size['price']); ?><sup>đ</sup></p>
                        <?php endforeach; ?>
                    </div>
                    <div class="product-content-right-product-size">
                        <p style="font-weight:bold;">Size:</p>
                        <div class="size">
                            <?php foreach ($sizes as $size): ?>
                                <span><?php echo $size['size_name']; ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="product-content-right-product-quantity">
                        <p style="font-weight:bold;">Số lượng:</p>
                        <input type="number" min = 0 value="1" id="quantity-input">
                    </div>
                    <p style="color: red;" id="">Vui lòng chọn size</p>
                    <div class="product-content-right-product-button">
                        <button><i class="bi bi-wallet"></i><p>Mua hàng</p></button>
                        <button><i class="bi bi-cart"></i><a href="cart.php?product_id=<?php echo $product_id ?>"><p>Thêm vào giỏ hàng</p></a></button>
                    </div>
                    <div class="product-content-right-bottom">
                        <div class="product-content-right-bottom-top">
                            <i class="bi bi-caret-down-fill"></i>
                        </div>
                        <p><?php echo $product['description']; ?></p>
                    </div>
                </div> 
            </div>
        </div>
    </section>

    <!-- ----------- FOOTER --------------------- -->
    <footer>
        <p>&copy; 2025 Milano Cafe. Tất cả các quyền được bảo lưu.</p>
    </footer>

    <script src="cartegory.js"></script>
    <script src="product.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const sizeOptions = document.querySelectorAll(".size-option");
            const warning = document.getElementById("size-warning");

            sizeOptions.forEach(function (size) {
                size.addEventListener("click", function () {
                    // Khi ấn vào một size, ẩn dòng cảnh báo
                    warning.style.display = "none";

                    // Thêm class để đánh dấu size đang được chọn (tuỳ chọn)
                    sizeOptions.forEach(s => s.classList.remove("selected"));
                    size.classList.add("selected");
                });
            });
        });
    </script>


</body>
</html>