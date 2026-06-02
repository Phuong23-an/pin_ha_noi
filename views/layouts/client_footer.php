    <!-- Footer -->
    <footer>
        <div class="content-full">
            <div class="row">
                <div class="col-md-4 mb-3 mb-md-0">
                    <h5><i class="fas fa-battery-full"></i> Pin Hà Nội</h5>
                    <p class="small mb-0">Chuyên cung cấp pin chính hãng chất lượng cao</p>
                </div>
                <div class="col-md-4 mb-3 mb-md-0">
                    <h5>Liên hệ</h5>
                    <p class="small mb-0">
                        <i class="fas fa-phone"></i> 1900 1234<br>
                        <i class="fas fa-envelope"></i> info@pinhanoi.com
                    </p>
                </div>
                <div class="col-md-4">
                    <h5>Địa chỉ</h5>
                    <p class="small mb-0">
                        <i class="fas fa-map-marker-alt"></i> Hà Nội, Việt Nam
                    </p>
                </div>
            </div>
            <hr class="bg-light mt-3 mb-2">
            <div class="text-center small">
                &copy; 2026 Pin Hà Nội. All rights reserved.
            </div>
        </div>
    </footer>
     
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/pin_ha_noi/assets/js/main.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            updateCartCount();
            setInterval(updateCartCount, 3000);
            autoHideAlerts();
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        setTimeout(function() {
            document.querySelectorAll('.alert-auto-hide').forEach(function(alert) {
                var bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 3000);
    </script>
</body>
</html>