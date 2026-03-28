<?php 
include("../config/db.php");

$id = $_GET['id'] ?? 0;

// Fetch booking with house details
$booking = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT b.*, h.title as house_title, h.price, h.location, h.image
    FROM bookings b 
    JOIN houses h ON b.house_id = h.id 
    WHERE b.id = '$id'
"));

if(!$booking){
    die("<div class='alert alert-danger'>Booking not found. <a href='../index.php'>Go Home</a></div>");
}

// Process demo payment
if($_POST){
    $method = mysqli_real_escape_string($conn, $_POST['method']);
    $amount = $booking['price'];
    $house_id = $booking['house_id'];
    
    // Update booking to paid
    mysqli_query($conn, "UPDATE bookings SET 
        amount = '$amount', 
        payment_method = '$method', 
        status = 'paid' 
        WHERE id = '$id'
    ");
    
    // ⭐ Mark house as rented (removed from available list)
    mysqli_query($conn, "UPDATE houses SET status = 'rented' WHERE id = '$house_id'");
    
    // Log activity
    mysqli_query($conn, "INSERT INTO activities(activity) VALUES('Demo payment of $amount RWF via $method for booking #$id')");
    
    header("Location: receipt.php?id=$id");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Payment | <?= htmlspecialchars($booking['house_title']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://fontsource.org/files/inter/400.css">
    <link rel="stylesheet" href="https://fontsource.org/files/inter/500.css">
    <link rel="stylesheet" href="https://fontsource.org/files/inter/600.css">
    <link rel="stylesheet" href="https://fontsource.org/files/inter/700.css">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background: url('https://image.qwenlm.ai/public_source/b6dfccd5-f523-4bbd-9c4f-1cb33b71a1eb/14c1a5be9-f960-4ead-a353-e1614401b140.png') no-repeat center center fixed;
            background-size: cover;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.85) 0%, rgba(30, 58, 138, 0.75) 100%);
            z-index: -1;
            backdrop-filter: blur(5px);
        }
        
        .glass-nav {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        
        .logo-glow {
            box-shadow: 0 0 30px rgba(37, 99, 235, 0.5);
        }
        
        .animate-fade-in {
            animation: fadeIn 0.6s ease-out;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .payment-method-card {
            transition: all 0.3s ease;
            cursor: pointer;
            border: 2px solid #e2e8f0;
        }
        
        .payment-method-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .payment-method-card.selected {
            border-color: #2563eb;
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.05) 0%, rgba(29, 78, 216, 0.05) 100%);
            box-shadow: 0 10px 30px rgba(37, 99, 235, 0.2);
        }
        
        .payment-method-card input[type="radio"] {
            display: none;
        }
        
        .btn-primary-gradient {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            transition: all 0.3s ease;
        }
        
        .btn-primary-gradient:hover {
            background: linear-gradient(135deg, #15803d 0%, #166534 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(22, 163, 74, 0.4);
        }
        
        .btn-outline-secondary {
            border: 2px solid #e2e8f0;
            transition: all 0.3s ease;
        }
        
        .btn-outline-secondary:hover {
            border-color: #2563eb;
            color: #2563eb;
            background: rgba(37, 99, 235, 0.05);
        }
        
        .amount-display {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        
        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .pulse-ring {
            animation: pulse 2s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(22, 163, 74, 0.7);
            }
            50% {
                box-shadow: 0 0 0 15px rgba(22, 163, 74, 0);
            }
        }
        
        .secure-badge {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
        }
        
        .step-indicator {
            position: relative;
        }
        
        .step-indicator::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 2px;
            background: #e2e8f0;
            z-index: 0;
        }
        
        .step-indicator .step {
            position: relative;
            z-index: 1;
        }
        
        .step-active {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            color: white;
        }
        
        .step-completed {
            background: #22c55e;
            color: white;
        }
        
        .step-inactive {
            background: #e2e8f0;
            color: #94a3b8;
        }
        
        .method-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .mtn-icon {
            background: linear-gradient(135deg, #ffcc00 0%, #ff9900 100%);
        }
        
        .airtel-icon {
            background: linear-gradient(135deg, #ff0000 0%, #cc0000 100%);
        }
        
        .bank-icon {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        }
        
        .cash-icon {
            background: linear-gradient(135deg, #64748b 0%, #475569 100%);
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Professional Navbar -->
    <nav class="glass-nav px-6 py-4 flex justify-between items-center sticky top-0 z-50">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-blue-800 rounded-xl flex items-center justify-center shadow-lg logo-glow">
                <i class="bi bi-house-heart-fill text-white text-lg"></i>
            </div>
            <h1 class="text-xl font-extrabold text-slate-800 tracking-tight">
                Rental<span class="text-blue-600">House</span>
            </h1>
        </div>
        
        <div class="hidden md:flex items-center gap-8">
            <a href="../index.php" class="text-sm font-semibold text-slate-600 hover:text-blue-600 transition">Home</a>
            <a href="../houses.php" class="text-sm font-semibold text-slate-600 hover:text-blue-600 transition">Properties</a>
            <a href="../about.php" class="text-sm font-semibold text-slate-600 hover:text-blue-600 transition">About</a>
            <a href="../contact.php" class="text-sm font-semibold text-slate-600 hover:text-blue-600 transition">Contact</a>
        </div>
        
        <a href="../index.php" class="text-sm font-semibold text-slate-600 hover:text-blue-600 transition flex items-center gap-2">
            <i class="bi bi-house"></i> Back to Home
        </a>
    </nav>

    <!-- Main Content -->
    <div class="min-h-screen flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-4xl animate-fade-in">
            <!-- Payment Card -->
            <div class="glass-card rounded-3xl overflow-hidden">
                <!-- Header -->
                <div class="bg-gradient-to-r from-emerald-600 to-green-800 px-8 py-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center floating pulse-ring">
                                <i class="bi bi-credit-card-2-front text-white text-2xl"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl font-extrabold text-white">Complete Payment</h2>
                                <p class="text-emerald-100 text-sm mt-1">Secure payment for your booking</p>
                            </div>
                        </div>
                        <div class="hidden sm:flex items-center gap-4 step-indicator">
                            <div class="step step-completed w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm">
                                <i class="bi bi-check"></i>
                            </div>
                            <div class="step step-active w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm">2</div>
                            <div class="step step-inactive w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm">3</div>
                        </div>
                    </div>
                </div>
                
                <!-- Content -->
                <div class="p-8">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <!-- Order Summary -->
                        <div class="lg:col-span-1 space-y-4">
                            <h3 class="font-bold text-lg text-slate-800 flex items-center gap-2">
                                <i class="bi bi-receipt text-blue-600"></i>
                                Order Summary
                            </h3>
                            
                            <!-- Property Image -->
                            <div class="rounded-2xl overflow-hidden border border-slate-200">
                                <img src="../uploads/houses/<?= htmlspecialchars($booking['image']) ?>" 
                                     class="w-full h-40 object-cover"
                                     alt="<?= htmlspecialchars($booking['house_title']) ?>"
                                     onerror="this.src='https://via.placeholder.com/400x200?text=Property+Image'">
                            </div>
                            
                            <!-- Property Details -->
                            <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200 space-y-3">
                                <div>
                                    <p class="text-xs text-slate-500 mb-1">Property</p>
                                    <p class="font-semibold text-slate-800 text-sm"><?= htmlspecialchars($booking['house_title']) ?></p>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-500 mb-1">Location</p>
                                    <p class="font-semibold text-slate-800 text-sm flex items-center gap-1">
                                        <i class="bi bi-geo-alt-fill text-blue-500"></i>
                                        <?= htmlspecialchars($booking['location']) ?>
                                    </p>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-500 mb-1">Booking ID</p>
                                    <p class="font-mono font-semibold text-slate-800 text-sm">#<?= str_pad($booking['id'], 6, '0', STR_PAD_LEFT) ?></p>
                                </div>
                                <div class="pt-3 border-t border-slate-200">
                                    <p class="text-xs text-slate-500 mb-1">Total Amount</p>
                                    <p class="text-2xl font-extrabold amount-display"><?= number_format($booking['price']) ?> RWF</p>
                                </div>
                            </div>
                            
                            <!-- Security Badge -->
                            <div class="secure-badge rounded-xl p-4 border border-green-200">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center">
                                        <i class="bi bi-shield-check text-white text-lg"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-green-800 text-sm">Secure Payment</p>
                                        <p class="text-xs text-green-600">Your transaction is protected</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Payment Form -->
                        <div class="lg:col-span-2">
                            <form method="POST" id="paymentForm">
                                <h3 class="font-bold text-lg text-slate-800 mb-4 flex items-center gap-2">
                                    <i class="bi bi-wallet2 text-blue-600"></i>
                                    Select Payment Method
                                </h3>
                                
                                <div class="space-y-3 mb-6">
                                    <!-- MTN Mobile Money -->
                                    <label class="payment-method-card rounded-2xl p-4 block">
                                        <input type="radio" name="method" value="MTN Mobile Money (Demo)" required>
                                        <div class="flex items-center gap-4">
                                            <div class="method-icon mtn-icon flex-shrink-0">
                                                <i class="bi bi-phone text-white text-xl"></i>
                                            </div>
                                            <div class="flex-1">
                                                <p class="font-semibold text-slate-800">MTN Mobile Money</p>
                                                <p class="text-xs text-slate-500">Demo: 078XXXXXXX</p>
                                            </div>
                                            <div class="w-6 h-6 rounded-full border-2 border-slate-300 flex items-center justify-center">
                                                <div class="w-3 h-3 rounded-full bg-blue-600 opacity-0 radio-indicator"></div>
                                            </div>
                                        </div>
                                    </label>
                                    
                                    <!-- Airtel Money -->
                                    <label class="payment-method-card rounded-2xl p-4 block">
                                        <input type="radio" name="method" value="Airtel Money (Demo)">
                                        <div class="flex items-center gap-4">
                                            <div class="method-icon airtel-icon flex-shrink-0">
                                                <i class="bi bi-phone text-white text-xl"></i>
                                            </div>
                                            <div class="flex-1">
                                                <p class="font-semibold text-slate-800">Airtel Money</p>
                                                <p class="text-xs text-slate-500">Demo: 079XXXXXXX</p>
                                            </div>
                                            <div class="w-6 h-6 rounded-full border-2 border-slate-300 flex items-center justify-center">
                                                <div class="w-3 h-3 rounded-full bg-blue-600 opacity-0 radio-indicator"></div>
                                            </div>
                                        </div>
                                    </label>
                                    
                                    <!-- Bank Transfer -->
                                    <label class="payment-method-card rounded-2xl p-4 block">
                                        <input type="radio" name="method" value="Bank Transfer (Demo)">
                                        <div class="flex items-center gap-4">
                                            <div class="method-icon bank-icon flex-shrink-0">
                                                <i class="bi bi-bank text-white text-xl"></i>
                                            </div>
                                            <div class="flex-1">
                                                <p class="font-semibold text-slate-800">Bank Transfer</p>
                                                <p class="text-xs text-slate-500">Demo: Account 1234567890</p>
                                            </div>
                                            <div class="w-6 h-6 rounded-full border-2 border-slate-300 flex items-center justify-center">
                                                <div class="w-3 h-3 rounded-full bg-blue-600 opacity-0 radio-indicator"></div>
                                            </div>
                                        </div>
                                    </label>
                                    
                                    <!-- Cash on Delivery -->
                                    <label class="payment-method-card rounded-2xl p-4 block">
                                        <input type="radio" name="method" value="Cash on Delivery (Demo)">
                                        <div class="flex items-center gap-4">
                                            <div class="method-icon cash-icon flex-shrink-0">
                                                <i class="bi bi-cash text-white text-xl"></i>
                                            </div>
                                            <div class="flex-1">
                                                <p class="font-semibold text-slate-800">Cash on Delivery</p>
                                                <p class="text-xs text-slate-500">Pay when you get the keys</p>
                                            </div>
                                            <div class="w-6 h-6 rounded-full border-2 border-slate-300 flex items-center justify-center">
                                                <div class="w-3 h-3 rounded-full bg-blue-600 opacity-0 radio-indicator"></div>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                
                                <!-- Demo Notice -->
                                <div class="bg-amber-50 rounded-xl p-4 border border-amber-200 mb-6">
                                    <div class="flex items-start gap-3">
                                        <i class="bi bi-info-circle text-amber-600 text-lg mt-0.5"></i>
                                        <div>
                                            <p class="text-sm font-semibold text-amber-800">Demo Mode</p>
                                            <p class="text-xs text-amber-700 mt-1">This is a demonstration payment. No real money will be charged. This is for testing purposes only.</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Terms -->
                                <div class="mb-6">
                                    <label class="flex items-start gap-3 cursor-pointer">
                                        <input type="checkbox" id="termsCheck" required class="mt-1 w-4 h-4 text-blue-600 rounded focus:ring-blue-500">
                                        <span class="text-sm text-slate-600">
                                            I confirm that I agree to the <a href="#" class="text-blue-600 hover:underline">Terms of Service</a> and <a href="#" class="text-blue-600 hover:underline">Payment Policy</a>. I understand this is a demo transaction.
                                        </span>
                                    </label>
                                </div>
                                
                                <!-- Submit Button -->
                                <button 
                                    type="submit" 
                                    id="submitBtn"
                                    class="btn-primary-gradient w-full text-white font-semibold py-4 rounded-xl shadow-lg flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed"
                                    disabled
                                >
                                    <i class="bi bi-lock"></i>
                                    <span>Pay <?= number_format($booking['price']) ?> RWF</span>
                                    <i class="bi bi-arrow-right"></i>
                                </button>
                                
                                <!-- Cancel Link -->
                                <a href="../index.php" class="btn-outline-secondary w-full text-slate-600 font-semibold py-3 rounded-xl flex items-center justify-center gap-2 mt-3">
                                    <i class="bi bi-x-circle"></i> Cancel Payment
                                </a>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Footer -->
                <div class="bg-slate-50 px-8 py-4 border-t border-slate-200">
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
                        <div class="flex items-center gap-4">
                            <span class="flex items-center gap-1">
                                <i class="bi bi-shield-check text-green-500"></i>
                                SSL Secured
                            </span>
                            <span class="flex items-center gap-1">
                                <i class="bi bi-credit-card text-blue-500"></i>
                                Demo Payment
                            </span>
                            <span class="flex items-center gap-1">
                                <i class="bi bi-clock text-amber-500"></i>
                                Instant Confirmation
                            </span>
                        </div>
                        <a href="../contact.php" class="text-blue-600 hover:text-blue-800 transition flex items-center gap-1">
                            <i class="bi bi-question-circle"></i> Need Help?
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Payment Methods Info -->
            <div class="glass-card rounded-2xl p-6 mt-6 animate-fade-in" style="animation-delay: 0.2s;">
                <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <i class="bi bi-info-circle text-blue-600"></i>
                    Payment Information
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-check-circle text-green-600"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-800">Instant Confirmation</p>
                            <p class="text-slate-500 text-xs">Your booking will be confirmed immediately after payment</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-shield text-blue-600"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-800">Secure Transaction</p>
                            <p class="text-slate-500 text-xs">Your payment information is protected and encrypted</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-receipt text-amber-600"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-800">Payment Receipt</p>
                            <p class="text-slate-500 text-xs">You'll receive a confirmation receipt after payment</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-headset text-purple-600"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-800">24/7 Support</p>
                            <p class="text-slate-500 text-xs">Contact us anytime if you need assistance</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Payment method selection
        const paymentCards = document.querySelectorAll('.payment-method-card');
        const submitBtn = document.getElementById('submitBtn');
        const termsCheck = document.getElementById('termsCheck');
        
        paymentCards.forEach(card => {
            card.addEventListener('click', function() {
                paymentCards.forEach(c => {
                    c.classList.remove('selected');
                    c.querySelector('.radio-indicator').classList.add('opacity-0');
                });
                this.classList.add('selected');
                this.querySelector('.radio-indicator').classList.remove('opacity-0');
                checkFormValidity();
            });
        });
        
        // Check form validity
        function checkFormValidity() {
            const methodSelected = document.querySelector('input[name="method"]:checked');
            const termsAccepted = termsCheck.checked;
            
            if(methodSelected && termsAccepted) {
                submitBtn.disabled = false;
            } else {
                submitBtn.disabled = true;
            }
        }
        
        termsCheck.addEventListener('change', checkFormValidity);
        
        // Form submission
        document.getElementById('paymentForm').addEventListener('submit', function(e) {
            const methodSelected = document.querySelector('input[name="method"]:checked');
            
            if(!methodSelected) {
                e.preventDefault();
                alert('Please select a payment method');
                return;
            }
            
            if(!termsCheck.checked) {
                e.preventDefault();
                alert('Please accept the terms and conditions');
                return;
            }
            
            // Show loading state
            submitBtn.innerHTML = `
                <i class="bi bi-hourglass-split animate-spin"></i>
                <span>Processing Payment...</span>
            `;
            submitBtn.disabled = true;
        });
        
        // Add animation to payment cards
        paymentCards.forEach((card, index) => {
            card.style.animationDelay = (index * 0.1) + 's';
        });
    </script>
</body>
</html>