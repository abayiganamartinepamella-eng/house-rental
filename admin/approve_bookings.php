
<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

$admin_name = $_SESSION['name'] ?? 'Administrator';
$error = '';
$success = '';

// Handle approve/reject actions
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])){
    $booking_id = mysqli_real_escape_string($conn, $_POST['booking_id']);
    $action = mysqli_real_escape_string($conn, $_POST['action']);
    
    if($action === 'approve'){
        if(mysqli_query($conn, "UPDATE bookings SET approval_status = 'approved' WHERE id = '$booking_id'")){
            mysqli_query($conn, "INSERT INTO activities (activity) VALUES ('Admin ($admin_name) approved booking #$booking_id')");
            $success = "Booking approved successfully!";
        } else {
            $error = "Failed to approve booking: " . mysqli_error($conn);
        }
    } elseif($action === 'reject'){
        if(mysqli_query($conn, "UPDATE bookings SET approval_status = 'rejected' WHERE id = '$booking_id'")){
            mysqli_query($conn, "INSERT INTO activities (activity) VALUES ('Admin ($admin_name) rejected booking #$booking_id')");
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
$query = "SELECT b.*, h.title as house_title, h.location, h.price, h.image FROM bookings b JOIN houses h ON b.house_id = h.id WHERE 1=1";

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
    <title>Approve Bookings | Admin Dashboard</title>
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
        
        .sidebar {
            background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-item {
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        
        .sidebar-item:hover {
            background: rgba(239, 68, 68, 0.1);
            border-left-color: #ef4444;
            transform: translateX(5px);
        }
        
        .sidebar-item.active {
            background: linear-gradient(90deg, rgba(239, 68, 68, 0.2) 0%, transparent 100%);
            border-left-color: #ef4444;
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }
        
        .stat-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.05) 100%);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(239, 68, 68, 0.2);
            border-color: rgba(239, 68, 68, 0.3);
        }
        
        .logo-glow {
            box-shadow: 0 0 40px rgba(239, 68, 68, 0.6);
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
        
        .booking-card {
            transition: all 0.3s ease;
        }
        
        .booking-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(239, 68, 68, 0.2);
        }
        
        .btn-primary-gradient {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            transition: all 0.3s ease;
        }
        
        .btn-primary-gradient:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(239, 68, 68, 0.4);
        }
        
        .btn-success-gradient {
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
            transition: all 0.3s ease;
        }
        
        .btn-success-gradient:hover {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(34, 197, 94, 0.4);
        }
        
        .btn-danger-gradient {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            transition: all 0.3s ease;
        }
        
        .btn-danger-gradient:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(239, 68, 68, 0.4);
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
            background: rgba(245, 158, 11, 0.2);
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }
        
        .status-approved {
            background: rgba(34, 197, 94, 0.2);
            color: #4ade80;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }
        
        .status-rejected {
            background: rgba(239, 68, 68, 0.2);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }
        
        .status-paid {
            background: rgba(59, 130, 246, 0.2);
            color: #60a5fa;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }
        
        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: white;
        }
        
        .notification-dot {
            position: absolute;
            top: -2px;
            right: -2px;
            width: 10px;
            height: 10px;
            background: #ef4444;
            border-radius: 50%;
            border: 2px solid #1a1a2e;
        }
        
        .system-status {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1rem;
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.2);
            border-radius: 12px;
        }
        
        .scrollbar-custom::-webkit-scrollbar {
            width: 6px;
        }
        
        .scrollbar-custom::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 3px;
        }
        
        .scrollbar-custom::-webkit-scrollbar-thumb {
            background: rgba(239, 68, 68, 0.5);
            border-radius: 3px;
        }
        
        .scrollbar-custom::-webkit-scrollbar-thumb:hover {
            background: rgba(239, 68, 68, 0.7);
        }
        
        .search-input {
            transition: all 0.3s ease;
        }
        
        .search-input:focus {
            border-color: #ef4444;
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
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
        
        .table-row {
            transition: all 0.2s ease;
        }
        
        .table-row:hover {
            background: rgba(239, 68, 68, 0.1);
        }
    </style>
</head>
<body class="flex">
    <!-- Sidebar -->
    <aside class="sidebar w-64 min-h-screen fixed left-0 top-0 p-6 z-40 hidden lg:block">
        <!-- Logo -->
        <div class="flex items-center gap-3 mb-10">
            <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-red-700 rounded-xl flex items-center justify-center shadow-lg logo-glow">
                <i class="bi bi-shield-lock text-white text-xl"></i>
            </div>
            <div>
                <h1 class="text-lg font-extrabold text-white">Admin<span class="text-red-400">Panel</span></h1>
                <p class="text-xs text-slate-400">System Administration</p>
            </div>
        </div>
        
        <!-- Navigation -->
        <nav class="space-y-2">
            <a href="dashboard.php" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white">
                <i class="bi bi-speedometer2"></i>
                <span class="font-semibold">Dashboard</span>
            </a>
            <a href="users.php" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white">
                <i class="bi bi-people"></i>
                <span class="font-semibold">Users</span>
            </a>
            <a href="manage_houses.php" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white">
                <i class="bi bi-building"></i>
                <span class="font-semibold">Properties</span>
            </a>
            <a href="approve_bookings.php" class="sidebar-item active flex items-center gap-3 px-4 py-3 rounded-xl text-white">
                <i class="bi bi-calendar-check text-red-400"></i>
                <span class="font-semibold">Bookings</span>
                <?php if($pending_bookings > 0): ?>
                <span class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full"><?= $pending_bookings ?></span>
                <?php endif; ?>
            </a>
            <a href="reports.php" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white">
                <i class="bi bi-graph-up"></i>
                <span class="font-semibold">Reports</span>
            </a>
            <a href="activities.php" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white">
                <i class="bi bi-clock-history"></i>
                <span class="font-semibold">Activity Log</span>
            </a>
            <a href="settings.php" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white">
                <i class="bi bi-gear"></i>
                <span class="font-semibold">Settings</span>
            </a>
        </nav>
        
        <!-- Logout -->
        <div class="absolute bottom-6 left-6 right-6">
            <a href="../auth/logout.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-red-400 hover:bg-red-500/10 transition">
                <i class="bi bi-box-arrow-right"></i>
                <span class="font-semibold">Logout</span>
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 lg:ml-64 min-h-screen">
        <!-- Top Header -->
        <header class="sticky top-0 z-30 bg-[#1a1a2e]/80 backdrop-blur-xl border-b border-white/10 px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <button class="lg:hidden text-white">
                        <i class="bi bi-list text-2xl"></i>
                    </button>
                    <div>
                        <h2 class="text-xl font-bold text-white">Booking Approvals</h2>
                        <p class="text-sm text-slate-400">Review and manage all booking requests</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4">
                    <div class="hidden md:flex system-status">
                        <div class="w-2 h-2 bg-green-500 rounded-full pulse-dot"></div>
                        <span class="text-sm text-green-400 font-medium">System Online</span>
                    </div>
                    
                    <button class="relative w-10 h-10 bg-white/5 rounded-xl flex items-center justify-center text-slate-400 hover:text-white hover:bg-white/10 transition">
                        <i class="bi bi-bell text-lg"></i>
                        <?php if($pending_bookings > 0): ?>
                        <span class="notification-dot"></span>
                        <?php endif; ?>
                    </button>
                    
                    <div class="flex items-center gap-3 pl-4 border-l border-white/10">
                        <div class="avatar">
                            <?= strtoupper(substr($admin_name, 0, 1)) ?>
                        </div>
                        <div class="hidden md:block">
                            <p class="text-sm font-semibold text-white"><?= htmlspecialchars($admin_name) ?></p>
                            <p class="text-xs text-slate-400">Administrator</p>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Dashboard Content -->
        <div class="p-6">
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
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8 animate-fade-in">
                <div class="stat-card rounded-2xl p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-blue-500/20 rounded-xl flex items-center justify-center">
                            <i class="bi bi-inbox text-blue-400 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-3xl font-extrabold text-white mb-1"><?= $total_bookings_count ?></p>
                    <p class="text-sm text-slate-400">Total Bookings</p>
                </div>
                
                <div class="stat-card rounded-2xl p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-amber-500/20 rounded-xl flex items-center justify-center">
                            <i class="bi bi-clock text-amber-400 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-3xl font-extrabold text-white mb-1"><?= $pending_bookings ?></p>
                    <p class="text-sm text-slate-400">Pending</p>
                </div>
                
                <div class="stat-card rounded-2xl p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-green-500/20 rounded-xl flex items-center justify-center">
                            <i class="bi bi-check-circle text-green-400 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-3xl font-extrabold text-white mb-1"><?= $approved_bookings ?></p>
                    <p class="text-sm text-slate-400">Approved</p>
                </div>
                
                <div class="stat-card rounded-2xl p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-red-500/20 rounded-xl flex items-center justify-center">
                            <i class="bi bi-x-circle text-red-400 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-3xl font-extrabold text-white mb-1"><?= $rejected_bookings ?></p>
                    <p class="text-sm text-slate-400">Rejected</p>
                </div>
                
                <div class="stat-card rounded-2xl p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-purple-500/20 rounded-xl flex items-center justify-center">
                            <i class="bi bi-currency-dollar text-purple-400 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-2xl font-extrabold text-white mb-1"><?= number_format($total_revenue) ?></p>
                    <p class="text-sm text-slate-400">Revenue (RWF)</p>
                </div>
            </div>

            <!-- Filters & Search -->
            <div class="glass-card rounded-2xl p-6 mb-8 animate-fade-in" style="animation-delay: 0.1s;">
                <form method="GET" class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1 relative">
                        <i class="bi bi-search text-slate-400 absolute left-4 top-1/2 -translate-y-1/2 text-lg"></i>
                        <input 
                            type="text" 
                            name="search"
                            class="search-input w-full pl-12 pr-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white placeholder-slate-400"
                            placeholder="Search by client name, phone, or property..."
                            value="<?= htmlspecialchars($search) ?>"
                        >
                    </div>
                    <select name="status" class="search-input px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white">
                        <option value="">All Status</option>
                        <option value="pending" <?= $status_filter === 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="approved" <?= $status_filter === 'approved' ? 'selected' : '' ?>>Approved</option>
                        <option value="rejected" <?= $status_filter === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                    </select>
                    <button type="submit" class="btn-primary-gradient text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2">
                        <i class="bi bi-funnel"></i>
                        <span class="hidden sm:inline">Filter</span>
                    </button>
                    <a href="approve_bookings.php" class="text-slate-400 hover:text-white font-semibold px-6 py-3 rounded-xl border border-white/10 hover:bg-white/5 flex items-center gap-2 transition">
                        <i class="bi bi-x-circle"></i>
                        <span class="hidden sm:inline">Clear</span>
                    </a>
                </form>
                
                <div class="flex items-center justify-between mt-4 pt-4 border-t border-white/10">
                    <p class="text-slate-400 text-sm">
                        Showing <span class="font-semibold text-white"><?= $total_bookings ?></span> booking/bookings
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
                                     alt="<?= htmlspecialchars($row['house_title']) ?>"
                                     onerror="this.src='https://via.placeholder.com/80x80?text=Property'">
                            </div>
                            
                            <!-- Booking Info -->
                            <div class="flex-1">
                                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-3">
                                    <div>
                                        <h3 class="font-bold text-lg text-white"><?= htmlspecialchars($row['client_name']) ?></h3>
                                        <p class="text-slate-400 text-sm">
                                            <i class="bi bi-telephone text-red-400 me-1"></i>
                                            <?= htmlspecialchars($row['client_phone']) ?>
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs text-slate-500">Booking #</span>
                                        <span class="font-mono font-semibold text-white"><?= str_pad($row['id'], 6, '0', STR_PAD_LEFT) ?></span>
                                    </div>
                                </div>
                                
                                <!-- Property Details -->
                                <div class="bg-white/5 rounded-xl p-3 mb-3">
                                    <div class="flex flex-wrap items-center gap-4 text-sm">
                                        <span class="flex items-center gap-1 text-slate-300">
                                            <i class="bi bi-building text-red-400"></i>
                                            <?= htmlspecialchars($row['house_title']) ?>
                                        </span>
                                        <span class="flex items-center gap-1 text-slate-300">
                                            <i class="bi bi-geo-alt-fill text-red-400"></i>
                                            <?= htmlspecialchars($row['location']) ?>
                                        </span>
                                        <span class="flex items-center gap-1 text-slate-300">
                                            <i class="bi bi-currency-dollar text-green-400"></i>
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
                                        <span class="font-bold text-white"><?= number_format($row['amount']) ?> RWF</span>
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
                                <div class="text-center px-4 py-2 text-slate-500 text-sm">
                                    <i class="bi bi-info-circle"></i>
                                    <p>No action needed</p>
                                </div>
                                <?php endif; ?>
                                <a href="booking_details.php?id=<?= $row['id'] ?>" class="text-slate-400 hover:text-white font-semibold px-4 py-2.5 rounded-xl border border-white/10 hover:bg-white/5 text-sm flex items-center justify-center gap-2 transition">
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
            <div class="glass-card rounded-3xl overflow-hidden text-center py-16 animate-fade-in">
                <div class="w-24 h-24 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="bi bi-inbox text-5xl text-slate-400"></i>
                </div>
                <h3 class="text-2xl font-extrabold text-white mb-2">No Bookings Found</h3>
                <p class="text-slate-400 mb-6 max-w-md mx-auto">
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
                    <a href="dashboard.php" class="text-slate-400 hover:text-white font-semibold px-6 py-3 rounded-xl border border-white/10 hover:bg-white/5 flex items-center gap-2 transition">
                        <i class="bi bi-speedometer2"></i> Back to Dashboard
                    </a>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Quick Actions -->
            <div class="flex flex-wrap gap-4 mt-8 justify-center animate-fade-in" style="animation-delay: 0.2s;">
                <a href="dashboard.php" class="glass-card text-slate-400 hover:text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-white/5 transition">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="manage_houses.php" class="glass-card text-slate-400 hover:text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-white/5 transition">
                    <i class="bi bi-building"></i> Manage Properties
                </a>
                <a href="users.php" class="glass-card text-slate-400 hover:text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-white/5 transition">
                    <i class="bi bi-people"></i> Manage Users
                </a>
                <a href="reports.php" class="glass-card text-slate-400 hover:text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-white/5 transition">
                    <i class="bi bi-graph-up"></i> View Reports
                </a>
            </div>
        </div>
    </main>

    <script>
        // Add stagger animation to booking cards
        document.querySelectorAll('.booking-card').forEach((card, index) => {
            card.style.animationDelay = (index * 0.1) + 's';
        });
        
        // Auto-hide alerts after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert-success, .alert-error');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
        
        // Search functionality
        const searchInput = document.querySelector('input[name="search"]');
        const statusFilter = document.querySelector('select[name="status"]');
        
        if(searchInput) {
            searchInput.addEventListener('input', function() {
                // Live search could be implemented here
            });
        }
    </script>
</body>
</html>
