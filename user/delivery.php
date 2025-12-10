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
            <img src="images/logo.jpg" alt="Milano Cafe">
        </div>
        <nav class="menu">
            <ul>
                <li><a href="#">Trang Chủ</a></li>
                <li><a href="#menu">Thực Đơn</a></li>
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
    <!-- -----------------------------DELIVERY---------- -->
    <section class="delivery">
        <div class="container">
            <div class="delivery-top-wrap">
                <div class="delivery-top">
                    <div class="delivery-top-delivery delivery-top-item">
                        <i class="bi bi-cart" ></i>
                    </div>
                    <div class="delivery-top-address delivery-top-item">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <div class="delivery-top-payment delivery-top-item">
                        <i class="bi bi-cash"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="delivery-content row">
                <div class="delivery-content-left">
                    <p>THÔNG TIN GIAO HÀNG</p>
                    <div class="delivery-content-left-input-top row">
                        <div class="delivery-content-left-input-top-item">
                            <label for="">Họ tên<span style="color: red">*</span></label>
                            <input type="text">
                        </div>
                        <div class="delivery-content-left-input-top-item">
                            <label for="">Điện thoại<span style="color: red">*</span></label>
                            <input type="text">
                        </div>
                        <div class="delivery-content-left-input-top-item">
                            <label for="">Tỉnh/Thành phố<span style="color: red">*</span></label>
                            <input type="text">
                        </div>
                        <div class="delivery-content-left-input-top-item">
                            <label for="">Quận/Huyện<span style="color: red">*</span></label>
                            <input type="text">
                        </div>
                        <!-- <div class="delivery-content-left-input-top-item">
                            <label for="">Phường/Xã<span style="color: red">*</span></label>
                            <input type="text">
                        </div> -->
                    </div>
                    <div class="delivery-content-left-input-bottom">
                        <label for="">Địa chỉ<span style="color: red">*</span></label>
                        <input type="text">
                    </div>
                    <div class="delivery-content-left-input-bottom">
                        <label for="">Ghi chú</label>
                        <input type="text">
                    </div>
                    <div class="delivery-content-left-button row">
                        <button><i class="bi bi-cart"></i><p>Quay lại giỏ hàng</p></button>
                        <button><i class="bi bi-check-circle"></i><p>Đặt hàng</p></button>
                    </div>
                </div>
                
                <div class="delivery-content-right">
                    <table>
                        <tr>
                            <th>Tên sản phẩm</th>
                            <th>Đơn giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                        </tr>
                        <tr>
                            <td>Bạc xỉu</td>
                            <td><p>30.000<sup>đ</sup></p></td>
                            <td>1</td>
                            <td><p>30.000<sup>đ</sup></p></td>
                        </tr>
                        <tr>
                            <td>Cà phê sữa hạt dẻ</td>
                            <td><p>30.000<sup>đ</sup></p></td>
                            <td>1</td>
                            <td><p>30.000<sup>đ</sup></p></td>
                        </tr>
                        <tr>
                            <td style="font-weight: bold; vertical-align: top;" colspan="3">Tổng</td>
                            <td style="font-weight: bold;"><p>60.000<sup>đ</sup></p></td>
                        </tr>
                        <tr>
                            <td style="font-weight: bold; vertical-align: top;" colspan="3">Phí vận chuyển</td>
                            <td style="font-weight: bold;"><p>20.000<sup>đ</sup></p></td>
                        </tr>
                        <tr>
                            <td style="font-weight: bold; vertical-align: top;" colspan="3">Tổng tiền</td>
                            <td style="font-weight: bold;"><p>80.000<sup>đ</sup></p></td>
                        </tr>
                    </table>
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