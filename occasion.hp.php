<?php
session_start();

// Initialize cart array if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// If coming from "Add to Cart" form, save product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_name']) && isset($_POST['product_price'])) {
    $item = [
        'name' => $_POST['product_name'],
        'price' => $_POST['product_price']
    ];

    $_SESSION['cart'][] = $item;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop by occasion</title>
    <link rel="stylesheet" href="shop.css">
    
    
</head>
<body>

    <header>
    
            
        <h1>Shop by occasion</h1>
        <div class="button-group">
            <a href="car.php">🛒Cart</a>
            <a href="profile.html">👤Profile</a>
             </div>
    </header>

    <section class="collection">
        <div class="product">
            <div class="product-image-container"> 
            <!-- Corrected Image Link -->
            <img src="valentines.jpg" alt="New Collection">
            <h3>valetines day special</h3>
            <p>Price: ₹799</p>
            </div>
            <button type="button" class="add-to-cart" id="add-to-cart-31" data-name="Valentines day special" data-price="799">Add to Cart</button>
        </div>

        <div class="product">
            <div class="product-image-container"> 
            <!-- Corrected Image Link -->
            <img src="wedding.jpg" alt="Flowers in a Box">
            <h3>wedding</h3>
            <p>Price: ₹999</p>
            </div>
            <button type="button" class="add-to-cart" id="add-to-cart-32" data-name="wedding" data-price="999">Add to Cart</button>
        </div>

        <div class="product">
            <div class="product-image-container"> 
            <!-- Corrected Image Link -->
            <img src="diwali.jpg" alt="Flowers in a Vase">
            <h3>Diwali</h3>
            <p>Price: ₹899</p>
            </div>
            <button type="button" class="add-to-cart" id="add-to-cart-33" data-name="Diwali" data-price="899">Add to Cart</button>
        </div>

        <div class="product">
            <div class="product-image-container"> 
            <!-- Corrected Image Link -->
            <img src="womens.jpg" alt="Bunches">
            <h3>Womens day</h3>
            <p font-style:italic,font-size:10px>Price: ₹1199</p>
            </div>
            <button type="button" class="add-to-cart" id="add-to-cart-34" data-name="womens day" data-price="1199">Add to Cart</button>
        </div>

        <div class="product">
            <div class="product-image-container"> 
            <!-- Corrected Image Link -->
            <img src="baby.webp" alt="Luxury">
            <h3>Baby Bump</h3>
            <p>Price: ₹1599</p>
            </div>
            <button type="button" class="add-to-cart" id="add-to-cart-35" data-name="Baby Bump" data-price="1599">Add to Cart</button>
        </div>
        <div class="product">
            <div class="product-image-container"> 
            <!-- Corrected Image Link -->
            <img src="anniverasaryyy.webp" alt="Luxury">
            <h3>Aniverasary Day special</h3>
            <p>Price: ₹1000</p>
            </div>
            <button type="button" class="add-to-cart" id="add-to-cart-36" data-name="aniversaray day special" data-price="1000">Add to Cart</button>
        </div>
        <div class="product">
            <div class="product-image-container"> 
            <!-- Corrected Image Link -->
            <img src="traditional.jpg" alt="Luxury">
            <h3>Traditional</h3>
            <p>Price:₹600 </p>
            </div>
            <button type="button" class="add-to-cart" id="add-to-cart-37" data-name="Traditional" data-price="600">Add to Cart</button>
        </div>
        <div class="product">
            <div class="product-image-container"> 
            <!-- Corrected Image Link -->
            <img src="birthday.webp" alt="Luxury">
            <h3>Birthday special</h3>
            <p>Price: ₹800</p>
            </div>
            <button type="button" class="add-to-cart" id="add-to-cart-38" data-name="Birthday" data-price="800">Add to Cart</button>
        </div>
        
        
        
    </section>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Handle Add to Cart
            document.querySelectorAll('.add-to-cart').forEach(button => {
                button.addEventListener('click', function () {
                    const productId = this.id;
                    const productName = this.getAttribute('data-name');
                    const productPrice = this.getAttribute('data-price');
        
                    fetch('store.php?action=add_product', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `id=${encodeURIComponent(productId)}&data_name=${encodeURIComponent(productName)}&data_price=${encodeURIComponent(productPrice)}`
                    })
                    .then(response => response.json())
                    .then(data => alert(data.success || data.error))
                    .catch(err => alert('Request failed'));
                });
            });
        
            // Handle Buy Now
            document.querySelectorAll('.buy-now').forEach(button => {
                button.addEventListener('click', function () {
                    const productId = this.id;
                    const productName = this.getAttribute('data-name');
                    const productPrice = this.getAttribute('data-price');
        
                    fetch('storage.php?action=buy_now', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `id=${encodeURIComponent(productId)}&data_name=${encodeURIComponent(productName)}&data_price=${encodeURIComponent(productPrice)}`
                    })
                    .then(response => response.json())
                    .then(data => alert(data.success || data.error))
                    .catch(err => alert('Request failed'));
                });
            });
        });
        </script>

</body>
</html>

















