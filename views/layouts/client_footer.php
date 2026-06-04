    </div> <!-- Kết thúc div container được mở ở client_header.php -->

    <!-- Footer -->
    <footer class="footer-custom">
        <div class="container">
            <div class="row">
                <!-- Cột 1: Thông tin thương hiệu -->
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <div class="footer-logo">
                        Pin Hà Nội
                    </div>
                    <p class="footer-desc">
                        Chuyên cung cấp các loại pin chính hãng, giải pháp năng lượng tối ưu cho gia đình và doanh nghiệp.
                    </p>
                    <div class="footer-socials">
                        <a href="#" class="footer-social-icon"><i class="fas fa-globe"></i></a>
                        <a href="mailto:info@pinhanoi.com" class="footer-social-icon"><i class="fas fa-envelope"></i></a>
                        <a href="tel:19001234" class="footer-social-icon"><i class="fas fa-phone"></i></a>
                    </div>
                </div>

                <!-- Cột 2: Chính sách -->
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0 ps-lg-5">
                    <h5 class="footer-heading">Chính Sách</h5>
                    <ul class="footer-links-list">
                        <li><a href="#" class="footer-link">Chính sách bảo mật</a></li>
                        <li><a href="#" class="footer-link">Điều khoản dịch vụ</a></li>
                        <li><a href="#" class="footer-link">Vận chuyển & Giao nhận</a></li>
                        <li><a href="#" class="footer-link">Bảo hành & Đổi trả</a></li>
                    </ul>
                </div>

                <!-- Cột 3: Hỗ trợ -->
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <h5 class="footer-heading">Hỗ Trợ</h5>
                    <ul class="footer-links-list">
                        <li><a href="#" class="footer-link">Hướng dẫn mua hàng</a></li>
                        <li><a href="#" class="footer-link">Câu hỏi thường gặp</a></li>
                        <li><a href="#" class="footer-link">Liên hệ</a></li>
                        <li><a href="#" class="footer-link">Hợp tác đại lý</a></li>
                    </ul>
                </div>

                <!-- Cột 4: Đăng ký bản tin -->
                <div class="col-lg-3 col-md-6">
                    <h5 class="footer-heading">Đăng Ký Bản Tin</h5>
                    <p>Nhận thông báo về các chương trình khuyến mãi và sản phẩm mới nhất.</p>
                    <form class="newsletter-form" onsubmit="event.preventDefault(); alert('Cảm ơn bạn đã đăng ký!');">
                        <input type="email" class="newsletter-input" placeholder="Email của bạn" required>
                        <button type="submit" class="newsletter-btn">Gửi</button>
                    </form>
                </div>
            </div>

            <!-- Thanh bản quyền dưới cùng -->
            <div class="footer-bottom">
                <div>
                    &copy; 2026 Pin Hà Nội. Chuyên gia năng lượng bán lẻ.
                </div>
                <div class="payment-icons">
                    <i class="fab fa-cc-visa"></i>
                    <i class="fab fa-cc-mastercard"></i>
                    <i class="fab fa-cc-jcb"></i>
                </div>
            </div>
        </div>
    </footer>
     
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/pin_ha_noi/assets/js/main.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof updateCartCount === 'function') {
                updateCartCount();
                setInterval(updateCartCount, 3000);
            }
            
            // Auto hide alerts if they exist
            setTimeout(function() {
                document.querySelectorAll('.alert-auto-hide').forEach(function(alert) {
                    var bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 3000);
        });
    </script>
</body>
</html>