<?php
session_start();

// Initialize cart array if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [
      
    ];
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
  <title>Blossom Beauty</title>
  <style>
    body {
      
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-color:white;
    
    header {
      background-color:white;
      color: black;
      display: flex;
      justify-content: space-between;
      padding: 15px;
      align-items: center;
      
    }
    
    
    header h1 {
      margin: 0;
      font-weight: 200;
      font-family: 'Gill Sans Mt';
      font-size:50px;
    }
    


  

/* Styling the search container */
.search-container {
    display: flex;
    justify-content: flex-end;
    margin-right: 14%;
    
    position:center;
    align-items: center;
    flex-grow: 1;
}

/* Styling the search bar */
.search-container .search-bar {
    width: 50%; /* Adjust the width of the search bar */
    padding: 10px; /* Padding for text and emoji */
    font-size: 16px;
    border-radius: 4px;
    border: 1px solid;
    position: center;
    justify-content: flex-end;/* Move the search bar slightly to the right (adjust this value) */
    padding-left: 30px; /* Space for the emoji inside the input */
    position: relative;
    transition: transform 0.3s ease-in-out;
}

/* Insert emoji inside the search bar */
.search-container .search-bar::before {
    content: "🔍"; /* Emoji as content */
    position: absolute;
     /* Position of the emoji inside the input */
    top: 50%;
    left:10px;
    transform: translateY(-50%); /* Vertically center the emoji */
    font-size: 20px; /* Adjust size of the emoji */
}


/* Styling the search button (if you still want to keep it) */
.search-container .search-button {
    
    
    border: none;
    padding: 8px 12px;
    font-size: 18px;
    cursor: pointer;
    border-radius: 4px;
}

/* Styling for the button group (Cart and Profile links) */
.button-group {
    display: flex;
    align-items: center;
    gap: 20px;
    position: absolute;
    right: 20px;
}

    
  

    .button-group a {
      color:black;
      border-radius:10px;
      padding: 8px;
      transition: transform 0.3s ease-in-out;
      text-decoration: none;
      margin-left: 15px;
      font-size: 18px;

    }






/* Optional: Add hover effects for links and button */
.button-group a:hover {
    background-color: #e5b2d7;
    transform: scale(1.05);
}

.search-container .search-button:hover {
    background-color: #f2c3f9;
    transform: scale(1.05);
}



    
    
    .nav-links {
      display: flex;
      justify-content: space-around;
      background-color: #e5b2d7;
      padding: 10px;
      width: 80%;
      margin: auto;
      font-size: 25px;
      font-family: 'Gill sans Mt';
      border-radius: 20px;
      transition: transform 0.3s ease-in-out;
    }
    .nav-links a:hover
    {
      background-color: white;
      
      transform: scale(1.05);
    }
    .nav-links:hover {
      transform: scale(1.05);
    }

    .nav-links a {
      color: black;
      text-decoration: none;
      transition: transform 0.2s ease-in-out;
      border-radius: 5px;;
      font-size: 18px;
    }
    

    
    .content {
      text-align: center;
      margin: 20px 0;
    }
    .hero-image {
      position: relative;
    }
    .hero-image img {
      width: 80%; /* Keeps some margin on the sides */
      height: auto;
      border-radius: 10px; /* Optional: makes corners rounded */
      transition: transform 0.3s;
    }
    .hero-image img:hover
    {
      transform: scale(1.05);
    }
    
    .flower-text {
    font-size: 18px;
    line-height: 1.6;
    text-align: justify;
    max-width: 600px; /* Adjust width as needed */
    margin: auto; /* Centering the text block */
    color: #333; /* Adjust text color */
}
    .hero-image p{
        position:absolute;
        top:50%;
        left:50%;
        font-family: 'Gill Sans Mt';
        color:rgb(0, 8, 10);
        font-size:25px;
        transform:translate(-50%,-50%);
        text-align:center;
    }
    
.hero-image p{
    top:10%;
    transform:translateX(-50%);
    
}

  .section-title {
  font-size: 40px; /* Increased size for larger headers */
  font-weight: bold;
  padding: 20px;
  font-family:Arial , sans-serif;
  color: black;
  margin: 20px 0;
  text-align: center;
  justify-content: flex-start;
   
}

.product-section {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-around;
  gap: 20px;
  font-family: 'Gill Sans Mt';
  margin-bottom: 40px;
}

/* Product box styles */
.product {
  background-color: #f6f2f2; /* Black background for the product */
  width: 350px;
  padding: 15px;
  border-radius: 10px;
  text-align: center;
  transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
  position: relative;
  overflow: hidden;
}

.product img {
  width: 100%;
  height: auto;
  border: 2px solid rgb(248, 198, 244); /* Black border around the image */
  transition: transform 0.3s ease-in-out;
}

/* Hover effect on the product */
.product:hover {
  transform: translateY(-10px); /* Move the product box up when hovered */
  box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.2); /* Add shadow for depth */
}

.product:hover img {
  transform: scale(1.1); /* Enlarge the image when hovered */
}

/* Product text styles */
.product h3 {
  font-size: 18px;
  color: black; /* White text */
  margin: 10px 0;
}

.product p {
  font-size: 10px;
  color: black; /* White text */
  margin: 5px 0;
}

/* Button styles */
.product button {
  background-color: #eebbe9; /* White button */
  color: #000; /* Black text on button */
  padding: 10px 20px;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  font-size: 16px;
  transition: background-color 0.3s ease-in-out, transform 0.3s ease-in-out;
}

/* Button hover effect */
.product button:hover {
  background-color: #000; /* Black background on hover */
  color: #fff; /* White text on hover */
  transform: translateY(-3px); /* Move button up slightly on hover */
}

/* Footer styles */
.footer {
  background-color: white;
  color: black;
  padding: 20px;
  text-align: center;
}

.footer .links a,
.footer .social a {
  color: black;
  margin: 0 10px;
  text-decoration: none;
}

.footer .links a:hover,
.footer .social a:hover {
  text-decoration: underline;
}

/* Responsive styles */
@media (max-width: 768px) {
  .product-section {
    flex-direction: column;
    align-items: center;
  }

  .product {
    width: 80%; /* Make products take up more space on smaller screens */
    margin-bottom: 20px;
  }
}
    .footer .links, .footer .social {
      margin-bottom: 10px;
    }
    .footer a {
      color: white;
      text-decoration: none;
      margin: 0 10px;
    }
    .footer .social a {
      font-size: 24px;
      margin: 0 15px;
    }
  </style>
</head>
<body>

  <header>
    <h1>Blossom Beauty</h1>
    
      

  </div>
    <div class="button-group"> 
      <a href="car.php">🛒Cart</a>
       <a href="profile.html">👤Profile</a>
       
    </div>
    

  
    
  </header>
  <hr  style="border: 1px solid black;">
  

  <div class="nav-links">
    <a href="shop.php">Shop by Collection</a>
    <a href="home.html">Home</a>
    <a href="shopbyflowers.php">Shop by Flowers</a>
    <a href="occasion.php">Shop by Occasion</a>
  </div>

  <div class="content">
    <!-- Hero Section -->
    <div class="hero-image">
      <img src="think.jpg" alt="Hero Image">
      
      
        <p class="flower-text">
                A celebration of moments and emotions that are just blooming,<br>
            even celebrating those that have already blossomed.<br>
            For such moments, there are luxury flower arrangements by the <br>
            Blossom Beauty.<br>
                   Aesthetically appealing to the eye, these flower arrangements mark the strength of a bond,<br>
                   bring out the butterfly-blushed smile of an 18-year-old girl, highlight the rouge on a mother’s face<br>
                   when she hears from her distant son. These flowers laden this moment with beauty, luxury and panache <br>
                 and evoke a part of you that only poetry can do justice to.<br>
            Each milestone, each relationship,<br>
            every kind of bond calls for a unique celebration.<br>
        </p>
        <hr style="border: 0; border-top: 3px solid #333; width: 80%; margin: 20px auto;">

    </div>
    <hr  style="border: 1px solid black;">
    <!-- Latest Trends Section -->
    <div class="section-title">Latest Trends</div>
    <div class="product-section">
      <!-- Product 1 -->
      <div class="product">
        <div class="product-image-container">
        <img src="tulips.jpg" alt="product 1">
        
        <h3>Tulips time</h3>
        <p>Price: Rs.2000</p>
        </div>
        <button class="add-to-cart" id="add-to-cart-1" data-name="Tulips time" data-price="2000">Add to Cart</button>
        
        

      </div>
      <!-- Product 2 -->
      <div class="product">
        <div class="product-image-container">
        <img src="sunflower.webp" alt="Product 2">
        <h3>sun Flower</h3>
        <p>Price: Rs.2500</p>
        </div>
        <button class="add-to-cart" id="add-to-cart-2" data-name="sun flower" data-price="2500">Add to Cart</button>
        
      </div>
      <!-- Product 3 -->
      <div class="product">
        <div class="product-image-container">
        <img src="luxury.webp" alt="Product 3">
        <h3>Pastel roses</h3>
        <p>Price: Rs.3000</p>

        </div>
        <button class="add-to-cart" id="add-to-cart-3" data-name="Pastel roses" data-price="3000">Add to Cart</button>
      </div>
      <!-- Product 4 -->
      <div class="product">
        <div class="product-image-container">
        <img src="vase.jpg" alt="Product 4">
        <h3>loyal</h3>
        <p>Price: Rs.1800</p>
        </div>
        <button class="add-to-cart" id="add-to-cart-4" data-name="Loyal" data-price="1800">Add to Cart</button>
      </div>
      <!-- Product 5 -->
      <div class="product">
        <div class="product-image-container">
        <img src="ethnic.jpg" alt="Product 5">
        <h3>ethnic</h3>
        <p>Price: Rs.2200</p>
        </div>
        <button class="add-to-cart" id="add-to-cart-5" data-name="Ethnic" data-price="2200">Add to Cart</button>
        
      </div>
      <!-- Product 6 -->
      <div class="product">
        <div class="product-image-container">
        <img src="lavender.jpg" alt="Product 6">
        <h3>lavendar</h3>
        <p>Price: Rs.1500</p>
        </div>
        <button class="add-to-cart" id="add-to-cart-6" data-name="Lavender" data-price="1500">Add to Cart</button>
      </div>
    </div>

    <hr style="border: 0; border-top: 3px solid #333; width: 80%; margin: 20px auto;">
    <div class="section-title">Best Offers</div>
    <div class="product-section">
      <!-- Product 1 -->
      <div class="product">
        <div class="product-image-container">
        <img src="valentines.jpg" alt="Product 1">
        <h3>Valentine's</h3>
        <p>Price: Rs.200</p>
        </div>
        <button type="button" class="add-to-cart" id="add-to-cart-7" data-name="valentines" data-price="200">Add to Cart</button>
        
      </div>
      <!-- Product 2 -->
      <div class="product">
        <div class="product-image-container">
        <img src="bouquet.jpg" alt="Product 2">
        <h3>bouquet</h3>
        <p>Price: Rs.280</p>
        </div>
        <button type="button" class="add-to-cart" id="add-to-cart-8" data-name="bouquet" data-price="280">Add to Cart</button>
      </div>
      <!-- Product 3 -->
      <div class="product">
        <div class="product-image-container">
        <img src="diwali.jpg" alt="Product 3">
        <h3>diwali</h3>
        <p>Price: Rs.350</p>
        </div>
        <button type="button" class="add-to-cart" id="add-to-cart-9" data-name="diwali" data-price="350">Add to Cart</button>
      </div>
      <!-- Product 4 -->
      <div class="product">
        <div class="product-image-container">
        <img src="anniverasaryyy.webp" alt="Product 4">
        <h3>Aniversary</h3>
        <p>Price: RS.400</p>
        </div>
        <button type="button" class="add-to-cart" id="add-to-cart-10" data-name="Aniversary" data-price="400">Add to Cart</button>
      </div>
      <!-- Product 5 -->
      <div class="product">
        <div class="product-image-container">
        <img src="baby.webp" alt="Product 5">
        <h3>Baby bump</h3>
        <p>Price: Rs.500</p>
        </div>
        <button type="button" class="add-to-cart" id="add-to-cart-11" data-name="Baby Bump" data-price="500">Add to Cart</button>
      </div>
      <!-- Product 6 -->
      <div class="product">
        <div class="product-image-container">
        <img src="traditional.jpg" alt="Product 6">
        <h3>Traditional</h3>
        <p>Price: RS.150</p>
        </div>
        <button type="button" class="add-to-cart" id="add-to-cart-12" data-name="Traditional" data-price="150">Add to Cart</button>
      </div>
    </div>

    
    <hr style="border: 0; border-top: 3px solid #333; width: 80%; margin: 20px auto;">
    <div class="section-title">Most Purchased</div>
    <div class="product-section">
      <!-- Product 1 -->
      <div class="product">
        <div class="product-image-container">
        <img src="box1.webp" alt="Product 1">
        <h3>Box Type</h3>
        <p>Price: Rs.1900</p>
        </div>
        <button type="button" class="add-to-cart" id="add-to-cart-13" data-name="Box type" data-price="1900">Add to Cart</button>
        
      </div>
      <!-- Product 2 -->
      <div class="product">
        <div class="product-image-container">
        <img src="bunches1.webp" alt="Product 2">
        <h3>Bunches</h3>
        <p>Price: Rs.2300</p>
        </div>
        <button type="button" class="add-to-cart" id="add-to-cart-14" data-name="Bunches" data-price="2300">Add to Cart</button>
      </div>
      <!-- Product 3 -->
      <div class="product">
        <div class="product-image-container">
        <img src="potto.jpg" alt="Product 3">
        <h3>POT Style</h3>
        <p>Price: RS.2900</p>
        </div>
        
        <button type="button" class="add-to-cart" id="add-to-cart-15" data-name="potstyle" data-price="2900">Add to Cart</button>
      </div>
      <!-- Product 4 -->
      <div class="product">
        <div class="product-image-container">
        <img src="vase.jpg" alt="Product 4">
        <h3>Vase style</h3>
        <p>Price: Rs.3200</p>
        </div>
        <button type="button" class="add-to-cart" id="add-to-cart-16" data-name="vase style" data-price="3200">Add to Cart</button>
      </div>
      <!-- Product 5 -->
      <div class="product">
        <div class="product-image-container">
        <img src="diwali.jpg" alt="Product 5">
        <h3>lights</h3>
        <p>Price: Rs.2700</p>
        </div>
        <button type="button" class="add-to-cart" id="add-to-cart-17" data-name="lights" data-price="2700">Add to Cart</button>
      </div>
      <!-- Product 6 -->
      <div class="product">
        <div class="product-image-container">
        <img src="birthday.webp" alt="Product 6">
        <h3>Birthday</h3>
        <p>Price: Rs.2100</p>
        </div>
        <button type="button" class="add-to-cart" id="add-to-cart-18" data-name="Birthday" data-price="2100">Add to Cart</button>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <!-- Footer Section -->
  <hr  style="border: 1px solid black;">
<div class="footer">
  <div class="links">
    <h4> About Us:</h4>
    <h5>We the Blossom Beauty Company helps in every corner and gives the best  product experience to our customers <br>
       through the essence and elegance in every step.we enables the fastest delievery with in 2 hours. <br>
      thank you for shopping! visit again....</h5>
      <a href="terms.html">Terms & Conditions</a> | 
      <a href="privacy.html">Privacy Policy</a>
  </div>
  <div class="social">
      <a href="https://www.instagram.com/shayarijagah?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank" class="social-icon">
          <img src="Screenshot 2025-03-29 150856.png" alt="Instagram" />
      </a>
      <a href="https://www.facebook.com" target="_blank" class="social-icon">
          <img src="Screenshot 2025-03-29 150914.png" alt="Facebook" />
      </a>
      <a href="https://twitter.com" target="_blank" class="social-icon">
          <img src="Screenshot 2025-03-29 150922.png" alt="Twitter" />
      </a>
      <a href="https://www.threads.net" target="_blank" class="social-icon">
          <img src="Screenshot 2025-03-29 150928.png" alt="Threads" />
          
      </a>
  </div>
</div>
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


