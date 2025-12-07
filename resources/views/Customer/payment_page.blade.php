@extends('layout.main')
@section('title','Payment')
@section('content')

<style>
    .cart-item-row {
    display: grid;
    grid-template-columns: 80px 1fr 100px 120px 40px;
    align-items: center;
    gap: 15px;
    padding: 15px 0;
    border-bottom: 1px solid #eee;
}

.cart-img {
    width: 70px;
    height: 70px;
    object-fit: cover;
    border-radius: 8px;
}

.qty-control {
    display: flex;
    align-items: center;
    gap: 10px;
}

.qty-btn {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    border: none;
    background: #ddd;
    font-size: 18px;
    display: flex;
    justify-content: center;
    align-items: center;
    cursor: pointer;
}

.qty-btn:hover {
    background: #bbb;
}

.payment-box {
    background: white;
    border-radius: 12px;
}

</style>

<div class="container my-4">

    <div class="row g-4">

        <!-- LEFT SIDE — CART -->
        <div class="col-lg-8">

            <h3 class="fw-bold mb-4">Shopping Cart.</h3>

            <div id="cartItems">
                <!-- JS will render items here -->
            </div>

            <!-- PRICE SUMMARY -->
            <div class="mt-4">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Subtotal:</span>
                    <span id="subtotal" class="fw-bold">$0.00</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Shipping:</span>
                    <span class="fw-bold">Free</span>
                </div>

                <div class="d-flex justify-content-between mt-2 border-top pt-3">
                    <span class="fs-5 fw-bold">Total:</span>
                    <span id="cartTotal" class="fs-5 fw-bold">$0.00</span>
                </div>
            </div>

            <a href="#" class="mt-3 d-inline-block text-primary">
                ← Continue Shopping
            </a>
        </div>

        <!-- RIGHT SIDE — PAYMENT INFO -->
        <div class="col-lg-4">
            <div class="payment-box shadow-sm p-4 rounded">

                <h4 class="fw-bold mb-3">Payment Info.</h4>

                <label class="fw-bold mb-2">Payment Method</label>
                <div class="mb-3">
                    <div>
                        <input type="radio" name="payment" checked> Credit Card
                    </div>
                    <div>
                        <input type="radio" name="payment"> PayPal
                    </div>
                </div>

                <label class="fw-bold">Name on Card:</label>
                <input class="form-control mb-3" value="John Carter">

                <label class="fw-bold">Card Number:</label>
                <input class="form-control mb-3" value="**** **** **** 2153">

                <div class="row">
                    <div class="col-6">
                        <label class="fw-bold">Expiration:</label>
                        <input class="form-control mb-3" value="05 / 2025">
                    </div>
                    <div class="col-6">
                        <label class="fw-bold">CVV:</label>
                        <input class="form-control mb-3" value="156">
                    </div>
                </div>

                <button class="btn btn-primary w-100 py-2 mt-2 rounded-pill">
                    Check Out
                </button>

            </div>
        </div>

    </div>
</div>

<script>
    function renderCart() {
    let cartDiv = document.getElementById("cartItems");
    cartDiv.innerHTML = "";
    let subtotal = 0;

    cart.forEach(item => {

        subtotal += item.price * item.qty;

        cartDiv.innerHTML += `
            <div class="cart-item-row">

                <img src="/images/blue.jpg" class="cart-img">

                <div>
                    <b>${item.name}</b><br>
                    <small class="text-muted">${item.size}</small>
                </div>

                <div class="qty-control">
                    <button class="qty-btn" onclick="decrease('${item.size}')">−</button>
                    <span>${item.qty}</span>
                    <button class="qty-btn" onclick="increase('${item.size}')">+</button>
                </div>

                <div class="fw-bold">
                    $${(item.price * item.qty).toFixed(2)}
                </div>

                <button onclick="removeItem('${item.size}')" class="btn btn-sm">✕</button>

            </div>
        `;
    });

    document.getElementById("subtotal").innerText = subtotal.toFixed(2);
    document.getElementById("cartTotal").innerText = subtotal.toFixed(2);
}

</script>
@endsection