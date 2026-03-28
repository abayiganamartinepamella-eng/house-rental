```php
<?php
session_start();
include("../config/db.php");

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $booking_id = mysqli_real_escape_string($conn, $_POST['booking_id']);
    $rating = mysqli_real_escape_string($conn, $_POST['rating']);
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);
    
    $stmt = mysqli_prepare($conn, "INSERT INTO ratings (booking_id, rating, comment) VALUES (?, ?, ?)");
    if($stmt){
        mysqli_stmt_bind_param($stmt, "iss", $booking_id, $rating, $comment);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    
    mysqli_query($conn, "INSERT INTO activities (activity) VALUES ('Rating submitted for booking $booking_id')");
    
    header("Location: my_bookings.php");
    exit;
}

$booking_id = $_GET['booking_id'] ?? 0;

// Fetch booking details
$booking = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT b.*, h.title as house_title, h.location, h.image
    FROM bookings b 
    JOIN houses h ON b.house_id = h.id 
    WHERE b.id = '$booking_id'
"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rate Your Stay | <?= htmlspecialchars($booking['house_title'] ?? 'Property') ?></title>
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
        
        .star-rating {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
        }
        
        .star-rating .star {
            font-size: 2.5rem;
            color: #e2e8f0;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .star-rating .star:hover,
        .star-rating .star.active {
            color: #fbbf24;
            transform: scale(1.2);
        }
        
        .star-rating .star:hover ~ .star {
            color: #e2e8f0;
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
        
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        
        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .property-thumbnail {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 16px;
        }
        
        .rating-info-card {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border: 1px solid #fcd34d;
        }
        
        textarea {
            resize: vertical;
            min-height: 120px;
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
        
        <a href="my_bookings.php" class="text-sm font-semibold text-slate-600 hover:text-blue-600 transition flex items-center gap-2">
            <i class="bi bi-calendar-check"></i>
            <span class="hidden sm:inline">My Bookings</span>
        </a>
    </nav>

    <!-- Main Content -->
    <div class="min-h-screen flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-3xl animate-fade-in">
            <!-- Rating Card -->
            <div class="glass-card rounded-3xl overflow-hidden">
                <!-- Header -->
                <div class="bg-gradient-to-r from-amber-500 to-orange-600 px-8 py-8 text-center">
                    <div class="w-16 h-16 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center mx-auto mb-4 floating">
                        <i class="bi bi-star-fill text-white text-3xl"></i>
                    </div>
                    <h2 class="text-2xl font-extrabold text-white">Rate Your Stay</h2>
                    <p class="text-amber-100 text-sm mt-2">Share your experience to help others</p>
                </div>
                
                <!-- Content -->
                <div class="p-8">
                    <?php if($booking): ?>
                    <!-- Property Info -->
                    <div class="mb-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="md:col-span-1">
                                <img src="../uploads/houses/<?= htmlspecialchars($booking['image']) ?>" 
                                     class="property-thumbnail"
                                     alt="<?= htmlspecialchars($booking['house_title']) ?>"
                                     onerror="this.src='https://via.placeholder.com/300x200?text=Property+Image'">
                            </div>
                            <div class="md:col-span-2 flex flex-col justify-center">
                                <h3 class="font-bold text-lg text-slate-800 mb-2"><?= htmlspecialchars($booking['house_title']) ?></h3>
                                <p class="text-slate-500 text-sm mb-2 flex items-center gap-2">
                                    <i class="bi bi-geo-alt-fill text-blue-500"></i>
                                    <?= htmlspecialchars($booking['location']) ?>
                                </p>
                                <p class="text-slate-500 text-sm">
                                    <i class="bi bi-hash text-blue-500"></i>
                                    Booking #<?= str_pad($booking['id'], 6, '0', STR_PAD_LEFT) ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Info Notice -->
                    <div class="rating-info-card rounded-xl p-4 mb-6">
                        <div class="flex items-start gap-3">
                            <i class="bi bi-lightbulb text-amber-600 text-lg mt-0.5"></i>
                            <div>
                                <p class="text-sm font-semibold text-amber-800">Why Rate?</p>
                                <p class="text-xs text-amber-700 mt-1">Your feedback helps us improve our services and helps other tenants make informed decisions.</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Rating Form -->
                    <form method="POST" id="ratingForm">
                        <input type="hidden" name="booking_id" value="<?= $booking_id ?>">
                        
                        <!-- Star Rating -->
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-slate-700 mb-3 text-center">
                                <i class="bi bi-star text-amber-500 me-2"></i>
                                How would you rate your experience?
                            </label>
                            <div class="star-rating" id="starRating">
                                <span class="star" data-value="1"><i class="bi bi-star-fill"></i></span>
                                <span class="star" data-value="2"><i class="bi bi-star-fill"></i></span>
                                <span class="star" data-value="3"><i class="bi bi-star-fill"></i></span>
                                <span class="star" data-value="4"><i class="bi bi-star-fill"></i></span>
                                <span class="star" data-value="5"><i class="bi bi-star-fill"></i></span>
                            </div>
                            <input type="hidden" name="rating" id="ratingValue" required>
                            <p class="text-center text-sm text-slate-500 mt-2" id="ratingText">Select a rating</p>
                        </div>
                        
                        <!-- Comment -->
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                <i class="bi bi-chat-dots text-blue-600 me-2"></i>
                                Your Review (Optional)
                            </label>
                            <textarea 
                                name="comment" 
                                id="comment"
                                class="input-field w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none bg-slate-50"
                                placeholder="Share your experience with this property... What did you like? What could be improved?"
                            ></textarea>
                            <p class="text-xs text-slate-500 mt-1 text-right"><span id="charCount">0</span>/500 characters</p>
                        </div>
                        
                        <!-- Rating Guide -->
                        <div class="bg-slate-50 rounded-xl p-4 mb-6 border border-slate-200">
                            <p class="text-sm font-semibold text-slate-700 mb-3">Rating Guide:</p>
                            <div class="grid grid-cols-5 gap-2 text-xs text-center">
                                <div class="text-slate-500">
                                    <i class="bi bi-star-fill text-red-400"></i>
                                    <p>Very Poor</p>
                                </div>
                                <div class="text-slate-500">
                                    <i class="bi bi-star-fill text-orange-400"></i>
                                    <p>Poor</p>
                                </div>
                                <div class="text-slate-500">
                                    <i class="bi bi-star-fill text-yellow-400"></i>
                                    <p>Average</p>
                                </div>
                                <div class="text-slate-500">
                                    <i class="bi bi-star-fill text-lime-500"></i>
                                    <p>Good</p>
                                </div>
                                <div class="text-slate-500">
                                    <i class="bi bi-star-fill text-green-500"></i>
                                    <p>Excellent</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Submit Button -->
                        <button 
                            type="submit" 
                            id="submitBtn"
                            class="btn-primary-gradient w-full text-white font-semibold py-4 rounded-xl shadow-lg flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed"
                            disabled
                        >
                            <i class="bi bi-send"></i>
                            Submit Review
                        </button>
                        
                        <!-- Cancel Link -->
                        <a href="my_bookings.php" class="btn-outline-secondary w-full text-slate-600 font-semibold py-3 rounded-xl flex items-center justify-center gap-2 mt-3">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                    </form>
                    <?php else: ?>
                    <!-- No Booking Found -->
                    <div class="text-center py-12">
                        <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="bi bi-exclamation-circle text-4xl text-slate-400"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 mb-2">Booking Not Found</h3>
                        <p class="text-slate-500 mb-6">We couldn't find the booking you're looking for.</p>
                        <a href="my_bookings.php" class="btn-primary-gradient text-white font-semibold px-6 py-3 rounded-xl inline-flex items-center gap-2">
                            <i class="bi bi-calendar-check"></i> View My Bookings
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Footer -->
                <div class="bg-slate-50 px-8 py-4 border-t border-slate-200">
                    <div class="flex items-center justify-between text-xs text-slate-500">
                        <span>
                            <i class="bi bi-shield-check text-green-500 me-1"></i>
                            Your review is secure
                        </span>
                        <a href="../contact.php" class="text-blue-600 hover:text-blue-800 transition flex items-center gap-1">
                            <i class="bi bi-question-circle"></i> Need Help?
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Additional Info -->
            <?php if($booking): ?>
            <div class="glass-card rounded-2xl p-6 mt-6 animate-fade-in" style="animation-delay: 0.2s;">
                <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <i class="bi bi-info-circle text-blue-600"></i>
                    Review Guidelines
                </h3>
                <div class="space-y-3 text-sm">
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-check text-green-600 text-xs"></i>
                        </div>
                        <p class="text-slate-600">Be honest and fair in your rating based on your actual experience</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-check text-green-600 text-xs"></i>
                        </div>
                        <p class="text-slate-600">Avoid using offensive language or personal attacks</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-check text-green-600 text-xs"></i>
                        </div>
                        <p class="text-slate-600">Focus on the property and service, not unrelated factors</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-check text-green-600 text-xs"></i>
                        </div>
                        <p class="text-slate-600">Your review will be visible to other users after submission</p>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        const stars = document.querySelectorAll('.star');
        const ratingValue = document.getElementById('ratingValue');
        const ratingText = document.getElementById('ratingText');
        const submitBtn = document.getElementById('submitBtn');
        const comment = document.getElementById('comment');
        const charCount = document.getElementById('charCount');
        
        const ratingLabels = ['', 'Very Poor', 'Poor', 'Average', 'Good', 'Excellent'];
        
        // Star rating interaction
        stars.forEach(star => {
            star.addEventListener('click', function() {
                const value = parseInt(this.dataset.value);
                ratingValue.value = value;
                updateStars(value);
                ratingText.textContent = ratingLabels[value];
                checkFormValidity();
            });
            
            star.addEventListener('mouseenter', function() {
                const value = parseInt(this.dataset.value);
                updateStars(value);
                ratingText.textContent = ratingLabels[value];
            });
        });
        
        document.getElementById('starRating').addEventListener('mouseleave', function() {
            const currentValue = parseInt(ratingValue.value) || 0;
            updateStars(currentValue);
            ratingText.textContent = currentValue ? ratingLabels[currentValue] : 'Select a rating';
        });
        
        function updateStars(value) {
            stars.forEach(star => {
                const starValue = parseInt(star.dataset.value);
                if(starValue <= value) {
                    star.classList.add('active');
                } else {
                    star.classList.remove('active');
                }
            });
        }
        
        // Character count for comment
        comment.addEventListener('input', function() {
            const length = this.value.length;
            charCount.textContent = length;
            
            if(length > 500) {
                this.value = this.value.substring(0, 500);
                charCount.textContent = 500;
            }
        });
        
        // Check form validity
        function checkFormValidity() {
            const hasRating = ratingValue.value && parseInt(ratingValue.value) > 0;
            submitBtn.disabled = !hasRating;
        }
        
        // Form submission
        document.getElementById('ratingForm').addEventListener('submit', function(e) {
            if(!ratingValue.value || parseInt(ratingValue.value) <= 0) {
                e.preventDefault();
                alert('Please select a rating');
                return;
            }
            
            // Show loading state
            submitBtn.innerHTML = `
                <i class="bi bi-hourglass-split animate-spin"></i>
                <span>Submitting Review...</span>
            `;
            submitBtn.disabled = true;
        });
        
        // Add animation to stars
        stars.forEach((star, index) => {
            star.style.animationDelay = (index * 0.1) + 's';
        });
    </script>
</body>
</html>
```