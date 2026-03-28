<?php
session_start();
include("config/db.php");

$success = '';
$error = '';

// Handle contact form submission
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim(mysqli_real_escape_string($conn, $_POST['name']));
    $email = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $phone = trim(mysqli_real_escape_string($conn, $_POST['phone']));
    $subject = trim(mysqli_real_escape_string($conn, $_POST['subject']));
    $message = trim(mysqli_real_escape_string($conn, $_POST['message']));
    
    if(empty($name) || empty($email) || empty($message)){
        $error = "Please fill in all required fields.";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Please enter a valid email address.";
    } else {
        // Insert contact message into database
        if(mysqli_query($conn, "INSERT INTO contact_messages (name, email, phone, subject, message, status) VALUES ('$name', '$email', '$phone', '$subject', '$message', 'pending')")){
            mysqli_query($conn, "INSERT INTO activities (activity) VALUES ('New contact message from $name ($email)')");
            $success = "Thank you for contacting us! We'll get back to you within 24 hours.";
        } else {
            $error = "Failed to send message. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | RentalHouse</title>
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
        
        .contact-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 1.5rem;
            transition: all 0.3s ease;
        }
        
        .contact-card:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(59, 130, 246, 0.3);
            transform: translateY(-5px);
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
        
        .input-field {
            transition: all 0.3s ease;
        }
        
        .input-field:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }
        
        .alert-success {
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.2) 0%, rgba(22, 163, 74, 0.2) 100%);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #4ade80;
        }
        
        .alert-error {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.2) 0%, rgba(220, 38, 38, 0.2) 100%);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #f87171;
        }
        
        .faq-item {
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .faq-item:hover {
            border-color: rgba(59, 130, 246, 0.3);
        }
        
        .faq-question {
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .faq-question:hover {
            background: rgba(59, 130, 246, 0.1);
        }
        
        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }
        
        .faq-answer.open {
            max-height: 500px;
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
        
        .map-container {
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .social-link {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        
        .social-link:hover {
            transform: translateY(-3px);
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
            <a href="about.php" class="nav-link-hover text-sm font-semibold text-slate-600">About</a>
            <a href="contact.php" class="nav-link-hover text-sm font-semibold text-blue-600">Contact</a>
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
    <section class="relative py-20 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16 animate-fade-in">
                <div class="inline-flex items-center gap-2 bg-blue-500/10 border border-blue-500/20 rounded-full px-4 py-2 mb-6">
                    <span class="w-2 h-2 bg-blue-500 rounded-full pulse-dot"></span>
                    <span class="text-sm text-blue-400 font-medium">Get in Touch</span>
                </div>
                <h1 class="text-5xl md:text-6xl font-extrabold text-white mb-6">
                    Contact <span class="gradient-text">Us</span>
                </h1>
                <p class="text-xl text-slate-400 max-w-3xl mx-auto">
                    Have questions? We're here to help. Reach out to us and we'll respond as soon as we can.
                </p>
            </div>
        </div>
    </section>

    <!-- Alerts -->
    <?php if($success): ?>
    <div class="max-w-7xl mx-auto px-6 mb-8">
        <div class="alert-success rounded-xl p-4 flex items-center gap-3 animate-fade-in">
            <i class="bi bi-check-circle-fill text-xl"></i>
            <span class="font-semibold"><?= htmlspecialchars($success) ?></span>
        </div>
    </div>
    <?php endif; ?>
    
    <?php if($error): ?>
    <div class="max-w-7xl mx-auto px-6 mb-8">
        <div class="alert-error rounded-xl p-4 flex items-center gap-3 animate-fade-in">
            <i class="bi bi-exclamation-circle-fill text-xl"></i>
            <span class="font-semibold"><?= htmlspecialchars($error) ?></span>
        </div>
    </div>
    <?php endif; ?>

    <!-- Contact Section -->
    <section class="py-20 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Contact Form -->
                <div class="lg:col-span-2 animate-fade-in">
                    <div class="glass-card rounded-3xl overflow-hidden">
                        <div class="p-8">
                            <h2 class="text-2xl font-bold text-white mb-6 flex items-center gap-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-500 rounded-xl flex items-center justify-center">
                                    <i class="bi bi-envelope text-white"></i>
                                </div>
                                Send Us a Message
                            </h2>
                            
                            <form method="POST" class="space-y-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                                            <i class="bi bi-person text-blue-400 me-2"></i>
                                            Full Name <span class="text-red-400">*</span>
                                        </label>
                                        <input 
                                            type="text" 
                                            name="name" 
                                            required
                                            class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white placeholder-slate-400"
                                            placeholder="John Doe"
                                        >
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                                            <i class="bi bi-envelope text-blue-400 me-2"></i>
                                            Email Address <span class="text-red-400">*</span>
                                        </label>
                                        <input 
                                            type="email" 
                                            name="email" 
                                            required
                                            class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white placeholder-slate-400"
                                            placeholder="john@example.com"
                                        >
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                                            <i class="bi bi-telephone text-blue-400 me-2"></i>
                                            Phone Number
                                        </label>
                                        <input 
                                            type="tel" 
                                            name="phone"
                                            class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white placeholder-slate-400"
                                            placeholder="+250 788 000 000"
                                        >
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                                            <i class="bi bi-chat-dots text-blue-400 me-2"></i>
                                            Subject
                                        </label>
                                        <select name="subject" class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white">
                                            <option value="General Inquiry">General Inquiry</option>
                                            <option value="Property Inquiry">Property Inquiry</option>
                                            <option value="Booking Support">Booking Support</option>
                                            <option value="Technical Support">Technical Support</option>
                                            <option value="Partnership">Partnership</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-semibold text-slate-300 mb-2">
                                        <i class="bi bi-pencil text-blue-400 me-2"></i>
                                        Message <span class="text-red-400">*</span>
                                    </label>
                                    <textarea 
                                        name="message" 
                                        required
                                        rows="6"
                                        class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white placeholder-slate-400 scrollbar-custom"
                                        placeholder="Tell us how we can help you..."
                                    ></textarea>
                                    <p class="text-xs text-slate-500 mt-2 text-right"><span id="charCount">0</span>/1000 characters</p>
                                </div>
                                
                                <button 
                                    type="submit" 
                                    class="btn-primary-gradient w-full text-white font-semibold py-4 rounded-xl flex items-center justify-center gap-2"
                                >
                                    <i class="bi bi-send"></i>
                                    <span>Send Message</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="animate-fade-in" style="animation-delay: 0.2s;">
                    <div class="space-y-6">
                        <!-- Contact Cards -->
                        <div class="contact-card">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="bi bi-geo-alt text-white text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-white mb-2">Our Office</h3>
                                    <p class="text-slate-400 text-sm">KG 123 Street, Kigali<br/>Rwanda, East Africa</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="contact-card">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="bi bi-telephone text-white text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-white mb-2">Phone</h3>
                                    <p class="text-slate-400 text-sm">+250 788 000 000<br/>+250 785 000 000</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="contact-card">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="bi bi-envelope text-white text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-white mb-2">Email</h3>
                                    <p class="text-slate-400 text-sm">info@rentalhouse.com<br/>support@rentalhouse.com</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="contact-card">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="bi bi-clock text-white text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-white mb-2">Business Hours</h3>
                                    <p class="text-slate-400 text-sm">Mon - Fri: 8:00 AM - 6:00 PM<br/>Sat: 9:00 AM - 4:00 PM</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Social Links -->
                        <div class="glass-card rounded-2xl p-6">
                            <h3 class="text-lg font-bold text-white mb-4">Follow Us</h3>
                            <div class="flex gap-3">
                                <a href="#" class="social-link bg-blue-500/20 text-blue-400 hover:bg-blue-500 hover:text-white">
                                    <i class="bi bi-facebook text-lg"></i>
                                </a>
                                <a href="#" class="social-link bg-sky-500/20 text-sky-400 hover:bg-sky-500 hover:text-white">
                                    <i class="bi bi-twitter text-lg"></i>
                                </a>
                                <a href="#" class="social-link bg-pink-500/20 text-pink-400 hover:bg-pink-500 hover:text-white">
                                    <i class="bi bi-instagram text-lg"></i>
                                </a>
                                <a href="#" class="social-link bg-blue-700/20 text-blue-600 hover:bg-blue-700 hover:text-white">
                                    <i class="bi bi-linkedin text-lg"></i>
                                </a>
                                <a href="#" class="social-link bg-red-500/20 text-red-400 hover:bg-red-500 hover:text-white">
                                    <i class="bi bi-youtube text-lg"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="py-20 px-6 bg-gradient-to-b from-transparent via-blue-500/5 to-transparent">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12 animate-fade-in">
                <h2 class="text-4xl font-extrabold text-white mb-4">
                    Our <span class="gradient-text">Location</span>
                </h2>
                <p class="text-slate-400 max-w-2xl mx-auto">
                    Visit us at our office or find properties near you
                </p>
            </div>
            
            <div class="map-container animate-fade-in" style="animation-delay: 0.2s;">
                <div class="aspect-video bg-gradient-to-br from-blue-500/20 to-purple-500/20 flex items-center justify-center">
                    <div class="text-center">
                        <i class="bi bi-geo-alt text-6xl text-blue-400/50 mb-4"></i>
                        <p class="text-slate-400">Interactive Map</p>
                        <p class="text-sm text-slate-500">Kigali, Rwanda</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-20 px-6">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-12 animate-fade-in">
                <h2 class="text-4xl font-extrabold text-white mb-4">
                    Frequently Asked <span class="gradient-text">Questions</span>
                </h2>
                <p class="text-slate-400 max-w-2xl mx-auto">
                    Find quick answers to common questions
                </p>
            </div>
            
            <div class="space-y-4">
                <div class="faq-item animate-fade-in" style="animation-delay: 0.1s;">
                    <div class="faq-question p-6 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-white">How do I book a property?</h3>
                        <i class="bi bi-chevron-down text-slate-400 transition-transform"></i>
                    </div>
                    <div class="faq-answer">
                        <div class="p-6 pt-0 text-slate-400">
                            <p>Browsing our available properties is simple. Click on any property you're interested in, then click the "Book Now" button. Fill in your details and submit your booking request. Our team will review and confirm your booking within 24 hours.</p>
                        </div>
                    </div>
                </div>
                
                <div class="faq-item animate-fade-in" style="animation-delay: 0.2s;">
                    <div class="faq-question p-6 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-white">What payment methods do you accept?</h3>
                        <i class="bi bi-chevron-down text-slate-400 transition-transform"></i>
                    </div>
                    <div class="faq-answer">
                        <div class="p-6 pt-0 text-slate-400">
                            <p>We accept multiple payment methods including MTN Mobile Money, Airtel Money, Bank Transfer, and Cash on Delivery. All payments are secure and processed through our encrypted payment gateway.</p>
                        </div>
                    </div>
                </div>
                
                <div class="faq-item animate-fade-in" style="animation-delay: 0.3s;">
                    <div class="faq-question p-6 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-white">How long does approval take?</h3>
                        <i class="bi bi-chevron-down text-slate-400 transition-transform"></i>
                    </div>
                    <div class="faq-answer">
                        <div class="p-6 pt-0 text-slate-400">
                            <p>Most booking requests are approved within 24 hours. However, during peak seasons, it may take up to 48 hours. You'll receive an email notification once your booking is approved.</p>
                        </div>
                    </div>
                </div>
                
                <div class="faq-item animate-fade-in" style="animation-delay: 0.4s;">
                    <div class="faq-question p-6 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-white">Can I cancel my booking?</h3>
                        <i class="bi bi-chevron-down text-slate-400 transition-transform"></i>
                    </div>
                    <div class="faq-answer">
                        <div class="p-6 pt-0 text-slate-400">
                            <p>Yes, you can cancel your booking before it's approved. Once approved, cancellation policies apply. Please contact our support team for assistance with cancellations.</p>
                        </div>
                    </div>
                </div>
                
                <div class="faq-item animate-fade-in" style="animation-delay: 0.5s;">
                    <div class="faq-question p-6 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-white">How do I contact support?</h3>
                        <i class="bi bi-chevron-down text-slate-400 transition-transform"></i>
                    </div>
                    <div class="faq-answer">
                        <div class="p-6 pt-0 text-slate-400">
                            <p>You can reach our support team through this contact form, by phone at +250 788 000 000, or by email at support@rentalhouse.com. We're available Monday to Friday, 8 AM to 6 PM.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Support Options -->
    <section class="py-20 px-6 bg-gradient-to-b from-transparent via-purple-500/5 to-transparent">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12 animate-fade-in">
                <h2 class="text-4xl font-extrabold text-white mb-4">
                    Support <span class="gradient-text">Options</span>
                </h2>
                <p class="text-slate-400 max-w-2xl mx-auto">
                    Choose the best way to get in touch with us
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="glass-card rounded-2xl p-8 text-center animate-fade-in" style="animation-delay: 0.1s;">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="bi bi-chat-dots text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Live Chat</h3>
                    <p class="text-slate-400 mb-6">Chat with our support team in real-time for quick answers.</p>
                    <button class="btn-primary-gradient text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2 mx-auto">
                        <i class="bi bi-chat"></i>
                        <span>Start Chat</span>
                    </button>
                </div>
                
                <div class="glass-card rounded-2xl p-8 text-center animate-fade-in" style="animation-delay: 0.2s;">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="bi bi-telephone text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Phone Support</h3>
                    <p class="text-slate-400 mb-6">Call us directly for immediate assistance with urgent matters.</p>
                    <a href="tel:+250788000000" class="btn-primary-gradient text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2 mx-auto">
                        <i class="bi bi-telephone"></i>
                        <span>Call Now</span>
                    </a>
                </div>
                
                <div class="glass-card rounded-2xl p-8 text-center animate-fade-in" style="animation-delay: 0.3s;">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="bi bi-envelope text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Email Support</h3>
                    <p class="text-slate-400 mb-6">Send us an email and we'll respond within 24 hours.</p>
                    <a href="mailto:support@rentalhouse.com" class="btn-primary-gradient text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2 mx-auto">
                        <i class="bi bi-envelope"></i>
                        <span>Send Email</span>
                    </a>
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
                        Ready to Find Your Dream Home?
                    </h2>
                    <p class="text-blue-100 mb-8 max-w-2xl mx-auto">
                        Browse our available properties and start your journey to finding the perfect rental home today.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="houses.php" class="bg-white text-blue-600 font-semibold px-8 py-4 rounded-xl flex items-center justify-center gap-2 hover:bg-blue-50 transition">
                            <i class="bi bi-house"></i>
                            <span>Browse Properties</span>
                        </a>
                        <a href="auth/register.php" class="bg-white/10 text-white font-semibold px-8 py-4 rounded-xl flex items-center justify-center gap-2 hover:bg-white/20 transition border border-white/20">
                            <i class="bi bi-person-plus"></i>
                            <span>Create Account</span>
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
        // Character count for message
        const messageTextarea = document.querySelector('textarea[name="message"]');
        const charCount = document.getElementById('charCount');
        
        if(messageTextarea) {
            messageTextarea.addEventListener('input', function() {
                const length = this.value.length;
                charCount.textContent = length;
                
                if(length > 1000) {
                    this.value = this.value.substring(0, 1000);
                    charCount.textContent = 1000;
                }
            });
        }
        
        // FAQ toggle
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', function() {
                const answer = this.nextElementSibling;
                const icon = this.querySelector('.bi-chevron-down');
                
                answer.classList.toggle('open');
                icon.style.transform = answer.classList.contains('open') ? 'rotate(180deg)' : 'rotate(0deg)';
            });
        });
        
        // Add stagger animation to elements
        document.querySelectorAll('.animate-fade-in').forEach((el, index) => {
            el.style.animationDelay = (index * 0.1) + 's';
        });
        
        // Auto-hide alerts after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert-success, .alert-error');
            alerts.forEach(alert => {
                if(alert) {
                    alert.style.transition = 'opacity 0.5s ease';
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 500);
                }
            });
        }, 5000);
        
        // Form validation
        const form = document.querySelector('form');
        if(form) {
            form.addEventListener('submit', function(e) {
                const requiredFields = this.querySelectorAll('[required]');
                let isValid = true;
                
                requiredFields.forEach(field => {
                    if(!field.value.trim()) {
                        isValid = false;
                        field.classList.add('border-red-500');
                    } else {
                        field.classList.remove('border-red-500');
                    }
                });
                
                if(!isValid) {
                    e.preventDefault();
                    alert('Please fill in all required fields.');
                }
            });
        }
    </script>
</body>
</html>