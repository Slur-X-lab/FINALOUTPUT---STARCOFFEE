<?php
require_once 'config.php';
session_start();

// This page handles the return from payment gateways (GCash/PayMaya)
// In a real implementation, you would verify payment status with the gateway's API

$payment_status = $_GET['status'] ?? 'pending'; // success, failed, cancelled
$transaction_id = $_GET['transaction_id'] ?? null;

// Retrieve pending order from session
$orderData = null;
if (isset($_SESSION['pending_order'])) {
    $orderData = json_decode($_SESSION['pending_order'], true);
}

// Also check sessionStorage data (passed via JavaScript)
if (!$orderData && isset($_POST['order_data'])) {
    $orderData = json_decode($_POST['order_data'], true);
}

if (!$orderData) {
    header('Location: order.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="assets/img/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
    <title>Payment Processing - STARCOFFEE</title>
    <style>
        .payment-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            margin-top: 80px;
        }
        
        .payment-box {
            background: var(--dark-color);
            border-radius: 30px;
            padding: 50px 40px;
            max-width: 600px;
            width: 100%;
            text-align: center;
        }
        
        .payment-icon {
            width: 120px;
            height: 120px;
            margin: 0 auto 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: var(--white-color);
        }
        
        .payment-icon.processing {
            background: linear-gradient(135deg, #2196f3, #1976d2);
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .payment-title {
            color: var(--white-color);
            font-size: 2rem;
            font-family: var(--second-font);
            margin-bottom: 15px;
        }
        
        .payment-text {
            color: var(--text-color);
            font-size: 1.1rem;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        
        .payment-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }
        
        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: var(--font-semi-bold);
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn-primary {
            background: var(--first-color);
            color: var(--white-color);
        }
        
        .btn-primary:hover {
            background: var(--first-color-alt);
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: var(--white-color);
        }
        
        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.15);
        }
    </style>
</head>
<body>
    <header class="header" id="header">
        <nav class="nav container">
            <a href="index.php" class="nav--logo">STARCOFFEE</a>
            <div class="nav--menu" id="nav-menu">
                <ul class="nav--list">
                    <li><a href="index.php#home" class="nav--link">HOME</a></li>
                    <li><a href="index.php#popular" class="nav--link">POPULAR</a></li>
                    <li><a href="index.php#about" class="nav--link">ABOUT US</a></li>
                    <li><a href="index.php#products" class="nav--link">PRODUCTS</a></li>
                    <li><a href="index.php#contact" class="nav--link">CONTACT</a></li>
                </ul>
                <div class="nav--close" id="nav-close">
                    <i class="ri-close-large-line"></i>
                </div>
            </div>
            <div class="nav--toggle" id="nav-toggle">
                <i class="ri-apps-2-fill"></i>
            </div>
        </nav>
    </header>

    <main class="main">
        <div class="payment-container">
            <div class="payment-box">
                <div class="payment-icon processing">
                    <i class="ri-loader-4-line"></i>
                </div>
                <h1 class="payment-title">Processing Payment</h1>
                <p class="payment-text">
                    Please wait while we verify your payment and process your order...
                </p>
            </div>
        </div>
    </main>

    <script src="assets/js/main.js"></script>
    <script>
        // Get pending order from sessionStorage
        const pendingOrder = sessionStorage.getItem('pendingOrder');
        
        if (pendingOrder) {
            const orderData = JSON.parse(pendingOrder);
            
            // Process the order
            fetch('process_order.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(orderData)
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    // Store order details for receipt page
                    localStorage.setItem('lastOrder', JSON.stringify(result.order));
                    localStorage.removeItem('coffeeCart');
                    sessionStorage.removeItem('pendingOrder');
                    
                    // Redirect to order confirmation
                    window.location.href = 'order_confirmation.php?order=' + result.order_number;
                } else {
                    alert('Failed to process order. Please contact support.');
                    window.location.href = 'order.php';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please contact support.');
                window.location.href = 'order.php';
            });
        } else {
            // No pending order found
            window.location.href = 'order.php';
        }
    </script>
</body>
</html>