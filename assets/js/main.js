// ========== CẬP NHẬT SỐ LƯỢNG GIỎ HÀNG ==========
function updateCartCount() {
    fetch('/pin_ha_noi/get_cart_count.php')
        .then(response => response.json())
        .then(data => {
            var cartCountElement = document.getElementById('cart-count');
            if(cartCountElement) {
                cartCountElement.innerText = data.count;
            }
        })
        .catch(error => console.error('Error:', error));
}

// ========== HIỂN THỊ THÔNG BÁO ==========
function showMessage(message, type) {
    var toast = document.createElement('div');
    toast.className = 'alert alert-' + type + ' alert-auto-hide position-fixed top-0 end-0 m-3';
    toast.style.zIndex = '9999';
    toast.innerHTML = '<i class="fas ' + (type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle') + '"></i> ' + message;
    document.body.appendChild(toast);
    setTimeout(function() { toast.remove(); }, 3000);
}

// ========== THÊM VÀO GIỎ HÀNG (AJAX) ==========
function addToCartAjax(productId) {
    var quantity = document.getElementById('quantity') ? document.getElementById('quantity').value : 1;
    fetch('/pin_ha_noi/add_to_cart_ajax.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'product_id=' + productId + '&quantity=' + quantity
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            showMessage(data.message, 'success');
            updateCartCount();
        } else {
            showMessage(data.message, 'danger');
        }
    })
    .catch(error => showMessage('Có lỗi xảy ra!', 'danger'));
}

// ========== MUA NGAY ==========
function buyNowDirect(productId) {
    var quantity = document.getElementById('quantity') ? document.getElementById('quantity').value : 1;
    var form = document.createElement('form');
    form.method = 'POST';
    form.action = '/pin_ha_noi/checkout.php';
    
    var inputBuyNow = document.createElement('input');
    inputBuyNow.type = 'hidden';
    inputBuyNow.name = 'buy_now';
    inputBuyNow.value = '1';
    
    var inputId = document.createElement('input');
    inputId.type = 'hidden';
    inputId.name = 'product_id';
    inputId.value = productId;
    
    var inputQty = document.createElement('input');
    inputQty.type = 'hidden';
    inputQty.name = 'quantity';
    inputQty.value = quantity;
    
    form.appendChild(inputBuyNow);
    form.appendChild(inputId);
    form.appendChild(inputQty);
    document.body.appendChild(form);
    form.submit();
}

// ========== TỰ ĐỘNG ẨN ALERT ==========
function autoHideAlerts() {
    setTimeout(function() {
        document.querySelectorAll('.alert-auto-hide').forEach(function(alert) {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 3000);
}

// ========== KHỞI TẠO KHI TRANG LOAD ==========
document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
    setInterval(updateCartCount, 3000);
    autoHideAlerts();
});