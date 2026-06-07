function viewProduct(productId) {       
    let quantity = document.getElementById("quantity_" + productId).value;     
    window.location.href = "payment.php?id=" + productId + "&quantity=" + quantity;      
}

// Lắng nghe sự kiện click trên các button   
const buttons = document.querySelectorAll('.category-btn');
buttons.forEach(button => {
    button.addEventListener('click', function() {
        const categoryId = this.dataset.id;

        // Gửi yêu cầu AJAX đến máy chủ
        fetch(`get_products.php?category_id=${categoryId}`)
            .then(response => response.text())
            .then(data => {
                // Cập nhật danh sách sản phẩm  
                document.getElementById('product-list').innerHTML = data;
            })
            .catch(error => console.error('Lỗi:', error));
    });
});

document.addEventListener("DOMContentLoaded", function () {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    function updateCartUI() {
        let cartItemsContainer = document.getElementById("cart-items");
        let cartCount = document.getElementById("cart-count");
        let cartTotal = document.getElementById("cart-total");
        cartItemsContainer.innerHTML = "";
        let total = 0;

        cart.forEach((item, index) => {
            total += item.price * item.quantity;
            let cartItem = document.createElement("div");
            cartItem.classList.add("cart-item");
            cartItem.innerHTML = `
                <img src="${item.image}" alt="${item.name}">
                <div>
                    <p>${item.name}</p>
                    <p>${item.price.toLocaleString()}đ x ${item.quantity}</p>
                </div>
                <button onclick="removeFromCart(${index})" class="bg-red-500 text-white px-2 py-1 rounded">Xóa</button>
            `;
            cartItemsContainer.appendChild(cartItem);
        });

        cartCount.innerText = cart.length;
        cartTotal.innerText = total.toLocaleString();
        localStorage.setItem("cart", JSON.stringify(cart));
    }

    function addToCart(id, name, price, image) {
        let existingItem = cart.find(item => item.id === id);
        if (existingItem) {
            existingItem.quantity++;
        } else {
            cart.push({ id, name, price, image, quantity: 1 });
        }
        updateCartUI();
    }

    function removeFromCart(index) {
        cart.splice(index, 1);
        localStorage.setItem("cart", JSON.stringify(cart));
        updateCartUI();
    }



    document.querySelectorAll(".add-to-cart").forEach(button => {
        button.addEventListener("click", function () {
            let id = this.dataset.id;
            let name = this.dataset.name;
            let price = parseFloat(this.dataset.price);
            let image = this.dataset.image;
            addToCart(id, name, price, image);
        });
    });

    document.addEventListener("DOMContentLoaded", function() {
        let cartModal = document.getElementById("cart-modal");
        let cartButton = document.getElementById("cart-button");
        let closeCart = document.getElementById("close-cart");
    
        // Ẩn modal khi tải trang
        cartModal.classList.add("hidden");
    
        // Khi nhấn vào nút giỏ hàng, mở modal
        cartButton.addEventListener("click", function() {
            console.log("Nút giỏ hàng được nhấn!"); // Kiểm tra sự kiện có chạy không
            cartModal.classList.remove("hidden");
        });
    
        // Khi nhấn nút đóng, ẩn modal
        closeCart.addEventListener("click", function() {
            console.log("Nút đóng giỏ hàng được nhấn!"); // Kiểm tra sự kiện có chạy không
            cartModal.classList.add("hidden");
        });
    });



    document.getElementById("clear-cart").addEventListener("click", function () {
        cart = [];
        updateCartUI();
    });

    document.getElementById("checkout").addEventListener("click", function () {
        alert("Chức năng thanh toán chưa triển khai!");
    });

    updateCartUI();
});

function removeFromCart(index) {
    cart.splice(index, 1);
    localStorage.setItem("cart", JSON.stringify(cart));
    updateCartUI();
}

function openCart() {
    console.log("Mở giỏ hàng");
    document.getElementById("cart-modal").style.display = "flex";
}

function closeCart() {
    console.log("Đóng giỏ hàng");
    document.getElementById("cart-modal").style.display = "none";
}

window.removeFromCart = removeFromCart;
