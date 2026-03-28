<?php 
include("../config/db.php");

$id = $_GET['id'] ?? 0;

// Validate house exists and is available
$check = mysqli_query($conn, "SELECT * FROM houses WHERE id = '$id' AND status = 'available'");
$house = mysqli_fetch_assoc($check);

if(!$house){
    die("<div class='alert alert-danger'>House not found or already rented. <a href='../index.php'>Go Home</a></div>");
}

if($_POST){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    
    // Insert booking (compatible with existing bookings table structure)
    mysqli_query($conn, "INSERT INTO bookings(client_name, house_id, status, amount, approval_status) 
        VALUES('$name', '$id', 'pending', '{$house['price']}', 'approved')");
    $bid = mysqli_insert_id($conn);
    
    // Log activity with contact info
    mysqli_query($conn, "INSERT INTO activities(activity) VALUES('New booking by $name - Email: $email, Phone: $phone - for house $id')");
    
    // Redirect to demo payment page
    header("Location: payment.php?id=$bid");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Property | <?= htmlspecialchars($house['title']) ?></title>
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
        
        .input-field {
            transition: all 0.3s ease;
        }
        
        .input-field:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }
        
        .input-field.error {
            border-color: #ef4444;
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
        }
        
        .input-field.success {
            border-color: #22c55e;
            box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.1);
        }
        
        .property-image {
            transition: transform 0.5s ease;
        }
        
        .property-card:hover .property-image {
            transform: scale(1.05);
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
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: white;
        }
        
        .step-inactive {
            background: #e2e8f0;
            color: #94a3b8;
        }
        
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        
        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .error-message {
            color: #ef4444;
            font-size: 0.75rem;
            margin-top: 0.25rem;
            display: none;
        }
        
        .error-message.show {
            display: block;
        }
        
        .input-wrapper {
            position: relative;
        }
        
        .input-icon {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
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
            <!-- Booking Card -->
            <div class="glass-card rounded-3xl overflow-hidden">
                <!-- Header -->
                <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-8 py-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-extrabold text-white">Book Your New Home</h2>
                            <p class="text-blue-100 text-sm mt-1">Complete your booking in just a few steps</p>
                        </div>
                        <div class="hidden sm:flex items-center gap-4 step-indicator">
                            <div class="step step-active w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm">1</div>
                            <div class="step step-inactive w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm">2</div>
                            <div class="step step-inactive w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm">3</div>
                        </div>
                    </div>
                </div>
                
                <!-- Content -->
                <div class="p-8">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Property Details -->
                        <div class="space-y-6">
                            <div class="property-card rounded-2xl overflow-hidden border border-slate-200 shadow-lg">
                                <div class="relative h-48 overflow-hidden">
                                    <img src="../uploads/houses/<?= htmlspecialchars($house['image']) ?>" 
                                         class="property-image w-full h-full object-cover"
                                         alt="<?= htmlspecialchars($house['title']) ?>"
                                         onerror="this.src='https://via.placeholder.com/400x300?text=Property+Image'">
                                    <div class="absolute top-3 left-3">
                                        <span class="bg-green-500/90 backdrop-blur px-3 py-1 rounded-full text-xs font-bold text-white uppercase tracking-wider flex items-center gap-1">
                                            <i class="bi bi-check-circle-fill"></i> Available
                                        </span>
                                    </div>
                                </div>
                                <div class="p-5">
                                    <h3 class="font-bold text-lg text-slate-800 mb-2"><?= htmlspecialchars($house['title']) ?></h3>
                                    <div class="flex items-center gap-2 text-slate-500 text-sm mb-3">
                                        <i class="bi bi-geo-alt-fill text-blue-500"></i>
                                        <span><?= htmlspecialchars($house['location']) ?></span>
                                    </div>
                                    <div class="flex items-center justify-between pt-4 border-t border-slate-200">
                                        <div>
                                            <span class="text-2xl font-extrabold text-blue-600"><?= number_format($house['price']) ?></span>
                                            <span class="text-slate-400 text-xs font-semibold ml-1">RWF/month</span>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-xs text-slate-500">Booking ID</p>
                                            <p class="text-sm font-mono font-semibold text-slate-700">#<?= str_pad($house['id'], 6, '0', STR_PAD_LEFT) ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Booking Info -->
                            <div class="bg-blue-50 rounded-2xl p-5 border border-blue-100">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center floating">
                                        <i class="bi bi-info-circle text-blue-600 text-lg"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-slate-800">Booking Information</h4>
                                        <p class="text-xs text-slate-500">Please review before proceeding</p>
                                    </div>
                                </div>
                                <ul class="space-y-2 text-sm">
                                    <li class="flex items-center gap-2 text-slate-600">
                                        <i class="bi bi-check-circle text-green-500"></i>
                                        <span>Property is verified and available</span>
                                    </li>
                                    <li class="flex items-center gap-2 text-slate-600">
                                        <i class="bi bi-check-circle text-green-500"></i>
                                        <span>First month rent due at booking</span>
                                    </li>
                                    <li class="flex items-center gap-2 text-slate-600">
                                        <i class="bi bi-check-circle text-green-500"></i>
                                        <span>Instant confirmation upon payment</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        
                        <!-- Booking Form -->
                        <div class="flex flex-col">
                            <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200 flex-1">
                                <h3 class="font-bold text-lg text-slate-800 mb-4 flex items-center gap-2">
                                    <i class="bi bi-person-badge text-blue-600"></i>
                                    Your Information
                                </h3>
                                
                                <form method="POST" id="bookingForm" class="space-y-5" novalidate>
                                    <!-- Full Name -->
                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                                            <i class="bi bi-person me-2 text-blue-600"></i>Full Name
                                        </label>
                                        <div class="input-wrapper">
                                            <input 
                                                type="text" 
                                                name="name" 
                                                id="name"
                                                class="input-field w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none bg-white pr-10"
                                                placeholder="Enter your full name"
                                                required
                                                autocomplete="name"
                                            >
                                            <i class="bi bi-check-circle-fill input-icon text-green-500 hidden"></i>
                                        </div>
                                        <p class="error-message" id="nameError">Please enter your full name (at least 3 characters)</p>
                                    </div>
                                    
                                    <!-- Email Address -->
                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                                            <i class="bi bi-envelope me-2 text-blue-600"></i>Email Address
                                        </label>
                                        <div class="input-wrapper">
                                            <input 
                                                type="email" 
                                                name="email" 
                                                id="email"
                                                class="input-field w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none bg-white pr-10"
                                                placeholder="your@email.com"
                                                required
                                                autocomplete="email"
                                            >
                                            <i class="bi bi-check-circle-fill input-icon text-green-500 hidden"></i>
                                        </div>
                                        <p class="error-message" id="emailError">Please enter a valid email address</p>
                                    </div>
                                    
                                    <!-- Phone Number -->
                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                                            <i class="bi bi-phone me-2 text-blue-600"></i>Phone Number
                                        </label>
                                        <div class="input-wrapper">
                                            <input 
                                                type="tel" 
                                                name="phone" 
                                                id="phone"
                                                class="input-field w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none bg-white pr-10"
                                                placeholder="+250 7XX XXX XXX"
                                                required
                                                autocomplete="tel"
                                                maxlength="15"
                                            >
                                            <i class="bi bi-check-circle-fill input-icon text-green-500 hidden"></i>
                                        </div>
                                        <p class="error-message" id="phoneError">Please enter a valid phone number (e.g., +250 7XX XXX XXX)</p>
                                        <p class="text-xs text-slate-500 mt-1">We'll use this to contact you about your booking</p>
                                    </div>
                                    
                                    <!-- Demo Notice -->
                                    <div class="bg-amber-50 rounded-xl p-4 border border-amber-200">
                                        <div class="flex items-start gap-3">
                                            <i class="bi bi-lightbulb text-amber-600 text-lg mt-0.5"></i>
                                            <div>
                                                <p class="text-sm font-semibold text-amber-800">Demo Mode</p>
                                                <p class="text-xs text-amber-700 mt-1">This is a demonstration. No real booking will be made. Payment is simulated.</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Submit Button -->
                                    <button 
                                        type="submit" 
                                        class="btn-primary-gradient w-full text-white font-semibold py-4 rounded-xl shadow-lg flex items-center justify-center gap-2"
                                    >
                                        <i class="bi bi-credit-card"></i>
                                        Continue to Payment
                                        <i class="bi bi-arrow-right"></i>
                                    </button>
                                    
                                    <!-- Cancel Link -->
                                    <a href="../index.php" class="btn-outline-secondary w-full text-slate-600 font-semibold py-3 rounded-xl flex items-center justify-center gap-2">
                                        <i class="bi bi-x-circle"></i> Cancel Booking
                                    </a>
                                </form>
                            </div>
                            
                            <!-- Security Badge -->
                            <div class="mt-4 flex items-center justify-center gap-4 text-xs text-slate-500">
                                <span class="flex items-center gap-1">
                                    <i class="bi bi-shield-check text-green-500"></i>
                                    Secure Booking
                                </span>
                                <span class="flex items-center gap-1">
                                    <i class="bi bi-lock text-green-500"></i>
                                    Data Protected
                                </span>
                                <span class="flex items-center gap-1">
                                    <i class="bi bi-check-all text-green-500"></i>
                                    Verified Property
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Footer -->
                <div class="bg-slate-50 px-8 py-4 border-t border-slate-200">
                    <div class="flex items-center justify-between">
                        <p class="text-slate-500 text-xs">
                            <i class="bi bi-info-circle me-1"></i>
                            By proceeding, you agree to our terms and conditions
                        </p>
                        <a href="../contact.php" class="text-sm font-semibold text-blue-600 hover:text-blue-800 transition flex items-center gap-2">
                            <i class="bi bi-question-circle"></i> Need Help?
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const form = document.getElementById('bookingForm');
        const nameInput = document.getElementById('name');
        const emailInput = document.getElementById('email');
        const phoneInput = document.getElementById('phone');
        
        // Validation functions
        function validateName(name) {
            return name.trim().length >= 3;
        }
        
        function validateEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }
        
        function validatePhone(phone) {
            const cleanPhone = phone.replace(/[\s-]/g, '');
            return cleanPhone.length >= 10;
        }
        
        // Show/hide error
        function showError(input, errorId, show) {
            const errorElement = document.getElementById(errorId);
            const icon = input.parentElement.querySelector('.input-icon');
            
            if(show) {
                input.classList.add('error');
                input.classList.remove('success');
                errorElement.classList.add('show');
                icon.classList.add('hidden');
            } else {
                input.classList.remove('error');
                input.classList.add('success');
                errorElement.classList.remove('show');
                icon.classList.remove('hidden');
            }
        }
        
        // Real-time validation
        nameInput.addEventListener('blur', () => {
            showError(nameInput, 'nameError', !validateName(nameInput.value));
        });
        
        emailInput.addEventListener('blur', () => {
            showError(emailInput, 'emailError', !validateEmail(emailInput.value));
        });
        
        phoneInput.addEventListener('blur', () => {
            showError(phoneInput, 'phoneError', !validatePhone(phoneInput.value));
        });
        
        // Clear error on input
        [nameInput, emailInput, phoneInput].forEach(input => {
            input.addEventListener('input', () => {
                input.classList.remove('error', 'success');
                input.parentElement.querySelector('.input-icon').classList.add('hidden');
            });
        });
        
        // Phone number formatting
        phoneInput.addEventListener('input', (e) => {
            let value = e.target.value.replace(/[^\d+]/g, '');
            
            if(value.startsWith('7') && value.length === 9) {
                value = '+250' + value;
            }
            
            if(value.startsWith('+250') && value.length > 4) {
                const rest = value.slice(4);
                const part1 = rest.slice(0, 3);
                const part2 = rest.slice(3, 6);
                const part3 = rest.slice(6, 9);
                
                value = '+250';
                if(part1) value += ' ' + part1;
                if(part2) value += ' ' + part2;
                if(part3) value += ' ' + part3;
            }
            
            e.target.value = value;
        });
        
        // Form submission
        form.addEventListener('submit', (e) => {
            let isValid = true;
            
            if(!validateName(nameInput.value)) {
                showError(nameInput, 'nameError', true);
                isValid = false;
            }
            
            if(!validateEmail(emailInput.value)) {
                showError(emailInput, 'emailError', true);
                isValid = false;
            }
            
            if(!validatePhone(phoneInput.value)) {
                showError(phoneInput, 'phoneError', true);
                isValid = false;
            }
            
            if(!isValid) {
                e.preventDefault();
                const firstError = form.querySelector('.error');
                if(firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstError.focus();
                }
            }
        });
        
        // Add animation to step indicators
        const steps = document.querySelectorAll('.step');
        steps.forEach((step, index) => {
            setTimeout(() => {
                step.classList.add('animate-fade-in');
            }, index * 100);
        });
    </script>
</body>
</html>