const container = document.getElementById("cartContainer");

const item = JSON.parse(localStorage.getItem("cartItem"));

if (item) {
    container.innerHTML = `
        <div class="cart-box">
            <h3>${item.name}</h3>
            <p>Price: LKR ${item.price}</p>
            <p>Quantity: ${item.quantity}</p>
            <p><strong>Total: LKR ${item.price * item.quantity}</strong></p>
        </div>
    `;
} else {
    container.innerHTML = "<p>Your cart is empty.</p>";
}
