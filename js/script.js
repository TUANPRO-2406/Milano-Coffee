const container = document.querySelector('.container');
const registerLink = document.getElementById('register-link');
const loginLink = document.getElementById('login-link');
const forgotPasswordLink = document.getElementById('forgot-password-link');
const backToLoginLink = document.getElementById('back-to-login');

// Chuyển sang form đăng ký
registerLink.addEventListener('click', (e) => {
    e.preventDefault();
    container.classList.add('register-active');
    container.classList.remove('active-forgot');
});

// Chuyển sang form đăng nhập
loginLink.addEventListener('click', (e) => {
    e.preventDefault();
    container.classList.remove('register-active');
    container.classList.remove('active-forgot');
});

// Chuyển sang form quên mật khẩu
forgotPasswordLink.addEventListener('click', (e) => {
    e.preventDefault();
    container.classList.add('active-forgot');
    container.classList.remove('register-active');
});

// Quay lại form đăng nhập từ form quên mật khẩu
backToLoginLink.addEventListener('click', (e) => {
    e.preventDefault();
    container.classList.remove('active-forgot');
});
