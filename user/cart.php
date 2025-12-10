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
    <!-- -----------------------------CART---------- -->

    <section class="cart">
        <div class="container">
            <div class="cart-top-wrap">
                <div class="cart-top">
                    <div class="cart-top-cart cart-top-item">
                        <i class="bi bi-cart" ></i>
                    </div>
                    <div class="cart-top-address cart-top-item">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <div class="cart-top-payment cart-top-item">
                        <i class="bi bi-cash"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="cart-content row">
                <div class="cart-content-left">
                    <table>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Tên sản phẩm</th>
                            <th>Size</th>
                            <th>Đơn giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                            <th>Xóa</th>
                        </tr>
                        <tr>
                            <td><img src="images/bac_xiu.jpg" alt=""></td>
                            <td>Bạc xỉu</td>
                            <td>M</td>
                            <td><p>30.000<sup>đ</sup></p></td>
                            <td><input type="number" value="1" min="1"></td>
                            <td><p>30.000<sup>đ</sup></p></td>
                            <td><span>X</span></td>
                        </tr>
                        <tr>
                            <td><img src="images/ca-phe-sua-hat-de.png" alt=""></td>
                            <td>Cà phê sữa hạt dẻ</td>
                            <td>M</td>
                            <td><p>30.000<sup>đ</sup></p></td>
                            <td><input type="number" value="1" min="1"></td>
                            <td><p>30.000<sup>đ</sup></p></td>
                            <td><span>X</span></td>
                        </tr>
                    </table>
                </div>
                <div class="cart-content-right">
                    <table>
                        <tr>
                            <th colspan="2">TỔNG TIỀN GIỎ HÀNG</th>
                        </tr>
                        <tr>
                            <td>TỔNG SẢN PHẨM</td>
                            <td>2</td>
                        </tr>
                        <tr>
                            <td>TỔNG TIỀN HÀNG</td>
                            <td><p>30.000<sup>đ</sup></p></td>
                        </tr>
                        <tr>
                            <td>TẠM TÍNH</td>
                            <td style="color: black; font-weight:bold"><p>30.000<sup>đ</sup></p></td>
                        </tr>
                    </table>
                    <div class="cart-content-right-text">
                        <p>Miễn phí giao hàng cho đơn hàng từ 500.000 đ trở lên</p>
                        <p style="color: red; font-weight:bold">Mua thêm <span style="font-size:18px">470.000 đ </span> để được miễn phí ship</p>
                    </div>
                    <div class="cart-content-right-button">
                        <button>TIẾP TỤC MUA</button>
                        <button>THANH TOÁN</button>
                    </div>
                    <div class="cart-content-right-login">
                        <p>TÀI KHOẢN MILANO</p>
                        <p>Hãy <a href="">Đăng nhập</a> tài khoản để tích điểm thành viên</p>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- ----------- FOOTER --------------------- -->
    <footer>
        <p>&copy; 2025 Milano Cafe. Tất cả các quyền được bảo lưu.</p>
    </footer>

    <script src="JS/cartegory.js"></script>
    <script src="JS/product.js"></script>
</body>
</html>