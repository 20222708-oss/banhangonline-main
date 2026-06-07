<a href="#" id="open-cart">
    🛒 <span id="cart-count"><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?></span>
</a>

<!-- Modal giỏ hàng -->
<div id="cart-modal" class="modal">
    <div class="modal-content">
        <span id="close-cart">&times;</span>
        <h2>Giỏ Hàng</h2>
        <div id="cart-items"></div>
    </div>
</div>

<style>
.modal { display: none; position: fixed; top: 50px; right: 10px; background: white; padding: 15px; border-radius: 10px; box-shadow: 0 0 10px gray; }
.modal-content { width: 400px; }
.modal-content img { width: 50px; height: 50px; }
.cart-item { display: flex; align-items: center; justify-content: space-between; padding: 5px 0; border-bottom: 1px solid #ddd; }
.cart-item button { background: red; color: white; border: none; padding: 5px 10px; cursor: pointer; }
</style>

<script>
document.getElementById('open-cart').addEventListener('click', function() {
    fetch('cart.php')
    .then(response => response.text())
    .then(html => {
        document.getElementById('cart-items').innerHTML = html;
        document.getElementById('cart-modal').style.display = 'block';
    });
});

document.getElementById('close-cart').addEventListener('click', function() {
    document.getElementById('cart-modal').style.display = 'none';
});
</script>
