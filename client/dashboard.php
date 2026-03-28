
<?php
session_start();
include("../config/db.php");

// Check if user is logged in (using session from login or booking)
if(!isset($_SESSION['client_phone']) && !isset($_SESSION['user_id'])){
    header("Location: ../index.php");
    exit;
}

$phone = $_SESSION['client_phone'] ?? '';
$name = $_SESSION['client_name'] ?? $_SESSION['name'] ?? 'Guest';

// Use mysqli instead of PDO for consistency
$stmt = mysqli_prepare($conn, "SELECT b.*, h.title, h.location, h.image FROM bookings b JOIN houses h ON b.house_id = h.id WHERE b.client_phone = ? ORDER BY b.id DESC");
if($stmt){
    mysqli_stmt_bind_param($stmt, "s", $phone);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $bookings = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
} else {
    $bookings = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings | RentalHouse</title>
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
        
        .booking-card {
            transition: all 0.3s ease;
        }
        
        .booking-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }
        
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.375rem 0.875rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }
        
        .status-approved {
            background: #dcfce7;
            color: #166534;
        }
        
        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }
        
        .status-rejected {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .status-paid {
            background: #dbeafe;
            color: #1e40af;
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
        
        .btn-success-gradient {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            transition: all 0.3s ease;
        }
        
        .btn-success-gradient:hover {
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
        
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }
        
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        
        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .property-thumbnail {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 12px;
        }
        
        .action-btn {
            transition: all 0.2s ease;
        }
        
        .action-btn:hover {
            transform: scale(1.05);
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
        
        <div class="flex items-center gap-4">
            <a href="../index.php" class="text-sm font-semibold text-slate-600 hover:text-blue-600 transition flex items-center gap-2">
                <i class="bi bi-house"></i> Home
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="min-h-screen px-4 py-12">
        <div class="max-w-6xl mx-auto animate-fade-in">
            <!-- Page Header -->
            <div class="mb-8">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-600 to-blue-800 rounded-2xl flex items-center justify-center shadow-lg floating">
                        <i class="bi bi-calendar-check text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-extrabold text-white">My Bookings</h1>
                        <p class="text-slate-300 text-sm">Manage and track your property bookings</p>
                    </div>
                </div>
                
                <!-- Stats Cards -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                    <div class="glass-card rounded-2xl p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                                <i class="bi bi-inbox text-blue-600"></i>
                            </div>
                            <div>
                                <p class="text-2xl font-extrabold text-slate-800"><?= count($bookings) ?></p>
                                <p class="text-xs text-slate-500">Total Bookings</p>
                            </div>
                        </div>
                    </div>
                    <div class="glass-card rounded-2xl p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                                <i class="bi bi-check-circle text-green-600"></i>
                            </div>
                            <div>
                                <p class="text-2xl font-extrabold text-slate-800"><?= count(array_filter($bookings, fn($b) => $b['approval_status'] === 'approved')) ?></p>
                                <p class="text-xs text-slate-500">Approved</p>
                            </div>
                        </div>
                    </div>
                    <div class="glass-card rounded-2xl p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center">
                                <i class="bi bi-clock text-amber-600"></i>
                            </div>
                            <div>
                                <p class="text-2xl font-extrabold text-slate-800"><?= count(array_filter($bookings, fn($b) => $b['approval_status'] === 'pending')) ?></p>
                                <p class="text-xs text-slate-500">Pending</p>
                            </div>
                        </div>
                    </div>
                    <div class="glass-card rounded-2xl p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center">
                                <i class="bi bi-wallet2 text-emerald-600"></i>
                            </div>
                            <div>
                                <p class="text-2xl font-extrabold text-slate-800"><?= count(array_filter($bookings, fn($b) => $b['status'] === 'paid')) ?></p>
                                <p class="text-xs text-slate-500">Paid</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bookings List -->
            <?php if(count($bookings) > 0): ?>
            <div class="space-y-4">
                <?php foreach($bookings as $b): ?>
                <div class="glass-card rounded-2xl overflow-hidden booking-card">
                    <div class="p-6">
                        <div class="flex flex-col md:flex-row md:items-center gap-6">
                            <!-- Property Image -->
                            <div class="flex-shrink-0">
                                <img src="../uploads/houses/<?= htmlspecialchars($b['image']) ?>" 
                                     class="property-thumbnail"
                                     alt="<?= htmlspecialchars($b['title']) ?>"
                                     onerror="this.src='https://via.placeholder.com/80x80?text=Property'">
                            </div>
                            
                            <!-- Property Info -->
                            <div class="flex-1">
                                <h3 class="font-bold text-lg text-slate-800 mb-1"><?= htmlspecialchars($b['title']) ?></h3>
                                <p class="text-slate-500 text-sm mb-2">
                                    <i class="bi bi-geo-alt-fill text-blue-500 me-1"></i>
                                    <?= htmlspecialchars($b['location']) ?>
                                </p>
                                <div class="flex items-center gap-4 text-sm">
                                    <span class="text-slate-600">
                                        <i class="bi bi-hash me-1"></i>
                                        Booking #<?= str_pad($b['id'], 6, '0', STR_PAD_LEFT) ?>
                                    </span>
                                    <span class="text-slate-600">
                                        <i class="bi bi-currency-dollar me-1"></i>
                                        <?= number_format($b['amount']) ?> RWF
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Status Badges -->
                            <div class="flex flex-col sm:flex-row gap-3">
                                <div>
                                    <p class="text-xs text-slate-500 mb-1">Approval</p>
                                    <?php if($b['approval_status'] === 'approved'): ?>
                                        <span class="status-badge status-approved">
                                            <i class="bi bi-check-circle-fill"></i>
                                            <?= $b['approval_status'] ?>
                                        </span>
                                    <?php elseif($b['approval_status'] === 'rejected'): ?>
                                        <span class="status-badge status-rejected">
                                            <i class="bi bi-x-circle-fill"></i>
                                            <?= $b['approval_status'] ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="status-badge status-pending">
                                            <i class="bi bi-clock"></i>
                                            <?= $b['approval_status'] ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-500 mb-1">Payment</p>
                                    <?php if($b['status'] === 'paid'): ?>
                                        <span class="status-badge status-paid">
                                            <i class="bi bi-check-circle-fill"></i>
                                            <?= $b['status'] ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="status-badge status-pending">
                                            <i class="bi bi-clock"></i>
                                            <?= $b['status'] ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="flex flex-col gap-2">
                                <?php if($b['approval_status'] === 'approved' && $b['status'] === 'pending'): ?>
                                    <a href="../payments/pay.php?id=<?= $b['id'] ?>" 
                                       class="action-btn btn-success-gradient text-white font-semibold px-4 py-2 rounded-xl text-sm flex items-center justify-center gap-2">
                                        <i class="bi bi-credit-card"></i> Pay Now
                                    </a>
                                <?php elseif($b['approval_status'] === 'approved' && $b['status'] === 'paid'): ?>
                                    <a href="rating.php?booking_id=<?= $b['id'] ?>" 
                                       class="action-btn btn-outline-secondary text-slate-600 font-semibold px-4 py-2 rounded-xl text-sm flex items-center justify-center gap-2">
                                        <i class="bi bi-star"></i> Rate Property
                                    </a>
                                <?php elseif($b['approval_status'] === 'rejected'): ?>
                                    <span class="text-slate-400 text-sm px-4 py-2">Booking Rejected</span>
                                <?php else: ?>
                                    <span class="text-slate-400 text-sm px-4 py-2">Waiting Approval</span>
                                <?php endif; ?>
                                <a href="booking_details.php?id=<?= $b['id'] ?>" 
                                   class="action-btn btn-outline-secondary text-slate-600 font-semibold px-4 py-2 rounded-xl text-sm flex items-center justify-center gap-2">
                                    <i class="bi bi-eye"></i> View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <!-- Empty State -->
            <div class="glass-card rounded-3xl overflow-hidden empty-state">
                <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6 floating">
                    <i class="bi bi-calendar-x text-5xl text-slate-300"></i>
                </div>
                <h3 class="text-2xl font-extrabold text-slate-800 mb-2">No Bookings Yet</h3>
                <p class="text-slate-500 mb-6 max-w-md mx-auto">
                    You haven't made any bookings yet. Start exploring our available properties and find your perfect home!
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="../houses.php" class="btn-primary-gradient text-white font-semibold px-6 py-3 rounded-xl flex items-center justify-center gap-2">
                        <i class="bi bi-house"></i> Browse Properties
                    </a>
                    <a href="../ai/assistant.php" class="btn-outline-secondary text-slate-600 font-semibold px-6 py-3 rounded-xl flex items-center justify-center gap-2">
                        <i class="bi bi-robot"></i> AI Assistant
                    </a>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Quick Actions -->
            <div class="flex flex-wrap gap-4 mt-8 justify-center">
                <a href="../houses.php" class="btn-primary-gradient text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2">
                    <i class="bi bi-house"></i> Browse More Houses
                </a>
                <a href="../ai/assistant.php" class="btn-outline-secondary text-slate-600 font-semibold px-6 py-3 rounded-xl flex items-center gap-2">
                    <i class="bi bi-robot"></i> AI Assistant
                </a>
                <a href="../contact.php" class="btn-outline-secondary text-slate-600 font-semibold px-6 py-3 rounded-xl flex items-center gap-2">
                    <i class="bi bi-headset"></i> Contact Support
                </a>
            </div>
        </div>
    </div>

    <script>
        // Add stagger animation to booking cards
        document.querySelectorAll('.booking-card').forEach((card, index) => {
            card.style.animationDelay = (index * 0.1) + 's';
        });
    </script>
</body>
</html>
