
<?php
session_start();
include("config/db.php");

// Get statistics for about page
$total_properties = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM houses WHERE status = 'available'"))['count'] ?? 0;
$total_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings WHERE status = 'paid'"))['count'] ?? 0;
$total_clients = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role = 'client'"))['count'] ?? 0;
$years_experience = 5; // You can change this
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | RentalHouse</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://fontsource.org/files/inter/400.css">
    <link rel="stylesheet" href="https://fontsource.org/files/inter/500.css">
    <link rel="stylesheet" href="https://fontsource.org/files/inter/600.css">
    <link rel="stylesheet" href="https://fontsource.org/files/inter/700.css">
    <link rel="stylesheet" href="https://fontsource.org/files/inter/800.css">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
        }
        
        .glass-nav {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }
        
        .logo-glow {
            box-shadow: 0 0 40px rgba(37, 99, 235, 0.6);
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
        
        .pulse-dot {
            animation: pulse 2s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% {
                opacity: 1;
                transform: scale(1);
            }
            50% {
                opacity: 0.5;
                transform: scale(1.2);
            }
        }
        
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        
        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 50%, #ec4899 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .btn-primary-gradient {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            transition: all 0.3s ease;
        }
        
        .btn-primary-gradient:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(59, 130, 246, 0.4);
        }
        
        .stat-card {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%);
            border: 1px solid rgba(59, 130, 246, 0.2);
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(59, 130, 246, 0.2);
            border-color: rgba(59, 130, 246, 0.4);
        }
        
        .feature-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 1.5rem;
            transition: all 0.3s ease;
        }
        
        .feature-card:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(59, 130, 246, 0.3);
            transform: translateY(-5px);
        }
        
        .team-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .team-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
        }
        
        .nav-link-hover {
            position: relative;
        }
        
        .nav-link-hover::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6);
            transition: width 0.3s ease;
        }
        
        .nav-link-hover:hover::after {
            width: 100%;
        }
        
        .timeline-item {
            position: relative;
            padding-left: 2.5rem;
            padding-bottom: 2rem;
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 2px;
            background: linear-gradient(180deg, #3b82f6 0%, rgba(59, 130, 246, 0.2) 100%);
        }
        
        .timeline-item::after {
            content: '';
            position: absolute;
            left: -4px;
            top: 0;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #3b82f6;
            box-shadow: 0 0 10px rgba(59, 130, 246, 0.6);
        }
        
        .timeline-item:last-child::before {
            bottom: auto;
            height: 20px;
        }
        
        .scrollbar-custom::-webkit-scrollbar {
            width: 6px;
        }
        
        .scrollbar-custom::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 3px;
        }
        
        .scrollbar-custom::-webkit-scrollbar-thumb {
            background: rgba(59, 130, 246, 0.5);
            border-radius: 3px;
        }
        
        .scrollbar-custom::-webkit-scrollbar-thumb:hover {
            background: rgba(59, 130, 246, 0.7);
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Professional Navbar -->
    <nav class="glass-nav px-6 py-4 flex justify-between items-center sticky top-0 z-50">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-purple-600 rounded-xl flex items-center justify-center shadow-lg logo-glow">
                <i class="bi bi-house-heart-fill text-white text-lg"></i>
            </div>
            <h1 class="text-xl font-extrabold text-slate-800 tracking-tight">
                Rental<span class="text-blue-600">House</span>
            </h1>
        </div>
        
        <div class="hidden md:flex items-center gap-8">
            <a href="index.php" class="nav-link-hover text-sm font-semibold text-slate-600">Home</a>
            <a href="houses.php" class="nav-link-hover text-sm font-semibold text-slate-600">Properties</a>
            <a href="about.php" class="nav-link-hover text-sm font-semibold text-blue-600">About</a>
            <a href="contact.php" class="nav-link-hover text-sm font-semibold text-slate-600">Contact</a>
        </div>
        
        <div class="flex items-center gap-4">
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="client/dashboard.php" class="text-sm font-semibold text-slate-600 hover:text-blue-600 transition flex items-center gap-2">
                    <i class="bi bi-person-circle"></i>
                    <span class="hidden sm:inline"><?= htmlspecialchars($_SESSION['name']) ?></span>
                </a>
                <a href="auth/logout.php" class="btn-primary-gradient text-white font-semibold px-5 py-2.5 rounded-xl shadow-md">
                    Logout
                </a>
            <?php else: ?>
                <a href="auth/login.php" class="text-sm font-semibold text-slate-600 hover:text-blue-600 transition">
                    Login
                </a>
                <a href="auth/register.php" class="btn-primary-gradient text-white font-semibold px-5 py-2.5 rounded-xl shadow-md">
                    Get Started
                </a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative py-20 px-6 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-transparent to-[#1a1a2e]"></div>
        <div class="max-w-7xl mx-auto relative z-10">
            <div class="text-center mb-16 animate-fade-in">
                <div class="inline-flex items-center gap-2 bg-blue-500/10 border border-blue-500/20 rounded-full px-4 py-2 mb-6">
                    <span class="w-2 h-2 bg-blue-500 rounded-full pulse-dot"></span>
                    <span class="text-sm text-blue-400 font-medium">Welcome to RentalHouse</span>
                </div>
                <h1 class="text-5xl md:text-6xl font-extrabold text-white mb-6">
                    About <span class="gradient-text">Our Company</span>
                </h1>
                <p class="text-xl text-slate-400 max-w-3xl mx-auto">
                    We're dedicated to helping you find the perfect rental home with ease, transparency, and trust.
                </p>
            </div>
            
            <!-- Statistics -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-16">
                <div class="stat-card rounded-2xl p-6 text-center animate-fade-in" style="animation-delay: 0.1s;">
                    <div class="text-4xl md:text-5xl font-extrabold gradient-text mb-2"><?= $total_properties ?>+</div>
                    <p class="text-slate-400">Available Properties</p>
                </div>
                <div class="stat-card rounded-2xl p-6 text-center animate-fade-in" style="animation-delay: 0.2s;">
                    <div class="text-4xl md:text-5xl font-extrabold gradient-text mb-2"><?= $total_bookings ?>+</div>
                    <p class="text-slate-400">Successful Bookings</p>
                </div>
                <div class="stat-card rounded-2xl p-6 text-center animate-fade-in" style="animation-delay: 0.3s;">
                    <div class="text-4xl md:text-5xl font-extrabold gradient-text mb-2"><?= $total_clients ?>+</div>
                    <p class="text-slate-400">Happy Clients</p>
                </div>
                <div class="stat-card rounded-2xl p-6 text-center animate-fade-in" style="animation-delay: 0.4s;">
                    <div class="text-4xl md:text-5xl font-extrabold gradient-text mb-2"><?= $years_experience ?>+</div>
                    <p class="text-slate-400">Years Experience</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Story -->
    <section class="py-20 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="animate-fade-in">
                    <div class="inline-flex items-center gap-2 bg-purple-500/10 border border-purple-500/20 rounded-full px-4 py-2 mb-6">
                        <i class="bi bi-book text-purple-400"></i>
                        <span class="text-sm text-purple-400 font-medium">Our Story</span>
                    </div>
                    <h2 class="text-4xl font-extrabold text-white mb-6">
                        Building Trust, <span class="gradient-text">One Home at a Time</span>
                    </h2>
                    <p class="text-slate-400 mb-6 leading-relaxed">
                        Founded with a vision to revolutionize the rental experience, RentalHouse has grown from a small startup to a leading property rental platform. We believe that finding a home should be simple, transparent, and stress-free.
                    </p>
                    <p class="text-slate-400 mb-6 leading-relaxed">
                        Our team of dedicated professionals works tirelessly to ensure every client finds their perfect match. We've built a reputation for integrity, quality service, and customer satisfaction.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="houses.php" class="btn-primary-gradient text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2">
                            <i class="bi bi-house"></i>
                            <span>Browse Properties</span>
                        </a>
                        <a href="contact.php" class="text-slate-400 hover:text-white font-semibold px-6 py-3 rounded-xl border border-white/10 hover:bg-white/5 flex items-center gap-2 transition">
                            <i class="bi bi-envelope"></i>
                            <span>Contact Us</span>
                        </a>
                    </div>
                </div>
                <div class="relative animate-fade-in" style="animation-delay: 0.2s;">
                    <div class="glass-card rounded-3xl overflow-hidden">
                        <div class="aspect-video bg-gradient-to-br from-blue-500/20 to-purple-500/20 flex items-center justify-center">
                            <i class="bi bi-building text-8xl text-blue-400/50"></i>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-500 rounded-xl flex items-center justify-center">
                                    <i class="bi bi-award text-white text-xl"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-white">Trusted Platform</p>
                                    <p class="text-sm text-slate-400">Verified properties & secure transactions</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="absolute -bottom-6 -right-6 w-32 h-32 bg-blue-500/20 rounded-full blur-3xl"></div>
                    <div class="absolute -top-6 -left-6 w-32 h-32 bg-purple-500/20 rounded-full blur-3xl"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="py-20 px-6 bg-gradient-to-b from-transparent via-blue-500/5 to-transparent">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12 animate-fade-in">
                <h2 class="text-4xl font-extrabold text-white mb-4">
                    Our <span class="gradient-text">Mission & Vision</span>
                </h2>
                <p class="text-slate-400 max-w-2xl mx-auto">
                    Guided by principles that put our clients first
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="glass-card rounded-2xl p-8 animate-fade-in" style="animation-delay: 0.1s;">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mb-6">
                        <i class="bi bi-bullseye text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-4">Our Mission</h3>
                    <p class="text-slate-400 leading-relaxed">
                        To provide a seamless, transparent, and trustworthy platform that connects renters with quality properties, making the rental process simple and enjoyable for everyone.
                    </p>
                </div>
                
                <div class="glass-card rounded-2xl p-8 animate-fade-in" style="animation-delay: 0.2s;">
                    <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6">
                        <i class="bi bi-eye text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-4">Our Vision</h3>
                    <p class="text-slate-400 leading-relaxed">
                        To become the most trusted and innovative rental platform, setting new standards for customer service, property quality, and technological excellence in the real estate industry.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values -->
    <section class="py-20 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12 animate-fade-in">
                <h2 class="text-4xl font-extrabold text-white mb-4">
                    Our <span class="gradient-text">Core Values</span>
                </h2>
                <p class="text-slate-400 max-w-2xl mx-auto">
                    The principles that guide everything we do
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="feature-card animate-fade-in" style="animation-delay: 0.1s;">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500/20 to-blue-600/20 rounded-xl flex items-center justify-center mb-4">
                        <i class="bi bi-shield-check text-blue-400 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Trust & Integrity</h3>
                    <p class="text-slate-400 text-sm">We build relationships based on honesty, transparency, and ethical business practices.</p>
                </div>
                
                <div class="feature-card animate-fade-in" style="animation-delay: 0.2s;">
                    <div class="w-12 h-12 bg-gradient-to-br from-green-500/20 to-green-600/20 rounded-xl flex items-center justify-center mb-4">
                        <i class="bi bi-heart text-green-400 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Customer First</h3>
                    <p class="text-slate-400 text-sm">Your satisfaction is our priority. We go above and beyond to meet your needs.</p>
                </div>
                
                <div class="feature-card animate-fade-in" style="animation-delay: 0.3s;">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500/20 to-purple-600/20 rounded-xl flex items-center justify-center mb-4">
                        <i class="bi bi-lightbulb text-purple-400 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Innovation</h3>
                    <p class="text-slate-400 text-sm">We continuously improve our platform with cutting-edge technology and features.</p>
                </div>
                
                <div class="feature-card animate-fade-in" style="animation-delay: 0.4s;">
                    <div class="w-12 h-12 bg-gradient-to-br from-amber-500/20 to-amber-600/20 rounded-xl flex items-center justify-center mb-4">
                        <i class="bi bi-people text-amber-400 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Community</h3>
                    <p class="text-slate-400 text-sm">We foster a sense of community among renters and property owners.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="py-20 px-6 bg-gradient-to-b from-transparent via-purple-500/5 to-transparent">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12 animate-fade-in">
                <h2 class="text-4xl font-extrabold text-white mb-4">
                    Why <span class="gradient-text">Choose Us</span>
                </h2>
                <p class="text-slate-400 max-w-2xl mx-auto">
                    What makes RentalHouse the preferred choice for renters
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="glass-card rounded-2xl p-6 animate-fade-in" style="animation-delay: 0.1s;">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-blue-500/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-check-circle text-blue-400 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-white mb-2">Verified Properties</h3>
                            <p class="text-slate-400 text-sm">All our properties are thoroughly verified to ensure quality and authenticity.</p>
                        </div>
                    </div>
                </div>
                
                <div class="glass-card rounded-2xl p-6 animate-fade-in" style="animation-delay: 0.2s;">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-green-500/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-shield text-green-400 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-white mb-2">Secure Transactions</h3>
                            <p class="text-slate-400 text-sm">Your payments and personal information are protected with enterprise-grade security.</p>
                        </div>
                    </div>
                </div>
                
                <div class="glass-card rounded-2xl p-6 animate-fade-in" style="animation-delay: 0.3s;">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-purple-500/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-headset text-purple-400 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-white mb-2">24/7 Support</h3>
                            <p class="text-slate-400 text-sm">Our dedicated support team is always available to assist you with any questions.</p>
                        </div>
                    </div>
                </div>
                
                <div class="glass-card rounded-2xl p-6 animate-fade-in" style="animation-delay: 0.4s;">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-amber-500/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-graph-up text-amber-400 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-white mb-2">Transparent Pricing</h3>
                            <p class="text-slate-400 text-sm">No hidden fees. What you see is what you pay. Complete price transparency.</p>
                        </div>
                    </div>
                </div>
                
                <div class="glass-card rounded-2xl p-6 animate-fade-in" style="animation-delay: 0.5s;">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-red-500/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-lightning text-red-400 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-white mb-2">Quick Booking</h3>
                            <p class="text-slate-400 text-sm">Streamlined booking process. Find and book your ideal home in minutes.</p>
                        </div>
                    </div>
                </div>
                
                <div class="glass-card rounded-2xl p-6 animate-fade-in" style="animation-delay: 0.6s;">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-cyan-500/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-phone text-cyan-400 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-white mb-2">Easy Communication</h3>
                            <p class="text-slate-400 text-sm">Direct communication with property owners and our support team.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Journey -->
    <section class="py-20 px-6">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-12 animate-fade-in">
                <h2 class="text-4xl font-extrabold text-white mb-4">
                    Our <span class="gradient-text">Journey</span>
                </h2>
                <p class="text-slate-400 max-w-2xl mx-auto">
                    Milestones that shaped our growth
                </p>
            </div>
            
            <div class="space-y-0">
                <div class="timeline-item animate-fade-in" style="animation-delay: 0.1s;">
                    <div class="glass-card rounded-2xl p-6">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                <span class="text-white font-bold">2019</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-white mb-2">Company Founded</h3>
                                <p class="text-slate-400 text-sm">RentalHouse was established with a mission to transform the rental experience in Rwanda.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="timeline-item animate-fade-in" style="animation-delay: 0.2s;">
                    <div class="glass-card rounded-2xl p-6">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                <span class="text-white font-bold">2020</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-white mb-2">Digital Platform Launch</h3>
                                <p class="text-slate-400 text-sm">Launched our online platform, making property search and booking accessible to everyone.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="timeline-item animate-fade-in" style="animation-delay: 0.3s;">
                    <div class="glass-card rounded-2xl p-6">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                <span class="text-white font-bold">2022</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-white mb-2">1000+ Properties</h3>
                                <p class="text-slate-400 text-sm">Reached a milestone of over 1000 verified properties on our platform.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="timeline-item animate-fade-in" style="animation-delay: 0.4s;">
                    <div class="glass-card rounded-2xl p-6">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                <span class="text-white font-bold">2024</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-white mb-2">AI-Powered Features</h3>
                                <p class="text-slate-400 text-sm">Introduced AI assistant and advanced search features to enhance user experience.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="timeline-item" style="animation-delay: 0.5s;">
                    <div class="glass-card rounded-2xl p-6">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                <span class="text-white font-bold">Future</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-white mb-2">Continued Growth</h3>
                                <p class="text-slate-400 text-sm">Expanding our services and reaching more customers across the region.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 px-6">
        <div class="max-w-4xl mx-auto">
            <div class="glass-card rounded-3xl overflow-hidden animate-fade-in">
                <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-8 py-12 text-center">
                    <h2 class="text-3xl md:text-4xl font-extrabold text-white mb-4">
                        Ready to Find Your Perfect Home?
                    </h2>
                    <p class="text-blue-100 mb-8 max-w-2xl mx-auto">
                        Join thousands of satisfied renters who found their dream home through RentalHouse. Start your journey today.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="houses.php" class="bg-white text-blue-600 font-semibold px-8 py-4 rounded-xl flex items-center justify-center gap-2 hover:bg-blue-50 transition">
                            <i class="bi bi-house"></i>
                            <span>Browse Properties</span>
                        </a>
                        <a href="contact.php" class="bg-white/10 text-white font-semibold px-8 py-4 rounded-xl flex items-center justify-center gap-2 hover:bg-white/20 transition border border-white/20">
                            <i class="bi bi-envelope"></i>
                            <span>Contact Us</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-900/80 backdrop-blur border-t border-white/10 py-12 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-purple-600 rounded-xl flex items-center justify-center">
                            <i class="bi bi-house-heart-fill text-white text-lg"></i>
                        </div>
                        <h3 class="text-xl font-extrabold text-white">RentalHouse</h3>
                    </div>
                    <p class="text-slate-400 text-sm">
                        Your trusted partner in finding the perfect rental home.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-white font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="index.php" class="text-slate-400 hover:text-white transition">Home</a></li>
                        <li><a href="houses.php" class="text-slate-400 hover:text-white transition">Properties</a></li>
                        <li><a href="about.php" class="text-slate-400 hover:text-white transition">About Us</a></li>
                        <li><a href="contact.php" class="text-slate-400 hover:text-white transition">Contact</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-white font-semibold mb-4">Support</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="text-slate-400 hover:text-white transition">FAQ</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-white transition">Help Center</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-white transition">Terms of Service</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-white transition">Privacy Policy</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-white font-semibold mb-4">Contact</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li class="flex items-center gap-2">
                            <i class="bi bi-geo-alt text-blue-400"></i>
                            Kigali, Rwanda
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="bi bi-envelope text-blue-400"></i>
                            info@rentalhouse.com
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="bi bi-telephone text-blue-400"></i>
                            +250 788 000 000
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-white/10 pt-8 flex flex-col md:flex-row items-center justify-between gap-4">
                <p class="text-slate-400 text-sm">
                    © <?= date('Y') ?> RentalHouse. All rights reserved.
                </p>
                <div class="flex items-center gap-4">
                    <a href="#" class="text-slate-400 hover:text-white transition"><i class="bi bi-facebook text-lg"></i></a>
                    <a href="#" class="text-slate-400 hover:text-white transition"><i class="bi bi-twitter text-lg"></i></a>
                    <a href="#" class="text-slate-400 hover:text-white transition"><i class="bi bi-instagram text-lg"></i></a>
                    <a href="#" class="text-slate-400 hover:text-white transition"><i class="bi bi-linkedin text-lg"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Add stagger animation to elements
        document.querySelectorAll('.animate-fade-in').forEach((el, index) => {
            el.style.animationDelay = (index * 0.1) + 's';
        });
        
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if(target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>
