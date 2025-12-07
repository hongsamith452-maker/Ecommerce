@extends('layout.main')
@section('title', 'Product Details')
@section('content')

<style>
    body {
        font-family: "MuseoModerno", sans-serif;
        background-color: #f8f9fa;
    }
    .product-image img { width: 100%;
    max-width: 650px;     /* MAKE IMAGE BIGGER */
    height: auto;
    max-height: 550px;    /* CONTROL HEIGHT */
    object-fit: cover;
    border-radius: 12px;
    display: block;
    margin: 0 auto; }
    .thumb-img img { width: 100%; border-radius: 10px; cursor: pointer; border: 2px solid transparent; }
    .thumb-img img:hover { border-color: #000; }

    .size-btn {
        border: 1px solid #ccc; padding: 7px 15px; border-radius: 8px;
        margin-right: 5px; cursor: pointer;
    }
    .size-btn.active { background: #000; color: white; border-color: #000; }

    /* Add to cart + price buttons */
    .btn-group { display: flex; gap: 6px; }
    .add-cart-btn {
        width: 20%;
        background: #0d6efd;
        color: white;
        border-radius: 8px;
        padding: 8px 0;
    }
    .price-btn {
        background: #198754;
        color: white;
        border-radius: 8px;
        padding: 8px 12px;
    }

    /* Cart Section */
    .cart-box {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        height: auto;
    }
    .cart-item { padding: 10px; border-bottom: 1px solid #ddd; }
    .cart-item:last-child { border-bottom: none; }

    /* Quantity Buttons */
    .qty-btn {
        width: 22px; height: 22px; border-radius: 50%;
        border: none; background: #007bff;
        color: white; font-size: 16px; cursor: pointer;
        display: flex; align-items: center; justify-content: center;
    }
    .qty-box {
        max-width: 20px; text-align: center; font-weight: bold;
    }

    #cartItems {
        max-height: 265px;
        overflow-y: auto;
        padding-right: 5px;
    }

    .cart-order {
        width: 48%; background: #35bb8e;
        border-radius: 30px; padding: 10px;
        color: white; border: none; font-weight: 600;
    }
    .cart-cancel {
        width: 48%; background: #dd7a98;
        border-radius: 30px; padding: 10px;
        color: white; border: none; font-weight: 600;
    }

    /* Color circle */
    .color-circle {
        width: 32px; height: 32px; border-radius: 50%;
        cursor: pointer; position: relative;
        border: 3px solid transparent; transition: 0.2s;
    }
    .color-circle.selected { border: 3px solid #ff008c; }
    .color-circle.selected::after {
        content: "✔"; color: white; font-size: 14px;
        position: absolute; top: 50%; left: 50%;
        transform: translate(-50%, -50%);
    }
</style>


<div class="container py-2">
    <div class="row g-4">

        <!-- LEFT PRODUCT SECTION -->
        <div class="col-lg-8">

            <div class="row g-4">
                <!-- LEFT IMAGE -->
                <div class="col-lg-6">
                    <div class="product-image mb-2">
                        <img src="/uploads/products/{{ $product->Pro_image }}" 
                             id="mainDisplay" style="width:100%; border-radius:10px;">
                    </div>

                    <!-- Thumbnails -->
                    <div class="row g-1">
                        @for ($i = 0; $i < 4; $i++)
                        <div class="col-3 thumb-img">
                            <img src="/uploads/products/{{ $product->Pro_image }}" onclick="switchImg(this)">
                        </div>
                        @endfor
                    </div>
                </div>

                <!-- PRODUCT INFO -->
                <div class="col-lg-6">
                    <p class="text-muted">Home / Product / {{ $product->Pro_name }}</p>
                    <h2 class="fw-bold">{{ $product->Pro_name }}</h2>
                    <!-- <p class="text-muted">{{ $product->Pro_category }}</p> -->

                    <h6 class="mt-3">Size</h6>
                    <div id="sizeList" class="mb-3">
                        <span class="size-btn active">{{ $product->Pro_size }}</span>
                    </div>

                    <h6>Color</h6>
                    <div id="colorList" class="d-flex gap-2 mb-3">
                        <div class="color-circle selected" style="background: {{ $product->Pro_color }};" data-color="{{ $product->Pro_color }}"></div>
                    </div>

                    <p class="text-muted">
                        {{ $product->Pro_description ?? 'This product has no description yet.' }}
                    </p>

                    <div class="btn-group">
                        <button class="add-cart-btn" onclick="addToCart()">Add</button>
                        <button class="price-btn">${{ number_format($product->Pro_price, 2) }}</button>
                    </div>
                    <div class="mt-2 text-muted" style="font-size: 13px;">
                        In Stock: {{ $product->Quantity ?? 0 }}
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT CART SECTION -->
        <div class="col-lg-4">
            <div class="cart-box">
                <h4 class="mb-3">🛒 Your Cart</h4>

                <div id="cartItems"></div>

                <h5 class="mt-3 d-flex justify-content-between">
                    <span>Total:</span>
                    <span id="cartTotal" class="text-success">$0.00</span>
                </h5>

                <div class="d-flex justify-content-between mt-3">
                    <button class="cart-order" onclick="placeOrder()">Order</button>
                    <button class="cart-cancel" onclick="clearCart()">Cancel</button>
                </div>
            </div>
        </div>

    </div>
</div>


<script>
// SIZE SELECT
// LOAD CART FROM LOCAL STORAGE
let cart = JSON.parse(localStorage.getItem("cart")) || [];

// SAVE CART TO STORAGE
function saveCart() {
    localStorage.setItem("cart", JSON.stringify(cart));
}

// ADD TO CART
function addToCart() {
    const size = document.querySelector(".size-btn.active")?.innerText || null;
    const color = document.querySelector('.color-circle.selected')?.getAttribute('data-color') || null;

    let existing = cart.find(c => c.size === size && c.color === color);

    if (existing) {
        existing.qty++;
    } else {
        cart.push({
            pro_id: {{ $product->Pro_id }},
            name: "{{ $product->Pro_name }}",
            price: {{ $product->Pro_price }},
            size: size,
            color: color,
            qty: 1
        });
    }

    saveCart();
    renderCart();
}


// INCREASE / DECREASE
function increase(size) {
    let item = cart.find(c => c.size === size);
    item.qty++;
    saveCart();
    renderCart();
}

function decrease(size) {
    let itemIndex = cart.findIndex(c => c.size === size);

    if (itemIndex > -1) {
        cart[itemIndex].qty--;
        if (cart[itemIndex].qty <= 0) {
            cart.splice(itemIndex, 1);
        }
    }

    saveCart();
    renderCart();
}


// RENDER CART
function renderCart() {
    let cartDiv = document.getElementById("cartItems");
    cartDiv.innerHTML = "";
    let total = 0;

    cart.forEach(item => {
        total += item.price * item.qty;

        cartDiv.innerHTML += `
            <div class="cart-item d-flex justify-content-between align-items-center">
                
                <div class="d-flex align-items-center">
                    <img src="/uploads/products/{{ $product->Pro_image }}" 
                         style="width:50px; height:50px; border-radius:8px; margin-right:10px;">
                    <div>
                        <b>${item.name}</b><br>
                        Size: ${item.size} | Color: ${item.color ?? ''} | $${item.price.toFixed(2)}
                    </div>
                </div>

                <div class="text-end">
                    <div class="d-flex align-items-center justify-content-end">
                        <button class="qty-btn" onclick="decrease('${item.size}')">-</button>
                        <span class="qty-box mx-2">${item.qty}</span>
                        <button class="qty-btn" onclick="increase('${item.size}')">+</button>
                    </div>
                    <div class="fw-bold mt-1">$${(item.price * item.qty).toFixed(2)}</div>
                </div>
            </div>
        `;
    });

    document.getElementById("cartTotal").innerText = `$${total.toFixed(2)}`;
    saveCart();  // SAVE AGAIN
}


// CLEAR CART
function clearCart() {
    cart = [];
    localStorage.removeItem("cart");
    renderCart();
}

function placeOrder() {
    if (cart.length === 0) {
        alert("Cart is empty!");
        return;
    }

    let totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
    let totalAmount = cart.reduce((sum, item) => sum + (item.qty * item.price), 0);

    fetch("{{ route('order.store') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            customer_name: "Guest Customer",
            customer_phone: "N/A",
            total_quantity: totalQty,
            order_total: totalAmount,
            cart: cart
        })
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);

        // 🔥 Clear cart after order
        cart = [];
        localStorage.removeItem("cart");
        renderCart();
    })
    .catch(err => console.log(err));
}

</script>

@endsection
