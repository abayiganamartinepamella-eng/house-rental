
<?php
// ✅ Fixed: Correct path (houses.php is in root, same level as config/)
require 'config/db.php';

// ✅ Fixed: Use mysqli (consistent with other files)
$res = mysqli_query($conn, "SELECT * FROM houses WHERE status = 'available' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Your Home | RentalHouse</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://fontsource.org/files/inter/400.css">
    <link rel="stylesheet" href="https://fontsource.org/files/inter/600.css">
    <link rel="stylesheet" href="https://fontsource.org/files/inter/700.css">
    <link rel="stylesheet" href="https://fontsource.org/files/inter/800.css">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background: url('https://image.qwenlm.ai/public_source/b6dfccd5-f523-4bbd-9c4f-1cb33b71a1eb/1f925fe9d-05e8-4ada-8eaf-7e48cec5187e.png') no-repeat center center fixed;
            background-size: cover;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.85) 0%, rgba(30, 41, 59, 0.75) 100%);
            z-index: -1;
        }
        
        .glass-nav {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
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
            background: linear-gradient(90deg, #2563eb, #3b82f6);
            transition: width 0.3s ease;
        }
        
        .nav-link-hover:hover::after {
            width: 100%;
        }
        
        .btn-primary-gradient {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            transition: all 0.3s ease;
        }
        
        .btn-primary-gradient:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.35);
        }
        
        .card-hover {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        
        .image-zoom {
            transition: transform 0.5s ease;
        }
        
        .group:hover .image-zoom {
            transform: scale(1.1);
        }
        
        .ripple-btn {
            position: relative;
            overflow: hidden;
        }
        
        .ripple-btn::after {
            content: '';
            position: absolute;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            width: 100px;
            height: 100px;
            transform: scale(0);
            opacity: 0;
            pointer-events: none;
            animation: ripple 0.6s linear;
        }
        
        .ripple-btn:active::after {
            transform: scale(1);
            opacity: 1;
            transition: 0s;
        }
        
        @keyframes ripple {
            to {
                transform: scale(2.5);
                opacity: 0;
            }
        }
        
        .animate-fade-in {
            animation: fadeIn 0.6s ease-out;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Professional Navbar -->
    <nav class="glass-nav px-6 py-4 flex justify-between items-center sticky top-0 z-50">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-blue-800 rounded-xl flex items-center justify-center shadow-lg">
                <i class="bi bi-house-heart-fill text-white text-lg"></i>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">
                Rental<span class="text-blue-600">House</span>
            </h1>
        </div>
        
        <div class="hidden md:flex items-center gap-8">
            <a href="index.php" class="nav-link-hover text-sm font-semibold text-slate-600 hover:text-blue-600 transition">Home</a>
            <a href="houses.php" class="nav-link-hover text-sm font-semibold text-blue-600">Properties</a>
            <a href="about.php" class="nav-link-hover text-sm font-semibold text-slate-600 hover:text-blue-600 transition">About</a>
            <a href="contact.php" class="nav-link-hover text-sm font-semibold text-slate-600 hover:text-blue-600 transition">Contact</a>
        </div>
        
        <div class="flex items-center gap-4">
            <a href="client/booking.php" class="hidden md:block text-sm font-semibold text-slate-600 hover:text-blue-600 transition">
                My Bookings
            </a>
            <a href="login.php" class="btn-primary-gradient text-white font-semibold px-5 py-2.5 rounded-xl shadow-md ripple-btn">
                <i class="bi bi-person-circle me-2"></i>Sign In
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-6 py-12">
        <!-- Header Section -->
        <div class="mb-12 animate-fade-in">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-1 h-10 bg-blue-600 rounded-full"></div>
                <h2 class="text-4xl md:text-5xl font-extrabold text-white">Available Rentals</h2>
            </div>
            <p class="text-slate-300 text-lg ml-4 max-w-2xl">
                Explore our hand-picked properties ready for move-in. Find your perfect home today.
            </p>
        </div>

        <?php if (mysqli_num_rows($res) > 0): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php while($h = mysqli_fetch_assoc($res)): ?>
            <div class="group glass-card rounded-3xl shadow-xl border border-white/20 overflow-hidden card-hover animate-fade-in">
                <div class="relative h-64 overflow-hidden">
                    <img src="uploads/houses/<?= htmlspecialchars($h['image']) ?>"
                         class="h-full w-full object-cover image-zoom"
                         alt="<?= htmlspecialchars($h['title']) ?>"
                         onerror="this.src='https://via.placeholder.com/400x300?text=No+Image'">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                    <div class="absolute top-4 left-4">
                        <span class="bg-green-500/90 backdrop-blur px-4 py-1.5 rounded-full text-xs font-bold text-white shadow-lg uppercase tracking-wider flex items-center gap-1">
                            <i class="bi bi-check-circle-fill"></i> Available
                        </span>
                    </div>
                    <div class="absolute bottom-4 left-4 right-4">
                        <div class="flex items-center gap-2 text-white/90 text-sm">
                            <i class="bi bi-geo-alt-fill"></i>
                            <span class="truncate"><?= htmlspecialchars($h['location']) ?></span>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="font-bold text-xl text-slate-800 mb-2 truncate"><?= htmlspecialchars($h['title']) ?></h3>
                    <div class="pt-4 border-t border-slate-200 flex justify-between items-center">
                        <div>
                            <span class="text-2xl font-extrabold text-blue-600"><?= number_format($h['price']) ?></span>
                            <span class="text-slate-400 text-xs font-semibold uppercase ml-1">RWF/month</span>
                        </div>
                        <a href="client/booking.php?id=<?= $h['id'] ?>"
                           class="btn-primary-gradient text-white font-semibold px-5 py-2.5 rounded-xl shadow-lg ripple-btn flex items-center gap-2">
                            Book Now <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <div class="glass-card rounded-3xl shadow-xl border border-white/20 overflow-hidden text-center py-20 animate-fade-in">
            <div class="inline-block p-6 rounded-full bg-slate-100 mb-6">
                <i class="bi bi-house-slash text-6xl text-slate-300"></i>
            </div>
            <h3 class="text-2xl font-bold text-slate-800 mb-2">No properties available right now</h3>
            <p class="text-slate-500 mb-6">Check back soon or contact our support team.</p>
            <a href="contact.php" class="btn-primary-gradient text-white font-semibold px-6 py-3 rounded-xl shadow-lg inline-flex items-center gap-2 ripple-btn">
                <i class="bi bi-envelope"></i> Contact Us
            </a>
        </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="bg-slate-900/80 backdrop-blur border-t border-white/10 mt-20">
        <div class="max-w-7xl mx-auto px-6 py-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-blue-800 rounded-lg flex items-center justify-center">
                        <i class="bi bi-house-heart-fill text-white text-sm"></i>
                    </div>
                    <span class="text-white font-bold">RentalHouse</span>
                </div>
                <p class="text-slate-400 text-sm">© 2024 RentalHouse. All rights reserved.</p>
                <div class="flex items-center gap-4">
                    <a href="#" class="text-slate-400 hover:text-white transition"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-slate-400 hover:text-white transition"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="text-slate-400 hover:text-white transition"><i class="bi bi-instagram"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('nav');
            if (window.scrollY > 50) {
                nav.classList.add('shadow-xl');
            } else {
                nav.classList.remove('shadow-xl');
            }
        });
    </script>
</body>
</html>
