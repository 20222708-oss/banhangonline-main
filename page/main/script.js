// Mở modal
function openModal() {
    document.getElementById("loginModal").style.display = "flex";
}

// Đóng modal
function closeModal() {
    document.getElementById("loginModal").style.display = "none";
}

// Đóng modal khi nhấn ngoài màn hình
window.onclick = function (event) {
    let modal = document.getElementById("loginModal");
    if (event.target == modal) {
        modal.style.display = "none";
    }
};

function viewProduct(productId) {
    window.location.href = "show.php?id=" + productId;
}


// Lắng nghe sự kiện click trên các button
const buttons = document.querySelectorAll('.category-btn');
buttons.forEach(button => {
    button.addEventListener('click', function () {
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


// Mở & đóng modal Đăng Ký
// Hiển thị Form Đăng ký
function openRegisterModal() {
    document.getElementById("registerModal").style.display = "flex";
}

// Đóng Form Đăng ký
function closeRegisterModal() {
    document.getElementById("registerModal").style.display = "none";
}

// Xử lý đăng ký
function register() {
    let username = document.getElementById("register-username").value.trim();
    let password = document.getElementById("register-password").value.trim();
    let confirmPassword = document.getElementById("confirm-password").value.trim();

    // Kiểm tra nhập đầy đủ thông tin
    if (!username || !password || !confirmPassword) {
        alert("Vui lòng nhập đầy đủ thông tin!");
        return;
    }

    // Kiểm tra password có đủ dài không
    if (password.length < 6) {
        alert("Mật khẩu phải có ít nhất 6 ký tự!");
        return;
    }

    // Kiểm tra mật khẩu nhập lại
    if (password !== confirmPassword) {
        alert("Mật khẩu nhập lại không khớp!");
        return;
    }

    // Gửi dữ liệu lên PHP để lưu vào MySQL
    let formData = new FormData();
    formData.append("username", username);
    formData.append("password", password);

    fetch("register.php", {
        method: "POST",
        body: formData
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(`🎉 Đăng ký thành công!\nID: ${data.customer_id}\nUsername: ${username}`);

                // Chuyển sang trang đăng nhập
                window.location.href = "Home.php";
            } else {
                alert("⚠️ Đăng ký thất bại! " + data.message);
            }
        })
        .catch(error => {
            console.error("Lỗi kết nối:", error);
            alert("Đăng kí thành công hãy đăng nhập.");
        });
}



function login() {
    var username = document.getElementById("username").value;
    var password = document.getElementById("password").value;

    var xhr = new XMLHttpRequest();
    xhr.open("POST", "log.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            if (xhr.responseText.trim() === "success") {
                location.reload(); // Reload để cập nhật giao diện sau khi đăng nhập
            } else {
                alert(xhr.responseText);
            }
        }
    };

    xhr.send("username=" + username + "&password=" + password);
}

//JS của thêm giỏ hàng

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




