
<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['role']) || ($_SESSION['role'] !== 'manager' && $_SESSION['role'] !== 'admin')){
    header("Location: ../auth/login.php");
    exit;
}

$manager_name = $_SESSION['name'] ?? 'Manager';
$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])){
    $booking_id = mysqli_real_escape_string($conn, $_POST['booking_id']);
    $action = mysqli_real_escape_string($conn, $_POST['action']);
    
    if($action === 'approve'){
        if(mysqli_query($conn, "UPDATE bookings SET approval_status = 'approved' WHERE id = '$booking_id'")){
            mysqli_query($conn, "INSERT INTO activities (activity) VALUES ('Manager ($manager_name) approved booking #$booking_id')");
            $success = "Booking approved successfully!";
        } else {
            $error = "Failed to approve booking: " . mysqli_error($conn);
        }
    } elseif($action === 'reject'){
        if(mysqli_query($conn, "UPDATE bookings SET approval_status = 'rejected' WHERE id = '$booking_id'")){
            mysqli_query($conn, "INSERT INTO activities (activity) VALUES ('Manager ($manager_name) rejected booking #$booking_id')");
            $success = "Booking rejected successfully!";
        } else {
            $error = "Failed to reject booking: " . mysqli_error($conn);
        }
    }
}

// Get filter parameters
$status_filter = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Build query
$query = "SELECT b.*, h.title, h.price, h.location, h.image FROM bookings b JOIN houses h ON b.house_id = h.id WHERE 1=1";

if(!empty($status_filter)){
    $query .= " AND b.approval_status = '$status_filter'";
}

if(!empty($search)){
    $query .= " AND (b.client_name LIKE '%$search%' OR b.client_phone LIKE '%$search%' OR h.title LIKE '%$search%')";
}

$query .= " ORDER BY b.id DESC";

$bookings = mysqli_query($conn, $query);
$total_bookings = mysqli_num_rows($bookings);

// Get statistics
$total_bookings_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings"))['count'] ?? 0;
$pending_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings WHERE approval_status = 'pending'"))['count'] ?? 0;
$approved_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings WHERE approval_status = 'approved'"))['count'] ?? 0;
$rejected_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings WHERE approval_status = 'rejected'"))['count'] ?? 0;
$total_revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) as total FROM bookings WHERE status = 'paid'"))['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approve Bookings | Manager Dashboard</title>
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
            box-shadow: 0 0 30px rgba(245, 158, 11, 0.5);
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
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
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
        
        .btn-danger-gradient {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            transition: all 0.3s ease;
        }
        
        .btn-danger-gradient:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(239, 68, 68, 0.4);
        }
        
        .btn-warning-gradient {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            transition: all 0.3s ease;
        }
        
        .btn-warning-gradient:hover {
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(245, 158, 11, 0.4);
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
            background: linear-gradient(90deg, #f59e0b, #d97706);
            transition: width 0.3s ease;
        }
        
        .nav-link-hover:hover::after {
            width: 100%;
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
        
        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }
        
        .status-approved {
            background: #dcfce7;
            color: #166534;
        }
        
        .status-rejected {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .status-paid {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        
        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .alert-success {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            border: 1px solid #86efac;
            color: #166534;
        }
        
        .alert-error {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            border: 1px solid #fca5a5;
            color: #991b1b;
        }
        
        .search-input {
            transition: all 0.3s ease;
        }
        
        .search-input:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
        }
        
        .modal-overlay {
            background: rgba(0, 0, 0, 0.75);
            backdrop-filter: blur(4px);
        }
        
        .property-thumbnail {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 12px;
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
            <div class="w-10 h-10 bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg logo-glow">
                <i class="bi bi-person-badge text-white text-lg"></i>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-slate-800 tracking-tight">
                    Manager<span class="text-amber-600">Dashboard</span>
                </h1>
                <p class="text-xs text-slate-500">Welcome back, <?= htmlspecialchars($manager_name) ?></p>
            </div>
        </div>
        
        <div class="hidden md:flex items-center gap-8">
            <a href="dashboard.php" class="nav-link-hover text-sm font-semibold text-slate-600 hover:text-amber-600 transition">Dashboard</a>
            <a href="manage_houses.php" class="nav-link-hover text-sm font-semibold text-slate-600 hover:text-amber-600 transition">Properties</a>
            <a href="approve_bookings.php" class="nav-link-hover text-sm font-semibold text-amber-600">Bookings</a>
            <a href="reports.php" class="nav-link-hover text-sm font-semibold text-slate-600 hover:text-amber-600 transition">Reports</a>
        </div>
        
        <div class="flex items-center gap-4">
            <a href="../index.php" class="text-sm font-semibold text-slate-600 hover:text-amber-600 transition flex items-center gap-2">
                <i class="bi bi-house"></i>
                <span class="hidden sm:inline">View Site</span>
            </a>
            <a href="../auth/logout.php" class="btn-primary-gradient text-white font-semibold px-5 py-2.5 rounded-xl shadow-md flex items-center gap-2">
                <i class="bi bi-box-arrow-right"></i>
                <span class="hidden sm:inline">Logout</span>
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="min-h-screen px-4 py-8">
        <div class="max-w-7xl mx-auto animate-fade-in">
            <!-- Page Header -->
            <div class="mb-8">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl flex items-center justify-center shadow-lg floating">
                            <i class="bi bi-check2-circle text-white text-2xl"></i>
                        </div>
                        <div>
                            <h2 class="text-3xl font-extrabold text-white">Booking Approvals</h2>
                            <p class="text-slate-300 text-sm">Review and manage all booking requests</p>
                        </div>
                    </div>
                    <a href="dashboard.php" class="btn-primary-gradient text-white font-semibold px-5 py-3 rounded-xl shadow-lg flex items-center gap-2 w-fit">
                        <i class="bi bi-arrow-left"></i>
                        <span>Back to Dashboard</span>
                    </a>
                </div>
            </div>

            <!-- Alerts -->
            <?php if($success): ?>
            <div class="alert-success rounded-xl p-4 mb-6 flex items-center gap-3 animate-fade-in">
                <i class="bi bi-check-circle-fill text-xl"></i>
                <span class="font-semibold"><?= htmlspecialchars($success) ?></span>
            </div>
            <?php endif; ?>
            
            <?php if($error): ?>
            <div class="alert-error rounded-xl p-4 mb-6 flex items-center gap-3 animate-fade-in">
                <i class="bi bi-exclamation-circle-fill text-xl"></i>
                <span class="font-semibold"><?= htmlspecialchars($error) ?></span>
            </div>
            <?php endif; ?>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
                <div class="glass-card rounded-2xl p-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                            <i class="bi bi-inbox text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-2xl font-extrabold text-slate-800"><?= $total_bookings_count ?></p>
                            <p class="text-xs text-slate-500">Total Bookings</p>
                        </div>
                    </div>
                </div>
                <div class="glass-card rounded-2xl p-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center">
                            <i class="bi bi-clock text-amber-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-2xl font-extrabold text-slate-800"><?= $pending_bookings ?></p>
                            <p class="text-xs text-slate-500">Pending</p>
                        </div>
                    </div>
                </div>
                <div class="glass-card rounded-2xl p-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                            <i class="bi bi-check-circle text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-2xl font-extrabold text-slate-800"><?= $approved_bookings ?></p>
                            <p class="text-xs text-slate-500">Approved</p>
                        </div>
                    </div>
                </div>
                <div class="glass-card rounded-2xl p-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                            <i class="bi bi-x-circle text-red-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-2xl font-extrabold text-slate-800"><?= $rejected_bookings ?></p>
                            <p class="text-xs text-slate-500">Rejected</p>
                        </div>
                    </div>
                </div>
                <div class="glass-card rounded-2xl p-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                            <i class="bi bi-currency-dollar text-purple-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-lg font-extrabold text-slate-800"><?= number_format($total_revenue) ?></p>
                            <p class="text-xs text-slate-500">Revenue (RWF)</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters & Search -->
            <div class="glass-card rounded-2xl p-6 mb-8">
                <form method="GET" class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1 relative">
                        <i class="bi bi-search text-slate-400 absolute left-4 top-1/2 -translate-y-1/2 text-lg"></i>
                        <input 
                            type="text" 
                            name="search"
                            class="search-input w-full pl-12 pr-4 py-3 border border-slate-200 rounded-xl focus:outline-none bg-white"
                            placeholder="Search by client name, phone, or property..."
                            value="<?= htmlspecialchars($search) ?>"
                        >
                    </div>
                    <select name="status" class="search-input px-4 py-3 border border-slate-200 rounded-xl focus:outline-none bg-white">
                        <option value="">All Status</option>
                        <option value="pending" <?= $status_filter === 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="approved" <?= $status_filter === 'approved' ? 'selected' : '' ?>>Approved</option>
                        <option value="rejected" <?= $status_filter === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                    </select>
                    <button type="submit" class="btn-primary-gradient text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2">
                        <i class="bi bi-funnel"></i>
                        <span class="hidden sm:inline">Filter</span>
                    </button>
                    <a href="approve_bookings.php" class="btn-outline-secondary text-slate-600 font-semibold px-6 py-3 rounded-xl flex items-center gap-2">
                        <i class="bi bi-x-circle"></i>
                        <span class="hidden sm:inline">Clear</span>
                    </a>
                </form>
                
                <!-- Results Count -->
                <div class="flex items-center justify-between mt-4 pt-4 border-t border-slate-200">
                    <p class="text-slate-600 text-sm">
                        Showing <span class="font-semibold text-slate-800"><?= $total_bookings ?></span> booking/bookings
                    </p>
                    <?php if($pending_bookings > 0): ?>
                    <span class="status-badge status-pending">
                        <i class="bi bi-clock"></i>
                        <?= $pending_bookings ?> Pending Approval
                    </span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Bookings List -->
            <?php if($total_bookings > 0): ?>
            <div class="space-y-4">
                <?php while($row = mysqli_fetch_assoc($bookings)): ?>
                <div class="glass-card rounded-2xl overflow-hidden booking-card animate-fade-in">
                    <div class="p-6">
                        <div class="flex flex-col lg:flex-row lg:items-center gap-6">
                            <!-- Property Image -->
                            <div class="flex-shrink-0">
                                <img src="../uploads/houses/<?= htmlspecialchars($row['image']) ?>" 
                                     class="property-thumbnail"
                                     alt="<?= htmlspecialchars($row['title']) ?>"
                                     onerror="this.src='https://via.placeholder.com/80x80?text=Property'">
                            </div>
                            
                            <!-- Booking Info -->
                            <div class="flex-1">
                                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-3">
                                    <div>
                                        <h3 class="font-bold text-lg text-slate-800"><?= htmlspecialchars($row['client_name']) ?></h3>
                                        <p class="text-slate-500 text-sm">
                                            <i class="bi bi-telephone text-blue-500 me-1"></i>
                                            <?= htmlspecialchars($row['client_phone']) ?>
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs text-slate-400">Booking #</span>
                                        <span class="font-mono font-semibold text-slate-700"><?= str_pad($row['id'], 6, '0', STR_PAD_LEFT) ?></span>
                                    </div>
                                </div>
                                
                                <!-- Property Details -->
                                <div class="bg-slate-50 rounded-xl p-3 mb-3">
                                    <div class="flex flex-wrap items-center gap-4 text-sm">
                                        <span class="flex items-center gap-1 text-slate-600">
                                            <i class="bi bi-building text-blue-500"></i>
                                            <?= htmlspecialchars($row['title']) ?>
                                        </span>
                                        <span class="flex items-center gap-1 text-slate-600">
                                            <i class="bi bi-geo-alt-fill text-blue-500"></i>
                                            <?= htmlspecialchars($row['location']) ?>
                                        </span>
                                        <span class="flex items-center gap-1 text-slate-600">
                                            <i class="bi bi-currency-dollar text-green-500"></i>
                                            <?= number_format($row['price']) ?> RWF
                                        </span>
                                    </div>
                                </div>
                                
                                <!-- Status Badges -->
                                <div class="flex flex-wrap items-center gap-3">
                                    <div>
                                        <p class="text-xs text-slate-500 mb-1">Approval Status</p>
                                        <?php if($row['approval_status'] === 'approved'): ?>
                                            <span class="status-badge status-approved">
                                                <i class="bi bi-check-circle-fill"></i>
                                                <?= $row['approval_status'] ?>
                                            </span>
                                        <?php elseif($row['approval_status'] === 'rejected'): ?>
                                            <span class="status-badge status-rejected">
                                                <i class="bi bi-x-circle-fill"></i>
                                                <?= $row['approval_status'] ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="status-badge status-pending">
                                                <i class="bi bi-clock"></i>
                                                <?= $row['approval_status'] ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <p class="text-xs text-slate-500 mb-1">Payment Status</p>
                                        <?php if($row['status'] === 'paid'): ?>
                                            <span class="status-badge status-paid">
                                                <i class="bi bi-check-circle-fill"></i>
                                                <?= $row['status'] ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="status-badge status-pending">
                                                <i class="bi bi-clock"></i>
                                                <?= $row['status'] ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <p class="text-xs text-slate-500 mb-1">Amount</p>
                                        <span class="font-bold text-slate-800"><?= number_format($row['amount']) ?> RWF</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="flex flex-col gap-2 lg:flex-shrink-0">
                                <?php if($row['approval_status'] === 'pending'): ?>
                                <form method="POST" class="flex flex-col gap-2">
                                    <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                                    <button name="action" value="approve" class="btn-success-gradient text-white font-semibold px-4 py-2.5 rounded-xl text-sm flex items-center justify-center gap-2">
                                        <i class="bi bi-check-circle"></i> Approve
                                    </button>
                                    <button name="action" value="reject" class="btn-danger-gradient text-white font-semibold px-4 py-2.5 rounded-xl text-sm flex items-center justify-center gap-2">
                                        <i class="bi bi-x-circle"></i> Reject
                                    </button>
                                </form>
                                <?php else: ?>
                                <div class="text-center px-4 py-2 text-slate-400 text-sm">
                                    <i class="bi bi-info-circle"></i>
                                    <p>No action needed</p>
                                </div>
                                <?php endif; ?>
                                <a href="booking_details.php?id=<?= $row['id'] ?>" class="btn-outline-secondary text-slate-600 font-semibold px-4 py-2.5 rounded-xl text-sm flex items-center justify-center gap-2">
                                    <i class="bi bi-eye"></i> View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <!-- Empty State -->
            <div class="glass-card rounded-3xl overflow-hidden text-center py-16">
                <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6 floating">
                    <i class="bi bi-inbox text-5xl text-slate-300"></i>
                </div>
                <h3 class="text-2xl font-extrabold text-slate-800 mb-2">No Bookings Found</h3>
                <p class="text-slate-500 mb-6 max-w-md mx-auto">
                    <?php if(!empty($search) || !empty($status_filter)): ?>
                        No bookings match your search criteria. Try adjusting your filters.
                    <?php else: ?>
                        There are no booking requests at the moment. Check back later.
                    <?php endif; ?>
                </p>
                <div class="flex flex-wrap gap-4 justify-center">
                    <?php if(!empty($search) || !empty($status_filter)): ?>
                    <a href="approve_bookings.php" class="btn-primary-gradient text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2">
                        <i class="bi bi-x-circle"></i> Clear Filters
                    </a>
                    <?php endif; ?>
                    <a href="dashboard.php" class="btn-outline-secondary text-slate-600 font-semibold px-6 py-3 rounded-xl flex items-center gap-2">
                        <i class="bi bi-speedometer2"></i> Back to Dashboard
                    </a>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Quick Actions -->
            <div class="flex flex-wrap gap-4 mt-8 justify-center">
                <a href="dashboard.php" class="glass-card text-slate-600 font-semibold px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-white/50 transition">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="manage_houses.php" class="glass-card text-slate-600 font-semibold px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-white/50 transition">
                    <i class="bi bi-building"></i> Manage Properties
                </a>
                <a href="reports.php" class="glass-card text-slate-600 font-semibold px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-white/50 transition">
                    <i class="bi bi-graph-up"></i> View Reports
                </a>
            </div>
        </div>
    </div>

    <script>
        // Add stagger animation to booking cards
        document.querySelectorAll('.booking-card').forEach((card, index) => {
            card.style.animationDelay = (index * 0.1) + 's';
        });
        
        // Auto-hide success/error messages after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert-success, .alert-error');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>
</body>
</html>