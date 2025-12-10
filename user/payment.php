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
    <!-- -----------------------------PAYMENT---------- -->

    <section class="payment">
        <div class="container">
            <div class="payment-top-wrap">
                <div class="payment-top">
                    <div class="payment-top-delivery payment-top-item">
                        <i class="bi bi-cart" ></i>
                    </div>
                    <div class="payment-top-address payment-top-item">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <div class="payment-top-payment payment-top-item">
                        <i class="bi bi-cash"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="payment-content row">
                <div class="payment-content-left">
                    <div class="payment-content-left-method">
                        <p style="font-weight : bold">PHƯƠNG THỨC GIAO HÀNG</p>
                        <div class="payment-content-left-method-delivery">
                            <input type="radio" name="delivery" id="delivery" checked>
                            <label for="delivery">Giao hàng tận nơi</label>
                        </div>
                        <div class="payment-content-left-method-delivery">
                            <input type="radio" name="delivery" id="takeaway">
                            <label for="takeaway">Đến lấy hàng</label>
                        </div>
                        <div class="payment-content-left-method-payment">
                            <p style="font-weight : bold">PHƯƠNG THỨC THANH TOÁN</p>
                            <div class="payment-content-left-method-payment-item">
                                <input checked type="radio" name="payment" id="">
                                <label for="qr">Thanh toán bằng mã QR</label>
                            </div>
                            <div class="payment-content-left-method-payment-item">
                                <input type="radio" name="payment" id="">
                                <label for="momo">Thanh toán bằng Momo</label>
                            </div>
                            <div class="payment-content-left-method-payment-item">
                                <input type="radio" name="payment" id="">
                                <label for="tannoi">Thanh toán tận nơi</label>
                            </div>
                        </div>
                    </div>
                    <div class="payment-content-left-bottom">
                        <button class="btn btn-primary">Quay lại Giao Hàng</button>
                    </div>
                </div>
                <div class="payment-content-right">
                    <div class="payment-content-right-button">
                        <input type="text" placeholder="Nhập mã giảm giá">
                        <button class="btn btn-primary">Áp dụng</button>
                    </div>

                    <div class="payment-content-right-item">
                        <table>
                            <tr>
                                <td style="font-weight: bold; vertical-align: top;" colspan="3">Tổng</td>
                                <td style="font-weight: bold;"><p>60.000<sup>đ</sup></p></td>
                            </tr>
                            <tr>
                                <td style="font-weight: bold; vertical-align: top;" colspan="3">Giảm giá</td>
                                <td style="font-weight: bold;"><p>20.000<sup>đ</sup></p></td>
                            </tr>
                            <tr>
                                <td style="font-weight: bold; vertical-align: top;" colspan="3">Tổng thanh toán</td>
                                <td style="font-weight: bold;"><p>40.000<sup>đ</sup></p></td>
                        </table>
                    </div>
                    <div class="payment-content-right-bottom">
                        <button class="btn btn-primary"><i class="bi bi-check-circle"></i>Thanh Toán</button>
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
</body>
</html>