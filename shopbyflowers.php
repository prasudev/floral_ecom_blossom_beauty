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
    <title>Shop by flowers</title>
    <link rel="stylesheet" href="shop.css">
    
    
</head>
<body>

    <header>
    
            
        <h1>Shop by flowers</h1>
        <div class="button-group">
            <a href="car.html">🛒Cart</a>
            <a href="profile.html">👤Profile</a>
             </div>
             
    </header>

    <hr  style="border: 1px solid black;">
    <section class="collection">
        <div class="product">
            <div class="product-image-container"> 
            <!-- Corrected Image Link -->
            <img src="valentines.jpg" alt="New Collection">
            <h3>Red Roses</h3>
            <p>Price: ₹799</p>
            </div>
            <button type="button" class="add-to-cart" id="add-to-cart-25" data-name="Red roses" data-price="799">Add to Cart</button>
         
            

        </div>
        <div class="product">
            <div class="product-image-container"> 
        
            <!-- Corrected Image Link -->
            <img src="tulips.jpg" alt="Flowers in a Box">
            <h3>Tulips</h3>
            <p>Price: ₹999</p>
            </div>
            <button type="button" class="add-to-cart" id="add-to-cart-26" data-name="Tulips" data-price="999">Add to Cart</button>
         
        </div>
 
        <div class="product">
            <div class="product-image-container"> 
        
            <!-- Corrected Image Link -->
            <img src="luxury.webp" alt="Flowers in a Vase">
            <h3>pastel Roses</h3>
            <p>Price: ₹899</p>
            </div>
            <button type="button" class="add-to-cart" id="add-to-cart-27" data-name="Pastel Roses" data-price="899">Add to Cart</button>
        </div>

        <div class="product">
            <div class="product-image-container"> 
            <!-- Corrected Image Link -->
            <img src="sunflower.webp" alt="Bunches">
            <h3>sunflower</h3>
            <p font-style:italic,font-size:10px>Price: ₹1199</p>
            </div>
            <button type="button" class="add-to-cart" id="add-to-cart-28" data-name="sun flower" data-price="1199">Add to Cart</button>
        </div>

        <div class="product">
            <div class="product-image-container"> 
            <!-- Corrected Image Link -->
            <img src="lavender.jpg" alt="Luxury">
            <h3>Lavender</h3>
            <p>Price: ₹1599</p>
            </div>
            <button type="button" class="add-to-cart" id="add-to-cart-29" data-name="Lavender" data-price="1599">Add to Cart</button>
        </div>
        
        <div class="product">
            <div class="product-image-container"> 
            <!-- Corrected Image Link -->
            <img src="almond.webp" alt="Luxury">
            <h3>Almond Blossoms</h3>
            <p>Price: ₹1000</p>
            </div>
            <button type="button" class="add-to-cart" id="add-to-cart-30" data-name="Almond Blossoms" data-price="1000">Add to Cart</button>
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