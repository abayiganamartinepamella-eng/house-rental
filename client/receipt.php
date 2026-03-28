
<?php 
include("../config/db.php");
$id = $_GET['id'] ?? 0;

$booking = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT b.*, h.title as house_title, h.location, h.image
    FROM bookings b 
    JOIN houses h ON b.house_id = h.id 
    WHERE b.id = '$id'
"));

if(!$booking){
    die("<div class='alert alert-danger'>Booking not found. <a href='../index.php'>Go Home</a></div>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful | <?= htmlspecialchars($booking['house_title']) ?></title>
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
        
        .animate-scale-in {
            animation: scaleIn 0.5s ease-out;
        }
        
        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        .animate-bounce-in {
            animation: bounceIn 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }
        
        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.3);
            }
            50% {
                transform: scale(1.05);
            }
            70% {
                transform: scale(0.9);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        .success-checkmark {
            width: 120px;
            height: 120px;
            margin: 0 auto;
            position: relative;
        }
        
        .success-checkmark .check-icon {
            width: 120px;
            height: 120px;
            position: relative;
            border-radius: 50%;
            box-sizing: content-box;
            border: 4px solid #22c55e;
        }
        
        .success-checkmark .check-icon::before {
            top: 3px;
            left: -2px;
            width: 30px;
            transform-origin: 100% 50%;
            border-radius: 100px 0 0 100px;
        }
        
        .success-checkmark .check-icon::after {
            top: 0;
            left: 30px;
            width: 60px;
            transform-origin: 0 50%;
            border-radius: 0 100px 100px 0;
            animation: rotate-circle 4.25s ease-in;
        }
        
        .success-checkmark .check-icon .icon-line {
            height: 5px;
            background-color: #22c55e;
            display: block;
            border-radius: 2px;
            position: absolute;
            z-index: 10;
        }
        
        .success-checkmark .check-icon .icon-line.line-tip {
            top: 46px;
            left: 14px;
            width: 25px;
            transform: rotate(45deg);
            animation: icon-line-tip 0.75s;
        }
        
        .success-checkmark .check-icon .icon-line.line-long {
            top: 38px;
            right: 8px;
            width: 47px;
            transform: rotate(-45deg);
            animation: icon-line-long 0.75s;
        }
        
        @keyframes rotate-circle {
            0% { transform: rotate(-45deg); }
            5% { transform: rotate(-45deg); }
            12% { transform: rotate(-405deg); }
            100% { transform: rotate(-405deg); }
        }
        
        @keyframes icon-line-tip {
            0% { width: 0; left: 1px; top: 19px; }
            54% { width: 0; left: 1px; top: 19px; }
            70% { width: 50px; left: -8px; top: 37px; }
            84% { width: 17px; left: 21px; top: 48px; }
            100% { width: 25px; left: 14px; top: 46px; }
        }
        
        @keyframes icon-line-long {
            0% { width: 0; right: 46px; top: 54px; }
            65% { width: 0; right: 46px; top: 54px; }
            84% { width: 55px; right: 0px; top: 35px; }
            100% { width: 47px; right: 8px; top: 38px; }
        }
        
        .confetti {
            position: fixed;
            width: 10px;
            height: 10px;
            background-color: #f00;
            animation: confetti-fall 3s linear infinite;
        }
        
        @keyframes confetti-fall {
            0% {
                transform: translateY(-100vh) rotate(0deg);
                opacity: 1;
            }
            100% {
                transform: translateY(100vh) rotate(720deg);
                opacity: 0;
            }
        }
        
        .btn-primary-gradient {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            transition: all 0.3s ease;
        }
        
        .btn-primary-gradient:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.4);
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
        
        .receipt-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px dashed #e2e8f0;
        }
        
        .receipt-item:last-child {
            border-bottom: none;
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
                box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
            }
            50% {
                box-shadow: 0 0 0 20px rgba(34, 197, 94, 0);
            }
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
        <div class="w-full max-w-2xl animate-fade-in">
            <!-- Success Card -->
            <div class="glass-card rounded-3xl overflow-hidden">
                <!-- Header -->
                <div class="bg-gradient-to-r from-green-600 to-emerald-800 px-8 py-8 text-center">
                    <div class="success-checkmark animate-bounce-in">
                        <div class="check-icon pulse-ring">
                            <span class="icon-line line-tip"></span>
                            <span class="icon-line line-long"></span>
                        </div>
                    </div>
                    <h2 class="text-2xl font-extrabold text-white mt-4">Payment Successful!</h2>
                    <p class="text-green-100 text-sm mt-2">Your booking has been confirmed</p>
                </div>
                
                <!-- Content -->
                <div class="p-8">
                    <!-- Booking Reference -->
                    <div class="text-center mb-6">
                        <p class="text-slate-500 text-sm mb-1">Booking Reference</p>
                        <p class="text-3xl font-mono font-extrabold text-slate-800">#<?= str_pad($booking['id'], 6, '0', STR_PAD_LEFT) ?></p>
                    </div>
                    
                    <!-- Property Image -->
                    <div class="rounded-2xl overflow-hidden mb-6 border border-slate-200">
                        <img src="../uploads/houses/<?= htmlspecialchars($booking['image']) ?>" 
                             class="w-full h-40 object-cover"
                             alt="<?= htmlspecialchars($booking['house_title']) ?>"
                             onerror="this.src='https://via.placeholder.com/400x200?text=Property+Image'">
                    </div>
                    
                    <!-- Receipt Details -->
                    <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200 mb-6">
                        <h3 class="font-bold text-lg text-slate-800 mb-4 flex items-center gap-2">
                            <i class="bi bi-receipt text-blue-600"></i>
                            Payment Receipt
                        </h3>
                        
                        <div class="space-y-3">
                            <div class="receipt-item">
                                <span class="text-slate-500 text-sm">Property</span>
                                <span class="font-semibold text-slate-800 text-right"><?= htmlspecialchars($booking['house_title']) ?></span>
                            </div>
                            <div class="receipt-item">
                                <span class="text-slate-500 text-sm">Location</span>
                                <span class="font-semibold text-slate-800 text-right"><?= htmlspecialchars($booking['location']) ?></span>
                            </div>
                            <div class="receipt-item">
                                <span class="text-slate-500 text-sm">Client Name</span>
                                <span class="font-semibold text-slate-800 text-right"><?= htmlspecialchars($booking['client_name']) ?></span>
                            </div>
                            <div class="receipt-item">
                                <span class="text-slate-500 text-sm">Payment Method</span>
                                <span class="font-semibold text-slate-800 text-right">
                                    <i class="bi bi-credit-card text-blue-500 me-1"></i>
                                    <?= htmlspecialchars($booking['payment_method'] ?? 'Demo Payment') ?>
                                </span>
                            </div>
                            <div class="receipt-item">
                                <span class="text-slate-500 text-sm">Transaction Date</span>
                                <span class="font-semibold text-slate-800 text-right"><?= date('M d, Y') ?></span>
                            </div>
                            <div class="receipt-item pt-4 border-t-2 border-slate-300">
                                <span class="text-slate-700 font-semibold">Total Amount</span>
                                <span class="text-2xl font-extrabold text-green-600"><?= number_format($booking['amount']) ?> RWF</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Status Badge -->
                    <div class="flex items-center justify-center gap-3 mb-6">
                        <div class="flex items-center gap-2 bg-green-100 text-green-700 px-4 py-2 rounded-full">
                            <i class="bi bi-check-circle-fill text-lg"></i>
                            <span class="font-semibold text-sm">PAYMENT CONFIRMED</span>
                        </div>
                        <div class="flex items-center gap-2 bg-blue-100 text-blue-700 px-4 py-2 rounded-full">
                            <i class="bi bi-shield-check text-lg"></i>
                            <span class="font-semibold text-sm">BOOKING SECURED</span>
                        </div>
                    </div>
                    
                    <!-- Demo Notice -->
                    <div class="bg-amber-50 rounded-xl p-4 border border-amber-200 mb-6">
                        <div class="flex items-start gap-3">
                            <i class="bi bi-info-circle text-amber-600 text-lg mt-0.5"></i>
                            <div>
                                <p class="text-sm font-semibold text-amber-800">Demo Mode</p>
                                <p class="text-xs text-amber-700 mt-1">This is a demonstration receipt. No real transaction occurred. This is for testing purposes only.</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="space-y-3">
                        <a href="../index.php" class="btn-primary-gradient w-full text-white font-semibold py-4 rounded-xl shadow-lg flex items-center justify-center gap-2">
                            <i class="bi bi-house"></i> Back to Home
                        </a>
                        <a href="../contact.php" class="btn-outline-secondary w-full text-slate-600 font-semibold py-3 rounded-xl flex items-center justify-center gap-2">
                            <i class="bi bi-headset"></i> Contact Support
                        </a>
                    </div>
                    
                    <!-- Additional Info -->
                    <div class="mt-6 text-center">
                        <p class="text-slate-500 text-xs">
                            <i class="bi bi-envelope me-1"></i>
                            A confirmation email has been sent to your registered email
                        </p>
                    </div>
                </div>
                
                <!-- Footer -->
                <div class="bg-slate-50 px-8 py-4 border-t border-slate-200">
                    <div class="flex items-center justify-between text-xs text-slate-500">
                        <span>
                            <i class="bi bi-shield-check text-green-500 me-1"></i>
                            Secure Transaction
                        </span>
                        <span>
                            Transaction ID: <?= uniqid('TXN-') ?>
                        </span>
                    </div>
                </div>
            </div>
            
            <!-- Next Steps -->
            <div class="glass-card rounded-2xl p-6 mt-6 animate-fade-in" style="animation-delay: 0.2s;">
                <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <i class="bi bi-list-check text-blue-600"></i>
                    What's Next?
                </h3>
                <div class="space-y-3">
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="text-green-600 text-xs font-bold">1</span>
                        </div>
                        <p class="text-sm text-slate-600">You will receive a confirmation email shortly with your booking details</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="text-green-600 text-xs font-bold">2</span>
                        </div>
                        <p class="text-sm text-slate-600">Our team will contact you within 24 hours to schedule a property viewing</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="text-green-600 text-xs font-bold">3</span>
                        </div>
                        <p class="text-sm text-slate-600">Prepare required documents for the rental agreement signing</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Confetti Effect -->
    <div id="confetti-container"></div>

    <script>
        // Create confetti
        function createConfetti() {
            const colors = ['#22c55e', '#2563eb', '#eab308', '#ef4444', '#8b5cf6', '#ec4899'];
            const container = document.getElementById('confetti-container');
            
            for(let i = 0; i < 50; i++) {
                const confetti = document.createElement('div');
                confetti.className = 'confetti';
                confetti.style.left = Math.random() * 100 + 'vw';
                confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                confetti.style.animationDelay = Math.random() * 3 + 's';
                confetti.style.animationDuration = (Math.random() * 2 + 2) + 's';
                container.appendChild(confetti);
            }
        }
        
        // Start confetti on page load
        createConfetti();
        
        // Stop confetti after 5 seconds
        setTimeout(() => {
            document.getElementById('confetti-container').innerHTML = '';
        }, 5000);
    </script>
</body>
</html>
