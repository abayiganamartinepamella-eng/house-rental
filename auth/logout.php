
<?php
session_start();
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logging Out | RentalHouse</title>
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
            background: url('https://image.qwenlm.ai/public_source/b6dfccd5-f523-4bbd-9c4f-1cb33b71a1eb/161e96aae-c79a-4dc2-a392-82e3ed0bf2ca.png') no-repeat center center fixed;
            background-size: cover;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.9) 0%, rgba(30, 58, 138, 0.85) 50%, rgba(15, 23, 42, 0.9) 100%);
            z-index: -1;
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
        
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        
        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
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
        
        .pulse-ring {
            animation: pulse 2s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.1);
                opacity: 0.8;
            }
        }
        
        .countdown-circle {
            transition: all 0.3s ease;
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
        
        <a href="login.php" class="text-sm font-semibold text-slate-600 hover:text-blue-600 transition flex items-center gap-2">
            <i class="bi bi-box-arrow-in-right"></i> Login
        </a>
    </nav>

    <!-- Main Content -->
    <div class="min-h-screen flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-md animate-fade-in">
            <!-- Logout Card -->
            <div class="glass-card rounded-3xl overflow-hidden text-center">
                <!-- Header -->
                <div class="bg-gradient-to-r from-slate-600 to-slate-800 px-8 py-10">
                    <div class="w-20 h-20 bg-white/20 backdrop-blur rounded-full flex items-center justify-center mx-auto mb-4 floating pulse-ring">
                        <i class="bi bi-box-arrow-left text-white text-4xl"></i>
                    </div>
                    <h2 class="text-2xl font-extrabold text-white">You Have Been Logged Out</h2>
                    <p class="text-slate-300 text-sm mt-2">Thank you for using RentalHouse</p>
                </div>
                
                <!-- Content -->
                <div class="p-8">
                    <!-- Success Message -->
                    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-4 rounded-xl mb-6">
                        <div class="flex items-center justify-center gap-3">
                            <i class="bi bi-check-circle-fill text-xl"></i>
                            <span class="font-medium">Session ended successfully</span>
                        </div>
                    </div>
                    
                    <!-- Countdown -->
                    <div class="mb-6">
                        <p class="text-slate-600 text-sm mb-3">Redirecting to login page in</p>
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-600 to-blue-800 rounded-full text-white text-2xl font-bold shadow-lg countdown-circle" id="countdown">
                            3
                        </div>
                    </div>
                    
                    <!-- Progress Bar -->
                    <div class="w-full bg-slate-200 rounded-full h-2 mb-6 overflow-hidden">
                        <div class="bg-gradient-to-r from-blue-600 to-blue-800 h-2 rounded-full transition-all duration-1000" id="progressBar" style="width: 100%"></div>
                    </div>
                    
                    <!-- Manual Redirect -->
                    <div class="space-y-3">
                        <a href="login.php" class="btn-primary-gradient w-full text-white font-semibold py-3 rounded-xl shadow-lg flex items-center justify-center gap-2">
                            <i class="bi bi-box-arrow-in-right"></i> Go to Login Now
                        </a>
                        <a href="../index.php" class="w-full text-slate-600 font-semibold py-3 rounded-xl border-2 border-slate-200 hover:border-blue-600 hover:text-blue-600 transition flex items-center justify-center gap-2">
                            <i class="bi bi-house"></i> Return to Homepage
                        </a>
                    </div>
                </div>
                
                <!-- Footer -->
                <div class="bg-slate-50 px-8 py-4 border-t border-slate-200">
                    <p class="text-slate-500 text-xs">
                        <i class="bi bi-shield-check me-1"></i>
                        Your session has been securely terminated
                    </p>
                </div>
            </div>
            
            <!-- Additional Info -->
            <div class="text-center mt-6">
                <p class="text-white/60 text-sm">
                    <i class="bi bi-info-circle me-1"></i>
                    For security reasons, please close your browser when finished
                </p>
            </div>
        </div>
    </div>

    <script>
        // Countdown timer
        let countdown = 3;
        const countdownElement = document.getElementById('countdown');
        const progressBar = document.getElementById('progressBar');
        
        const countdownInterval = setInterval(() => {
            countdown--;
            countdownElement.textContent = countdown;
            progressBar.style.width = (countdown / 3 * 100) + '%';
            
            if (countdown <= 0) {
                clearInterval(countdownInterval);
                window.location.href = 'login.php';
            }
        }, 1000);
        
        // Clear interval on manual navigation
        document.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                clearInterval(countdownInterval);
            });
        });
        
        // Add animation to countdown circle
        setInterval(() => {
            countdownElement.classList.add('countdown-circle');
            setTimeout(() => {
                countdownElement.classList.remove('countdown-circle');
            }, 300);
        }, 1000);
    </script>
</body>
</html>
