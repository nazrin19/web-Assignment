const container = document.getElementById("cartContainer");

let cart = JSON.parse(localStorage.getItem("cart")) || [];

if (cart.length > 0) {

    container.innerHTML = "";

    let grandTotal = 0;

    cart.forEach((item) => {

        let total = item.price * item.quantity;
        grandTotal += total;

        container.innerHTML += `
            <div class="cart-box">
                <h3>${item.name}</h3>
                <p>Price: LKR ${item.price}</p>
                <p>Quantity: ${item.quantity}</p>
                <p><strong>Total: LKR ${total}</strong></p>
            </div>
        `;
    });

    container.innerHTML += `
        <hr>
        <h2>Grand Total: LKR ${grandTotal}</h2>
    `;

} else {
    container.innerHTML = "<p>Your cart is empty.</p>";
}