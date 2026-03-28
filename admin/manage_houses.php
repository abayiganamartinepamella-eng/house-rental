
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

// Handle delete action
if(isset($_GET['delete']) && is_numeric($_GET['delete'])){
    $delete_id = (int)$_GET['delete'];
    
    $img_result = mysqli_query($conn, "SELECT image FROM houses WHERE id = $delete_id");
    $img_row = mysqli_fetch_assoc($img_result);
    
    if(mysqli_query($conn, "DELETE FROM houses WHERE id = $delete_id")){
        if($img_row && file_exists("../uploads/houses/" . $img_row['image'])){
            unlink("../uploads/houses/" . $img_row['image']);
        }
        
        mysqli_query($conn, "INSERT INTO activities (activity) VALUES ('Admin ($admin_name) deleted property ID: $delete_id')");
        $success = "Property deleted successfully!";
    } else {
        $error = "Failed to delete property: " . mysqli_error($conn);
    }
}

// Handle status toggle
if(isset($_GET['toggle_status']) && is_numeric($_GET['toggle_status'])){
    $toggle_id = (int)$_GET['toggle_status'];
    
    $current = mysqli_fetch_assoc(mysqli_query($conn, "SELECT status FROM houses WHERE id = $toggle_id"));
    $new_status = $current['status'] === 'available' ? 'rented' : 'available';
    
    if(mysqli_query($conn, "UPDATE houses SET status = '$new_status' WHERE id = $toggle_id")){
        mysqli_query($conn, "INSERT INTO activities (activity) VALUES ('Admin ($admin_name) changed property $toggle_id status to $new_status')");
        $success = "Property status updated to " . ucfirst($new_status) . "!";
    }
}

// Get filter parameters
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$status_filter = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';
$sort = isset($_GET['sort']) ? mysqli_real_escape_string($conn, $_GET['sort']) : 'newest';

// Build query
$query = "SELECT * FROM houses WHERE 1=1";

if(!empty($search)){
    $query .= " AND (title LIKE '%$search%' OR location LIKE '%$search%')";
}

if(!empty($status_filter)){
    $query .= " AND status = '$status_filter'";
}

switch($sort){
    case 'price_low':
        $query .= " ORDER BY price ASC";
        break;
    case 'price_high':
        $query .= " ORDER BY price DESC";
        break;
    case 'oldest':
        $query .= " ORDER BY id ASC";
        break;
    default:
        $query .= " ORDER BY id DESC";
}

$houses = mysqli_query($conn, $query);
$total_properties = mysqli_num_rows($houses);

// Get statistics
$total_houses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM houses"))['count'] ?? 0;
$available_houses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM houses WHERE status = 'available'"))['count'] ?? 0;
$rented_houses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM houses WHERE status = 'rented'"))['count'] ?? 0;
$total_revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) as total FROM bookings WHERE status = 'paid'"))['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Properties | Admin Dashboard</title>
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
        
        .property-card {
            transition: all 0.3s ease;
        }
        
        .property-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(239, 68, 68, 0.3);
        }
        
        .property-image {
            transition: transform 0.5s ease;
        }
        
        .property-card:hover .property-image {
            transform: scale(1.05);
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
            background: linear-gradient(90deg, #ef4444, #f87171);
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
        
        .status-available {
            background: rgba(34, 197, 94, 0.2);
            color: #4ade80;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }
        
        .status-rented {
            background: rgba(239, 68, 68, 0.2);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.3);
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
        
        .modal-overlay {
            background: rgba(0, 0, 0, 0.75);
            backdrop-filter: blur(4px);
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
        
        .toggle-switch {
            position: relative;
            width: 50px;
            height: 26px;
        }
        
        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(255, 255, 255, 0.1);
            transition: 0.3s;
            border-radius: 26px;
        }
        
        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 20px;
            width: 20px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: 0.3s;
            border-radius: 50%;
        }
        
        input:checked + .toggle-slider {
            background-color: #22c55e;
        }
        
        input:checked + .toggle-slider:before {
            transform: translateX(24px);
        }
        
        .progress-bar {
            background: linear-gradient(90deg, #ef4444 0%, #f87171 100%);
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
            <a href="manage_houses.php" class="sidebar-item active flex items-center gap-3 px-4 py-3 rounded-xl text-white">
                <i class="bi bi-building text-red-400"></i>
                <span class="font-semibold">Properties</span>
            </a>
            <a href="approve_bookings.php" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white">
                <i class="bi bi-calendar-check"></i>
                <span class="font-semibold">Bookings</span>
                <?php 
                $pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings WHERE approval_status = 'pending'"))['count'] ?? 0;
                if($pending > 0):
                ?>
                <span class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full"><?= $pending ?></span>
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
                        <h2 class="text-xl font-bold text-white">Property Management</h2>
                        <p class="text-sm text-slate-400">Manage all rental properties</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4">
                    <div class="hidden md:flex system-status">
                        <div class="w-2 h-2 bg-green-500 rounded-full pulse-dot"></div>
                        <span class="text-sm text-green-400 font-medium">System Online</span>
                    </div>
                    
                    <button class="relative w-10 h-10 bg-white/5 rounded-xl flex items-center justify-center text-slate-400 hover:text-white hover:bg-white/10 transition">
                        <i class="bi bi-bell text-lg"></i>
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
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8 animate-fade-in">
                <div class="stat-card rounded-2xl p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-blue-500/20 rounded-xl flex items-center justify-center">
                            <i class="bi bi-building text-blue-400 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-3xl font-extrabold text-white mb-1"><?= $total_houses ?></p>
                    <p class="text-sm text-slate-400">Total Properties</p>
                </div>
                <div class="stat-card rounded-2xl p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-green-500/20 rounded-xl flex items-center justify-center">
                            <i class="bi bi-house-check text-green-400 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-3xl font-extrabold text-white mb-1"><?= $available_houses ?></p>
                    <p class="text-sm text-slate-400">Available</p>
                </div>
                <div class="stat-card rounded-2xl p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-red-500/20 rounded-xl flex items-center justify-center">
                            <i class="bi bi-house-lock text-red-400 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-3xl font-extrabold text-white mb-1"><?= $rented_houses ?></p>
                    <p class="text-sm text-slate-400">Rented</p>
                </div>
                <div class="stat-card rounded-2xl p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-purple-500/20 rounded-xl flex items-center justify-center">
                            <i class="bi bi-graph-up text-purple-400 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-2xl font-extrabold text-white mb-1"><?= $total_houses > 0 ? round(($rented_houses / $total_houses) * 100) : 0 ?>%</p>
                    <p class="text-sm text-slate-400">Occupancy Rate</p>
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
                            placeholder="Search by property name or location..."
                            value="<?= htmlspecialchars($search) ?>"
                        >
                    </div>
                    <select name="status" class="search-input px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white">
                        <option value="">All Status</option>
                        <option value="available" <?= $status_filter === 'available' ? 'selected' : '' ?>>Available</option>
                        <option value="rented" <?= $status_filter === 'rented' ? 'selected' : '' ?>>Rented</option>
                    </select>
                    <select name="sort" class="search-input px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white">
                        <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest First</option>
                        <option value="oldest" <?= $sort === 'oldest' ? 'selected' : '' ?>>Oldest First</option>
                        <option value="price_low" <?= $sort === 'price_low' ? 'selected' : '' ?>>Price: Low to High</option>
                        <option value="price_high" <?= $sort === 'price_high' ? 'selected' : '' ?>>Price: High to Low</option>
                    </select>
                    <button type="submit" class="btn-primary-gradient text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2">
                        <i class="bi bi-funnel"></i>
                        <span class="hidden sm:inline">Filter</span>
                    </button>
                    <a href="manage_houses.php" class="text-slate-400 hover:text-white font-semibold px-6 py-3 rounded-xl border border-white/10 hover:bg-white/5 flex items-center gap-2 transition">
                        <i class="bi bi-x-circle"></i>
                        <span class="hidden sm:inline">Clear</span>
                    </a>
                </form>
                
                <div class="flex items-center justify-between mt-4 pt-4 border-t border-white/10">
                    <p class="text-slate-400 text-sm">
                        Showing <span class="font-semibold text-white"><?= $total_properties ?></span> property/properties
                    </p>
                    <a href="add_house.php" class="btn-success-gradient text-white font-semibold px-5 py-2.5 rounded-xl flex items-center gap-2 text-sm">
                        <i class="bi bi-plus-circle"></i>
                        <span>Add Property</span>
                    </a>
                </div>
            </div>

            <!-- Properties Grid -->
            <?php if($total_properties > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php while($house = mysqli_fetch_assoc($houses)): ?>
                <div class="glass-card rounded-2xl overflow-hidden property-card animate-fade-in">
                    <!-- Image -->
                    <div class="relative h-48 overflow-hidden">
                        <img src="../uploads/houses/<?= htmlspecialchars($house['image']) ?>" 
                             class="property-image w-full h-full object-cover"
                             alt="<?= htmlspecialchars($house['title']) ?>"
                             onerror="this.src='https://via.placeholder.com/400x300?text=Property+Image'">
                        
                        <!-- Status Badge -->
                        <div class="absolute top-3 left-3">
                            <?php if($house['status'] === 'available'): ?>
                                <span class="status-badge status-available">
                                    <i class="bi bi-check-circle-fill"></i>
                                    Available
                                </span>
                            <?php else: ?>
                                <span class="status-badge status-rented">
                                    <i class="bi bi-lock-fill"></i>
                                    Rented
                                </span>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Price Tag -->
                        <div class="absolute bottom-3 right-3">
                            <span class="bg-white/95 backdrop-blur text-slate-800 font-extrabold px-3 py-1.5 rounded-lg text-sm shadow-lg">
                                <?= number_format($house['price']) ?> RWF
                            </span>
                        </div>
                    </div>
                    
                    <!-- Content -->
                    <div class="p-5">
                        <h3 class="font-bold text-lg text-white mb-2 truncate"><?= htmlspecialchars($house['title']) ?></h3>
                        <p class="text-slate-400 text-sm mb-4 flex items-center gap-2">
                            <i class="bi bi-geo-alt-fill text-red-400"></i>
                            <span><?= htmlspecialchars($house['location']) ?></span>
                        </p>
                        
                        <p class="text-xs text-slate-500 mb-4">
                            <i class="bi bi-hash"></i>
                            Property ID: #<?= str_pad($house['id'], 6, '0', STR_PAD_LEFT) ?>
                        </p>
                        
                        <!-- Status Toggle -->
                        <div class="flex items-center justify-between mb-4 pb-4 border-b border-white/10">
                            <span class="text-sm font-semibold text-slate-300">Status</span>
                            <label class="toggle-switch">
                                <input type="checkbox" <?= $house['status'] === 'available' ? 'checked' : '' ?> onchange="window.location.href='?toggle_status=<?= $house['id'] ?>'">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="flex gap-2">
                            <a href="edit_house.php?id=<?= $house['id'] ?>" class="btn-primary-gradient flex-1 text-white font-semibold py-2.5 rounded-xl text-sm flex items-center justify-center gap-2">
                                <i class="bi bi-pencil"></i>
                                Edit
                            </a>
                            <button onclick="confirmDelete(<?= $house['id'] ?>, '<?= htmlspecialchars($house['title']) ?>')" class="btn-danger-gradient text-white font-semibold px-4 py-2.5 rounded-xl text-sm flex items-center justify-center gap-2">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <!-- Empty State -->
            <div class="glass-card rounded-3xl overflow-hidden text-center py-16 animate-fade-in">
                <div class="w-24 h-24 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="bi bi-building text-5xl text-slate-400"></i>
                </div>
                <h3 class="text-2xl font-extrabold text-white mb-2">No Properties Found</h3>
                <p class="text-slate-400 mb-6 max-w-md mx-auto">
                    <?php if(!empty($search) || !empty($status_filter)): ?>
                        No properties match your search criteria. Try adjusting your filters.
                    <?php else: ?>
                        You haven't added any properties yet. Start by adding your first rental property.
                    <?php endif; ?>
                </p>
                <div class="flex flex-wrap gap-4 justify-center">
                    <a href="add_house.php" class="btn-success-gradient text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2">
                        <i class="bi bi-plus-circle"></i> Add Property
                    </a>
                    <?php if(!empty($search) || !empty($status_filter)): ?>
                    <a href="manage_houses.php" class="text-slate-400 hover:text-white font-semibold px-6 py-3 rounded-xl border border-white/10 hover:bg-white/5 flex items-center gap-2 transition">
                        <i class="bi bi-x-circle"></i> Clear Filters
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Property Status Overview -->
            <div class="glass-card rounded-2xl overflow-hidden mt-8 animate-fade-in" style="animation-delay: 0.2s;">
                <div class="p-6 border-b border-white/10">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-green-500/20 rounded-xl flex items-center justify-center">
                                <i class="bi bi-pie-chart text-green-400"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-white">Property Status Overview</h3>
                                <p class="text-xs text-slate-400">Distribution of property availability</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Available -->
                        <div class="bg-green-500/10 rounded-2xl p-5 border border-green-500/20">
                            <div class="flex items-center justify-between mb-3">
                                <div class="w-10 h-10 bg-green-500/20 rounded-xl flex items-center justify-center">
                                    <i class="bi bi-house-check text-green-400 text-xl"></i>
                                </div>
                                <span class="text-2xl font-extrabold text-green-400"><?= $available_houses ?></span>
                            </div>
                            <p class="text-sm text-slate-400 mb-3">Available Properties</p>
                            <div class="w-full bg-white/10 rounded-full h-2">
                                <div class="progress-bar h-2 rounded-full" style="width: <?= $total_houses > 0 ? ($available_houses / $total_houses) * 100 : 0 ?>%"></div>
                            </div>
                            <p class="text-xs text-slate-500 mt-2"><?= $total_houses > 0 ? round(($available_houses / $total_houses) * 100) : 0 ?>% of total</p>
                        </div>
                        
                        <!-- Rented -->
                        <div class="bg-red-500/10 rounded-2xl p-5 border border-red-500/20">
                            <div class="flex items-center justify-between mb-3">
                                <div class="w-10 h-10 bg-red-500/20 rounded-xl flex items-center justify-center">
                                    <i class="bi bi-house-lock text-red-400 text-xl"></i>
                                </div>
                                <span class="text-2xl font-extrabold text-red-400"><?= $rented_houses ?></span>
                            </div>
                            <p class="text-sm text-slate-400 mb-3">Rented Properties</p>
                            <div class="w-full bg-white/10 rounded-full h-2">
                                <div class="progress-bar h-2 rounded-full" style="width: <?= $total_houses > 0 ? ($rented_houses / $total_houses) * 100 : 0 ?>%"></div>
                            </div>
                            <p class="text-xs text-slate-500 mt-2"><?= $total_houses > 0 ? round(($rented_houses / $total_houses) * 100) : 0 ?>% of total</p>
                        </div>
                        
                        <!-- Occupancy Rate -->
                        <div class="bg-blue-500/10 rounded-2xl p-5 border border-blue-500/20">
                            <div class="flex items-center justify-between mb-3">
                                <div class="w-10 h-10 bg-blue-500/20 rounded-xl flex items-center justify-center">
                                    <i class="bi bi-graph-up text-blue-400 text-xl"></i>
                                </div>
                                <span class="text-2xl font-extrabold text-blue-400"><?= $total_houses > 0 ? round(($rented_houses / $total_houses) * 100) : 0 ?>%</span>
                            </div>
                            <p class="text-sm text-slate-400 mb-3">Occupancy Rate</p>
                            <div class="flex items-center gap-2 mt-2">
                                <span class="text-xs text-slate-500">
                                    <?php 
                                    $rate = $total_houses > 0 ? round(($rented_houses / $total_houses) * 100) : 0;
                                    if($rate >= 75) echo '🔥 High demand';
                                    elseif($rate >= 50) echo '📈 Moderate';
                                    else echo '📉 Low occupancy';
                                    ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="flex flex-wrap gap-4 mt-8 justify-center animate-fade-in" style="animation-delay: 0.3s;">
                <a href="dashboard.php" class="glass-card text-slate-400 hover:text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-white/5 transition">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="add_house.php" class="glass-card text-slate-400 hover:text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-white/5 transition">
                    <i class="bi bi-house-add"></i> Add Property
                </a>
                <a href="approve_bookings.php" class="glass-card text-slate-400 hover:text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-white/5 transition">
                    <i class="bi bi-check2-circle"></i> Approve Bookings
                </a>
                <a href="reports.php" class="glass-card text-slate-400 hover:text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-white/5 transition">
                    <i class="bi bi-graph-up"></i> View Reports
                </a>
            </div>
        </div>
    </main>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal-overlay fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div class="glass-card rounded-3xl overflow-hidden max-w-md w-full animate-fade-in">
            <div class="bg-gradient-to-r from-red-600 to-red-800 px-8 py-6 text-center">
                <div class="w-16 h-16 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="bi bi-exclamation-triangle text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-extrabold text-white">Delete Property</h3>
                <p class="text-red-100 text-sm mt-2">This action cannot be undone</p>
            </div>
            
            <div class="p-6">
                <p class="text-slate-300 mb-6">
                    Are you sure you want to delete <strong id="deletePropertyName" class="text-white"></strong>? This will permanently remove the property and all associated data.
                </p>
                
                <div class="flex gap-3">
                    <a id="confirmDeleteBtn" href="#" class="btn-danger-gradient flex-1 text-white font-semibold py-3 rounded-xl flex items-center justify-center gap-2">
                        <i class="bi bi-trash"></i>
                        Delete
                    </a>
                    <button onclick="closeDeleteModal()" class="text-slate-300 font-semibold py-3 rounded-xl border border-white/10 hover:bg-white/5 flex-1 flex items-center justify-center gap-2 transition">
                        <i class="bi bi-x-circle"></i>
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Delete confirmation
        function confirmDelete(id, name) {
            document.getElementById('deletePropertyName').textContent = name;
            document.getElementById('confirmDeleteBtn').href = '?delete=' + id;
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('deleteModal').classList.add('flex');
        }
        
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            document.getElementById('deleteModal').classList.remove('flex');
        }
        
        // Close modal on overlay click
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if(e.target === this) {
                closeDeleteModal();
            }
        });
        
        // Close modal on Escape key
        document.addEventListener('keydown', function(e) {
            if(e.key === 'Escape') {
                closeDeleteModal();
            }
        });
        
        // Add stagger animation to property cards
        document.querySelectorAll('.property-card').forEach((card, index) => {
            card.style.animationDelay = (index * 0.1) + 's';
        });
        
        // Animate progress bars on load
        setTimeout(() => {
            document.querySelectorAll('.progress-bar').forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0';
                setTimeout(() => {
                    bar.style.width = width;
                }, 100);
            });
        }, 500);
        
        // Auto-hide alerts after 5 seconds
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
