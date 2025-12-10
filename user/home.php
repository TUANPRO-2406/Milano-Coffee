<?php
    include '../admin/database.php';

    $database = new Database();
    $sql = "SELECT best_seller.*, product_name, description, product_image 
    FROM best_seller INNER JOIN product ON best_seller.product_id = product.product_id";
    $best_seller = $database->query($sql);
?>


<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Milano Cafe - Trang Chủ</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/milano_cafe/css/home.css">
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
                <li><a href="cart.php">Đặt Hàng</a></li>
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

    <section class="hero">
        <!-- Image slider start -->
        <div class="slideshow">
            <div class="slides">
                <!-- Radio button start -->
                <input type="radio" name="radio-btn" id="radio1">
                <input type="radio" name="radio-btn" id="radio2">
                <input type="radio" name="radio-btn" id="radio3">
                <input type="radio" name="radio-btn" id="radio4">
                <!-- Radio button end -->
                <!-- Slides images start -->
                <div class="slide first">
                    <img src="/milano_cafe/images/slide1.jpg" alt="Slide 1">
                </div>
                <div class="slide">
                    <img src="/milano_cafe/images/slide2.jpg" alt="Slide 2">
                </div>
                <div class="slide">
                    <img src="/milano_cafe/images/slide3.jpg" alt="Slide 3">
                </div>
                <div class="slide">
                    <img src="/milano_cafe/images/slide4.jpg" alt="Slide 4">
                </div>
                <!-- Slides images end -->
                <!-- Navigation start -->
                    <div class="navigation-auto">
                        <div class="auto-btn1"></div>
                        <div class="auto-btn2"></div>
                        <div class="auto-btn3"></div>
                        <div class="auto-btn4"></div>
                    </div>
                <!-- Navigation end --> 
            </div>
            <!-- Manual navigation start -->
                <div class="navigation-manual">
                    <label for="radio1" class="manual-btn"></label>
                    <label for="radio2" class="manual-btn"></label>
                    <label for="radio3" class="manual-btn"></label>
                    <label for="radio4" class="manual-btn"></label>
                </div>
            <!-- Manual navigation end -->
        </div>
        <!-- Image slider end -->

        <div class="hero-content">
            <h1>CHÀO MỪNG ĐẾN VỚI MILANO CAFE</h1>
            <p>Trải nghiệm hương vị đậm đà trong không gian trẻ trung, năng động!</p>
            <a href="product.php" class="btn">Mua Ngay</a>
            <a href="cartegory.php" class="btn">Xem Thực Đơn</a>
        </div>
    </section>

    <!-- <section id="menu" class="section">
        <h2>Thực Đơn Nổi Bật</h2>
        <h3>Best seller</h3>
        <div class="menu-items">
            <div class="item">
                <img src="/milano_cafe/images/cafe_sua_chocolate.jpg" alt="cafe sữa chocolate">
                <h3>Cafe sữa Chocolate</h3>
                <p>Vị đắng nhẹ hòa quyện cùng lớp bọt sữa mềm mịn.</p>
            </div>
            <div class="item">
                <img src="/milano_cafe/images/matcha_latte.jpg" alt="Matcha Latte">
                <h3>Matcha Latte</h3>
                <p>Vị ngọt thanh của trà xanh kết hợp với sữa tươi thơm béo.</p>
            </div>
            <div class="item">
                <img src="/milano_cafe/images/Cam_dua_hau.jpg" alt="Trà dưa hấu">
                <h3>Trà cam dưa hấu</h3>
                <p>Vị ngọt mát của dưa hấu, cam hòa quyện cùng trà xanh.</p>
        </div>
    </section> -->
    <section id="menu" class="section">
        <h2>Thực Đơn Nổi Bật</h2>
        <h3>Best seller</h3>
        <div class="menu-items">
            <?php while($row = $best_seller->fetch_assoc()): ?>
            <div class="item">
                <img src="/milano_cafe/uploads/<?php echo htmlspecialchars($row['product_image']) ?>" alt="<?php echo htmlspecialchars($row['product_name']) ?>">
                <h3><?php echo $row['product_name'] ?></h3>
                <p><?php echo $row['description'] ?></p>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

    <section id="service" class="section">
        <h2>Dịch Vụ</h2>
        <p>Phục vụ tận tình, giao hàng nhanh chóng.</p>
    </section>

    <section id="contact" class="section">
        <h2>Liên Hệ</h2>
        <p>Địa chỉ: 123 Đường Milano, Quận 1, TP.HCM</p>
        <p>Số điện thoại: 0123 456 789</p>
    </section>

    <footer>
        <p>&copy; 2025 Milano Cafe. Tất cả các quyền được bảo lưu.</p>
    </footer>
    <script type="text/javascript">
        var counter = 1;
        setInterval(function() {
            document.getElementById('radio' + counter).checked = true;
            counter++;
            if (counter > 4) {
                counter = 1;
            }
        }, 5000);
    </script>
</body>
</html>
