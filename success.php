<?php
session_start();

$product_name = $_SESSION['product_name'] ?? 'N/A';
$product_img = $_SESSION['product_img'] ?? 'images/default.jpg';
$product_price = $_SESSION['product_price'] ?? '₹0';
$payment_method = $_SESSION['payment_method'] ?? 'N/A';
$customer_name = $_SESSION['customer_name'] ?? 'N/A';
$customer_address = $_SESSION['shipping_address'] ?? 'N/A'; // ✅ fixed
$customer_pincode = $_SESSION['pincode'] ?? 'N/A'; // ✅ fixed
$delivery_date = $_SESSION['delivery_date'] ?? date('F j, Y', strtotime('+5 days'));


// Optional: Clear session data after showing
// session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Successful - Blossom Beauty</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f9f9f9;
            text-align: center;
        }
        .success-container {
            max-width: 800px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .success-icon {
            color: #4CAF50;
            font-size: 72px;
            margin-bottom: 20px;
        }
        h1 {
            color: #4CAF50;
        }
        .order-details {
            text-align: left;
            margin: 30px 0;
            padding: 20px;
            background: #f5f5f5;
            border-radius: 8px;
        }
        .detail-row {
            display: flex;
            margin-bottom: 15px;
        }
        .detail-label {
            font-weight: bold;
            width: 150px;
        }
        .product-info {
            display: flex;
            align-items: center;
            margin: 20px 0;
            padding: 15px;
            background: white;
            border-radius: 8px;
        }
        .product-info img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            margin-right: 20px;
            border-radius: 4px;
        }
        .home-btn {
            background: #e91e63;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 20px;
            text-decoration: none;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-icon">✓</div>
        <h1>Order Placed Successfully!</h1>
        <p>Thank you for your purchase. Your order has been confirmed.</p>
        
        <div class="order-details">
            <h2>Order Summary</h2>
            
            <div class="product-info">
                <img id="success-product-img" src="<?= htmlspecialchars($product_img) ?>" alt="Product Image">
                <div>
                    <h3 id="success-product-name"><?= htmlspecialchars($product_name) ?></h3>
                    <p id="success-product-price">Price: ₹<?= htmlspecialchars($product_price) ?></p>
                </div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Payment Method:</div>
                <div id="payment-method"><?= htmlspecialchars($payment_method) ?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Customer Name:</div>
                <div id="customer-name"><?= htmlspecialchars($customer_name) ?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Shipping Address:</div>
                <div id="shipping-address"><?= htmlspecialchars($customer_address) ?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Pincode:</div>
                <div id="shipping-pincode"><?= htmlspecialchars($customer_pincode) ?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Expected Delivery:</div>
                <div id="delivery-date" style="color: #e91e63; font-weight: bold;"><?= htmlspecialchars($delivery_date) ?></div>
            </div>
        </div>
        
        <p>We've sent a confirmation email with your order details.</p>
        <a href="home1.php" class="home-btn">Back to Home</a>
    </div>
</body>
</html>

