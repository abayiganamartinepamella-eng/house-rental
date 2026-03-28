<?php
session_start();
include("../config/db.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Properties | RentalHouse</title>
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
            background: url('https://image.qwenlm.ai/public_source/b6dfccd5-f523-4bbd-9c4f-1cb33b71a1eb/b7e8c234a-5d7f-4c8e-9a3b-2f1e6d8c4a9b.png') no-repeat center center fixed;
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
        
        .property-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        .property-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.3);
        }
        
        .property-image {
            transition: transform 0.5s ease;
        }
        
        .property-card:hover .property-image {
            transform: scale(1.1);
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
        
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        
        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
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
        
        .filter-badge {
            background: rgba(37, 99, 235, 0.1);
            color: #2563eb;
            border: 1px solid rgba(37, 99, 235, 0.2);
        }
        
        .search-input {
            transition: all 0.3s ease;
        }
        
        .search-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }
        
        .price-tag {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        }
        
        .scrollbar-custom::-webkit-scrollbar {
            width: 6px;
        }
        
        .scrollbar-custom::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 3px;
        }
        
        .scrollbar-custom::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }
        
        .scrollbar-custom::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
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
            <a href="../index.php" class="nav-link-hover text-sm font-semibold text-slate-600">Home</a>
            <a href="houses.php" class="nav-link-hover text-sm font-semibold text-blue-600">Properties</a>
            <a href="../about.php" class="nav-link-hover text-sm font-semibold text-slate-600">About</a>
            <a href="../contact.php" class="nav-link-hover text-sm font-semibold text-slate-600">Contact</a>
        </div>
        
        <div class="flex items-center gap-4">
            <a href="my_bookings.php" class="text-sm font-semibold text-slate-600 hover:text-blue-600 transition flex items-center gap-2">
                <i class="bi bi-calendar-check"></i>
                <span class="hidden sm:inline">My Bookings</span>
            </a>
            <a href="../index.php" class="btn-primary-gradient text-white font-semibold px-5 py-2.5 rounded-xl shadow-md">
                <i class="bi bi-house me-2"></i>Home
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="min-h-screen px-4 py-12">
        <div class="max-w-7xl mx-auto animate-fade-in">
            <!-- Page Header -->
            <div class="mb-8">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-600 to-blue-800 rounded-2xl flex items-center justify-center shadow-lg floating">
                        <i class="bi bi-building text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-extrabold text-white">Available Properties</h1>
                        <p class="text-slate-300 text-sm">Find your perfect rental home</p>
                    </div>
                </div>
                
                <!-- Search & Filter -->
                <div class="glass-card rounded-2xl p-4 mb-6">
                    <div class="flex flex-col md:flex-row gap-4">
                        <div class="flex-1 relative">
                            <i class="bi bi-search text-slate-400 absolute left-4 top-1/2 -translate-y-1/2 text-lg"></i>
                            <input 
                                type="text" 
                                id="searchInput"
                                class="search-input w-full pl-12 pr-4 py-3 border border-slate-200 rounded-xl focus:outline-none bg-white"
                                placeholder="Search by location or property name..."
                            >
                        </div>
                        <div class="flex gap-2">
                            <select id="priceFilter" class="search-input px-4 py-3 border border-slate-200 rounded-xl focus:outline-none bg-white">
                                <option value="">All Prices</option>
                                <option value="100000">Under 100,000 RWF</option>
                                <option value="200000">Under 200,000 RWF</option>
                                <option value="300000">Under 300,000 RWF</option>
                                <option value="500000">Under 500,000 RWF</option>
                            </select>
                            <select id="locationFilter" class="search-input px-4 py-3 border border-slate-200 rounded-xl focus:outline-none bg-white">
                                <option value="">All Locations</option>
                                <option value="Kigali">Kigali</option>
                                <option value="Nyarugenge">Nyarugenge</option>
                                <option value="Gasabo">Gasabo</option>
                                <option value="Kicukiro">Kicukiro</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <!-- Results Count -->
                <div class="flex items-center justify-between mb-6">
                    <p class="text-slate-300">
                        <span id="propertyCount" class="font-bold text-white text-lg">0</span>
                        <span class="text-slate-400"> properties available</span>
                    </p>
                    <div class="flex items-center gap-2">
                        <span class="text-slate-400 text-sm">Sort by:</span>
                        <select id="sortFilter" class="search-input px-3 py-2 border border-slate-200 rounded-lg focus:outline-none bg-white text-sm">
                            <option value="newest">Newest</option>
                            <option value="price_low">Price: Low to High</option>
                            <option value="price_high">Price: High to Low</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Properties Grid -->
            <?php
            $stmt = mysqli_query($conn, "SELECT * FROM houses WHERE status = 'available' ORDER BY id DESC");
            $properties = mysqli_fetch_all($stmt, MYSQLI_ASSOC);
            
            if(count($properties) > 0):
            ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="propertiesGrid">
                <?php foreach($properties as $row): ?>
                <div class="glass-card rounded-2xl overflow-hidden property-card" 
                     data-location="<?= htmlspecialchars(strtolower($row['location'])) ?>"
                     data-price="<?= $row['price'] ?>"
                     data-title="<?= htmlspecialchars(strtolower($row['title'])) ?>">
                    <!-- Image -->
                    <div class="relative h-56 overflow-hidden">
                        <img src="../uploads/houses/<?= htmlspecialchars($row['image']) ?>" 
                             class="property-image w-full h-full object-cover"
                             alt="<?= htmlspecialchars($row['title']) ?>"
                             onerror="this.src='https://via.placeholder.com/400x300?text=Property+Image'">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                        
                        <!-- Status Badge -->
                        <div class="absolute top-4 left-4">
                            <span class="bg-green-500/90 backdrop-blur px-3 py-1.5 rounded-full text-xs font-bold text-white uppercase tracking-wider flex items-center gap-1">
                                <i class="bi bi-check-circle-fill"></i> Available
                            </span>
                        </div>
                        
                        <!-- Price Tag -->
                        <div class="absolute bottom-4 left-4">
                            <span class="price-tag text-white font-extrabold px-3 py-1.5 rounded-lg text-sm">
                                <?= number_format($row['price']) ?> RWF
                            </span>
                        </div>
                        
                        <!-- Favorite Button -->
                        <button class="absolute top-4 right-4 w-9 h-9 bg-white/90 backdrop-blur rounded-full flex items-center justify-center hover:bg-white transition shadow-lg">
                            <i class="bi bi-heart text-slate-400 hover:text-red-500 transition"></i>
                        </button>
                    </div>
                    
                    <!-- Content -->
                    <div class="p-5">
                        <h3 class="font-bold text-lg text-slate-800 mb-2 truncate"><?= htmlspecialchars($row['title']) ?></h3>
                        <p class="text-slate-500 text-sm mb-4 flex items-center gap-2">
                            <i class="bi bi-geo-alt-fill text-blue-500"></i>
                            <span><?= htmlspecialchars($row['location']) ?></span>
                        </p>
                        
                        <!-- Features -->
                        <div class="flex items-center gap-4 mb-4 text-xs text-slate-500">
                            <span class="flex items-center gap-1">
                                <i class="bi bi-door-open text-blue-500"></i>
                                <span>3 Beds</span>
                            </span>
                            <span class="flex items-center gap-1">
                                <i class="bi bi-droplet text-blue-500"></i>
                                <span>2 Baths</span>
                            </span>
                            <span class="flex items-center gap-1">
                                <i class="bi bi-aspect-ratio text-blue-500"></i>
                                <span>120m²</span>
                            </span>
                        </div>
                        
                        <!-- Action Button -->
                        <a href="booking.php?id=<?= $row['id'] ?>" 
                           class="btn-primary-gradient w-full text-white font-semibold py-3 rounded-xl flex items-center justify-center gap-2">
                            <i class="bi bi-calendar-check"></i> Book Now
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <!-- Empty State -->
            <div class="glass-card rounded-3xl overflow-hidden text-center py-16">
                <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6 floating">
                    <i class="bi bi-house-slash text-5xl text-slate-300"></i>
                </div>
                <h3 class="text-2xl font-extrabold text-slate-800 mb-2">No Properties Available</h3>
                <p class="text-slate-500 mb-6 max-w-md mx-auto">
                    We don't have any available properties at the moment. Check back soon or contact us for more information.
                </p>
                <a href="../contact.php" class="btn-primary-gradient text-white font-semibold px-6 py-3 rounded-xl inline-flex items-center gap-2">
                    <i class="bi bi-envelope"></i> Contact Us
                </a>
            </div>
            <?php endif; ?>
            
            <!-- Quick Actions -->
            <div class="flex flex-wrap gap-4 mt-8 justify-center">
                <a href="../index.php" class="glass-card text-slate-600 font-semibold px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-white/50 transition">
                    <i class="bi bi-house"></i> Back to Home
                </a>
                <a href="../ai/assistant.php" class="glass-card text-slate-600 font-semibold px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-white/50 transition">
                    <i class="bi bi-robot"></i> AI Assistant
                </a>
                <a href="my_bookings.php" class="glass-card text-slate-600 font-semibold px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-white/50 transition">
                    <i class="bi bi-calendar-check"></i> My Bookings
                </a>
            </div>
        </div>
    </div>

    <script>
        // Search and Filter Functionality
        const searchInput = document.getElementById('searchInput');
        const priceFilter = document.getElementById('priceFilter');
        const locationFilter = document.getElementById('locationFilter');
        const sortFilter = document.getElementById('sortFilter');
        const propertiesGrid = document.getElementById('propertiesGrid');
        const propertyCount = document.getElementById('propertyCount');
        
        function filterProperties() {
            const searchTerm = searchInput.value.toLowerCase();
            const maxPrice = priceFilter.value;
            const location = locationFilter.value.toLowerCase();
            const sortBy = sortFilter.value;
            
            const cards = Array.from(propertiesGrid.querySelectorAll('.property-card'));
            let visibleCount = 0;
            
            cards.forEach(card => {
                const cardLocation = card.dataset.location;
                const cardPrice = parseInt(card.dataset.price);
                const cardTitle = card.dataset.title;
                
                let matchesSearch = !searchTerm || cardTitle.includes(searchTerm) || cardLocation.includes(searchTerm);
                let matchesPrice = !maxPrice || cardPrice <= parseInt(maxPrice);
                let matchesLocation = !location || cardLocation.includes(location);
                
                if(matchesSearch && matchesPrice && matchesLocation) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });
            
            // Sort
            const visibleCards = cards.filter(card => card.style.display !== 'none');
            if(sortBy === 'price_low') {
                visibleCards.sort((a, b) => parseInt(a.dataset.price) - parseInt(b.dataset.price));
            } else if(sortBy === 'price_high') {
                visibleCards.sort((a, b) => parseInt(b.dataset.price) - parseInt(a.dataset.price));
            }
            
            visibleCards.forEach((card, index) => {
                propertiesGrid.appendChild(card);
            });
            
            propertyCount.textContent = visibleCount;
        }
        
        // Event Listeners
        searchInput.addEventListener('input', filterProperties);
        priceFilter.addEventListener('change', filterProperties);
        locationFilter.addEventListener('change', filterProperties);
        sortFilter.addEventListener('change', filterProperties);
        
        // Initialize count
        filterProperties();
        
        // Add stagger animation to property cards
        document.querySelectorAll('.property-card').forEach((card, index) => {
            card.style.animationDelay = (index * 0.1) + 's';
        });
    </script>
</body>
</html>