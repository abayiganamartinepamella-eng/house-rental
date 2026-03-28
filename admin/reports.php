<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

$admin_name = $_SESSION['name'] ?? 'Administrator';

// Get date range filter
$start_date = isset($_GET['start_date']) ? mysqli_real_escape_string($conn, $_GET['start_date']) : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? mysqli_real_escape_string($conn, $_GET['end_date']) : date('Y-m-d');

// Get statistics for date range
$total_revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) as total FROM bookings WHERE status = 'paid' AND created_at >= '$start_date' AND created_at <= '$end_date'"))['total'] ?? 0;
$total_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings WHERE created_at >= '$start_date' AND created_at <= '$end_date'"))['count'] ?? 0;
$approved_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings WHERE approval_status = 'approved' AND created_at >= '$start_date' AND created_at <= '$end_date'"))['count'] ?? 0;
$pending_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings WHERE approval_status = 'pending' AND created_at >= '$start_date' AND created_at <= '$end_date'"))['count'] ?? 0;
$rejected_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings WHERE approval_status = 'rejected' AND created_at >= '$start_date' AND created_at <= '$end_date'"))['count'] ?? 0;

// Get overall statistics
$all_time_revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) as total FROM bookings WHERE status = 'paid'"))['total'] ?? 0;
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users"))['count'] ?? 0;
$total_properties = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM houses"))['count'] ?? 0;
$available_properties = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM houses WHERE status = 'available'"))['count'] ?? 0;
$rented_properties = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM houses WHERE status = 'rented'"))['count'] ?? 0;

// Get monthly revenue data (last 12 months)
$monthly_revenue = mysqli_query($conn, "
    SELECT DATE_FORMAT(created_at, '%Y-%m') as month, SUM(amount) as revenue 
    FROM bookings 
    WHERE status = 'paid' 
    GROUP BY DATE_FORMAT(created_at, '%Y-%m') 
    ORDER BY month DESC 
    LIMIT 12
");
$monthly_data = [];
while($row = mysqli_fetch_assoc($monthly_revenue)){
    $monthly_data[] = $row;
}

// Get bookings by status
$bookings_by_status = mysqli_query($conn, "
    SELECT approval_status, COUNT(*) as count 
    FROM bookings 
    GROUP BY approval_status
");
$status_data = [];
while($row = mysqli_fetch_assoc($bookings_by_status)){
    $status_data[$row['approval_status']] = $row['count'];
}

// Get top properties by bookings
$top_properties = mysqli_query($conn, "
    SELECT h.title, h.location, COUNT(b.id) as booking_count, SUM(b.amount) as total_revenue
    FROM houses h
    LEFT JOIN bookings b ON h.id = b.house_id
    WHERE b.status = 'paid'
    GROUP BY h.id
    ORDER BY booking_count DESC
    LIMIT 5
");

// Get recent activities
$recent_activities = mysqli_query($conn, "SELECT * FROM activities ORDER BY id DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports & Analytics | Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        
        .chart-container {
            position: relative;
            height: 300px;
        }
        
        .progress-bar {
            background: linear-gradient(90deg, #ef4444 0%, #f87171 100%);
            transition: width 1s ease-out;
        }
        
        .table-row {
            transition: all 0.2s ease;
        }
        
        .table-row:hover {
            background: rgba(239, 68, 68, 0.1);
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
        
        .gradient-text {
            background: linear-gradient(135deg, #ef4444 0%, #f87171 50%, #fca5a5 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .metric-card {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(239, 68, 68, 0.05) 100%);
            border: 1px solid rgba(239, 68, 68, 0.2);
        }
        
        .timeline-item {
            position: relative;
            padding-left: 2rem;
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 2px;
            background: linear-gradient(180deg, #ef4444 0%, rgba(239, 68, 68, 0.2) 100%);
        }
        
        .timeline-item::after {
            content: '';
            position: absolute;
            left: -4px;
            top: 0;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #ef4444;
            box-shadow: 0 0 10px rgba(239, 68, 68, 0.6);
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
            <a href="reports.php" class="sidebar-item active flex items-center gap-3 px-4 py-3 rounded-xl text-white">
                <i class="bi bi-graph-up text-red-400"></i>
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
                        <h2 class="text-xl font-bold text-white">Reports & Analytics</h2>
                        <p class="text-sm text-slate-400">Comprehensive business insights</p>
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
            <!-- Date Range Filter -->
            <div class="glass-card rounded-2xl p-6 mb-8 animate-fade-in">
                <form method="GET" class="flex flex-col md:flex-row gap-4 items-center justify-between">
                    <div class="flex flex-col md:flex-row gap-4 flex-1 w-full">
                        <div>
                            <label class="block text-xs text-slate-400 mb-2">Start Date</label>
                            <input 
                                type="date" 
                                name="start_date"
                                value="<?= htmlspecialchars($start_date) ?>"
                                class="search-input px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white"
                            >
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-2">End Date</label>
                            <input 
                                type="date" 
                                name="end_date"
                                value="<?= htmlspecialchars($end_date) ?>"
                                class="search-input px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white"
                            >
                        </div>
                    </div>
                    <div class="flex gap-3 mt-4 md:mt-0">
                        <button type="submit" class="btn-primary-gradient text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2">
                            <i class="bi bi-funnel"></i>
                            <span>Apply Filter</span>
                        </button>
                        <button type="button" onclick="exportReport()" class="btn-success-gradient text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2">
                            <i class="bi bi-download"></i>
                            <span>Export</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Key Metrics -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8 animate-fade-in" style="animation-delay: 0.1s;">
                <div class="stat-card rounded-2xl p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-purple-500/20 rounded-xl flex items-center justify-center">
                            <i class="bi bi-currency-dollar text-purple-400 text-xl"></i>
                        </div>
                        <span class="text-xs text-slate-400">Selected period</span>
                    </div>
                    <p class="text-2xl font-extrabold text-white mb-1"><?= number_format($total_revenue) ?></p>
                    <p class="text-sm text-slate-400">Revenue (RWF)</p>
                </div>
                
                <div class="stat-card rounded-2xl p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-blue-500/20 rounded-xl flex items-center justify-center">
                            <i class="bi bi-calendar-check text-blue-400 text-xl"></i>
                        </div>
                        <span class="text-xs text-slate-400">Selected period</span>
                    </div>
                    <p class="text-3xl font-extrabold text-white mb-1"><?= $total_bookings ?></p>
                    <p class="text-sm text-slate-400">Total Bookings</p>
                </div>
                
                <div class="stat-card rounded-2xl p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-green-500/20 rounded-xl flex items-center justify-center">
                            <i class="bi bi-check-circle text-green-400 text-xl"></i>
                        </div>
                        <span class="text-xs text-slate-400">Approval rate</span>
                    </div>
                    <p class="text-3xl font-extrabold text-white mb-1"><?= $total_bookings > 0 ? round(($approved_bookings / $total_bookings) * 100) : 0 ?>%</p>
                    <p class="text-sm text-slate-400">Approval Rate</p>
                </div>
                
                <div class="stat-card rounded-2xl p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-amber-500/20 rounded-xl flex items-center justify-center">
                            <i class="bi bi-clock text-amber-400 text-xl"></i>
                        </div>
                        <span class="text-xs text-slate-400">Needs attention</span>
                    </div>
                    <p class="text-3xl font-extrabold text-white mb-1"><?= $pending_bookings ?></p>
                    <p class="text-sm text-slate-400">Pending Bookings</p>
                </div>
            </div>

            <!-- Charts Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Revenue Chart -->
                <div class="glass-card rounded-2xl overflow-hidden animate-fade-in" style="animation-delay: 0.2s;">
                    <div class="p-6 border-b border-white/10">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-purple-500/20 rounded-xl flex items-center justify-center">
                                    <i class="bi bi-graph-up text-purple-400"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-white">Revenue Trend</h3>
                                    <p class="text-xs text-slate-400">Monthly revenue over time</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="chart-container">
                            <canvas id="revenueChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Bookings Status Chart -->
                <div class="glass-card rounded-2xl overflow-hidden animate-fade-in" style="animation-delay: 0.3s;">
                    <div class="p-6 border-b border-white/10">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-blue-500/20 rounded-xl flex items-center justify-center">
                                    <i class="bi bi-pie-chart text-blue-400"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-white">Booking Status</h3>
                                    <p class="text-xs text-slate-400">Distribution by status</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="chart-container">
                            <canvas id="statusChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top Properties & Activity -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Top Properties -->
                <div class="glass-card rounded-2xl overflow-hidden animate-fade-in" style="animation-delay: 0.4s;">
                    <div class="p-6 border-b border-white/10">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-green-500/20 rounded-xl flex items-center justify-center">
                                    <i class="bi bi-building text-green-400"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-white">Top Properties</h3>
                                    <p class="text-xs text-slate-400">Most booked properties</p>
                                </div>
                            </div>
                            <a href="manage_houses.php" class="text-sm text-red-400 hover:text-red-300 transition flex items-center gap-1">
                                View All
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    <div class="p-6">
                        <?php if(mysqli_num_rows($top_properties) > 0): ?>
                        <div class="space-y-4">
                            <?php $rank = 1; while($prop = mysqli_fetch_assoc($top_properties)): ?>
                            <div class="flex items-center justify-between p-3 rounded-xl bg-white/5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-gradient-to-br from-red-500 to-red-700 rounded-lg flex items-center justify-center font-bold text-white text-sm">
                                        #<?= $rank++ ?>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-white text-sm"><?= htmlspecialchars($prop['title']) ?></p>
                                        <p class="text-xs text-slate-400"><?= htmlspecialchars($prop['location']) ?></p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-green-400 text-sm"><?= $prop['booking_count'] ?> bookings</p>
                                    <p class="text-xs text-slate-400"><?= number_format($prop['total_revenue']) ?> RWF</p>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        </div>
                        <?php else: ?>
                        <div class="text-center py-8">
                            <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="bi bi-building text-3xl text-slate-400"></i>
                            </div>
                            <p class="text-slate-400">No property data available</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="glass-card rounded-2xl overflow-hidden animate-fade-in" style="animation-delay: 0.5s;">
                    <div class="p-6 border-b border-white/10">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-amber-500/20 rounded-xl flex items-center justify-center">
                                    <i class="bi bi-clock-history text-amber-400"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-white">Recent Activity</h3>
                                    <p class="text-xs text-slate-400">Latest system activities</p>
                                </div>
                            </div>
                            <a href="activities.php" class="text-sm text-red-400 hover:text-red-300 transition flex items-center gap-1">
                                View All
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    <div class="p-6 scrollbar-custom" style="max-height: 400px; overflow-y: auto;">
                        <?php if(mysqli_num_rows($recent_activities) > 0): ?>
                        <div class="space-y-4">
                            <?php while($activity = mysqli_fetch_assoc($recent_activities)): ?>
                            <div class="timeline-item">
                                <p class="text-sm text-slate-300 mb-1"><?= htmlspecialchars($activity['activity']) ?></p>
                                <p class="text-xs text-slate-500"><?= date('M d, Y H:i', strtotime($activity['created_at'] ?? 'now')) ?></p>
                            </div>
                            <?php endwhile; ?>
                        </div>
                        <?php else: ?>
                        <div class="text-center py-8">
                            <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="bi bi-activity text-3xl text-slate-400"></i>
                            </div>
                            <p class="text-slate-400">No recent activities</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Overall Statistics -->
            <div class="glass-card rounded-2xl overflow-hidden mb-8 animate-fade-in" style="animation-delay: 0.6s;">
                <div class="p-6 border-b border-white/10">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-blue-500/20 rounded-xl flex items-center justify-center">
                                <i class="bi bi-bar-chart text-blue-400"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-white">Overall Statistics</h3>
                                <p class="text-xs text-slate-400">All-time system metrics</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                        <div class="metric-card rounded-2xl p-5">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-10 h-10 bg-blue-500/20 rounded-xl flex items-center justify-center">
                                    <i class="bi bi-currency-dollar text-blue-400 text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400">All-Time Revenue</p>
                                    <p class="text-xl font-extrabold text-white"><?= number_format($all_time_revenue) ?> RWF</p>
                                </div>
                            </div>
                            <div class="w-full bg-white/10 rounded-full h-2">
                                <div class="progress-bar h-2 rounded-full" style="width: 100%"></div>
                            </div>
                        </div>
                        
                        <div class="metric-card rounded-2xl p-5">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-10 h-10 bg-green-500/20 rounded-xl flex items-center justify-center">
                                    <i class="bi bi-people text-green-400 text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400">Total Users</p>
                                    <p class="text-xl font-extrabold text-white"><?= $total_users ?></p>
                                </div>
                            </div>
                            <div class="w-full bg-white/10 rounded-full h-2">
                                <div class="progress-bar h-2 rounded-full" style="width: <?= min(100, ($total_users / 100) * 100) ?>%"></div>
                            </div>
                        </div>
                        
                        <div class="metric-card rounded-2xl p-5">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-10 h-10 bg-amber-500/20 rounded-xl flex items-center justify-center">
                                    <i class="bi bi-building text-amber-400 text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400">Total Properties</p>
                                    <p class="text-xl font-extrabold text-white"><?= $total_properties ?></p>
                                </div>
                            </div>
                            <div class="w-full bg-white/10 rounded-full h-2">
                                <div class="progress-bar h-2 rounded-full" style="width: <?= min(100, ($total_properties / 50) * 100) ?>%"></div>
                            </div>
                        </div>
                        
                        <div class="metric-card rounded-2xl p-5">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-10 h-10 bg-red-500/20 rounded-xl flex items-center justify-center">
                                    <i class="bi bi-house-lock text-red-400 text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400">Occupancy Rate</p>
                                    <p class="text-xl font-extrabold text-white"><?= $total_properties > 0 ? round(($rented_properties / $total_properties) * 100) : 0 ?>%</p>
                                </div>
                            </div>
                            <div class="w-full bg-white/10 rounded-full h-2">
                                <div class="progress-bar h-2 rounded-full" style="width: <?= $total_properties > 0 ? ($rented_properties / $total_properties) * 100 : 0 ?>%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="flex flex-wrap gap-4 justify-center animate-fade-in" style="animation-delay: 0.7s;">
                <a href="dashboard.php" class="glass-card text-slate-400 hover:text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-white/5 transition">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="manage_houses.php" class="glass-card text-slate-400 hover:text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-white/5 transition">
                    <i class="bi bi-building"></i> Manage Properties
                </a>
                <a href="approve_bookings.php" class="glass-card text-slate-400 hover:text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-white/5 transition">
                    <i class="bi bi-calendar-check"></i> Approve Bookings
                </a>
                <a href="users.php" class="glass-card text-slate-400 hover:text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-white/5 transition">
                    <i class="bi bi-people"></i> Manage Users
                </a>
            </div>
        </div>
    </main>

    <script>
        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        const revenueData = <?= json_encode(array_reverse($monthly_data)) ?>;
        
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: revenueData.map(d => d.month),
                datasets: [{
                    label: 'Revenue (RWF)',
                    data: revenueData.map(d => parseFloat(d.revenue)),
                    borderColor: '#ef4444',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#ef4444',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        borderColor: 'rgba(239, 68, 68, 0.5)',
                        borderWidth: 1,
                        padding: 12,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y.toLocaleString() + ' RWF';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: 'rgba(255, 255, 255, 0.05)'
                        },
                        ticks: {
                            color: '#94a3b8'
                        }
                    },
                    y: {
                        grid: {
                            color: 'rgba(255, 255, 255, 0.05)'
                        },
                        ticks: {
                            color: '#94a3b8',
                            callback: function(value) {
                                return value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
        
        // Status Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        const statusData = <?= json_encode($status_data) ?>;
        
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: Object.keys(statusData).map(s => s.charAt(0).toUpperCase() + s.slice(1)),
                datasets: [{
                    data: Object.values(statusData),
                    backgroundColor: [
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(34, 197, 94, 0.8)',
                        'rgba(239, 68, 68, 0.8)'
                    ],
                    borderColor: [
                        'rgba(245, 158, 11, 1)',
                        'rgba(34, 197, 94, 1)',
                        'rgba(239, 68, 68, 1)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#fff',
                            padding: 20,
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        borderColor: 'rgba(255, 255, 255, 0.2)',
                        borderWidth: 1,
                        padding: 12
                    }
                }
            }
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
        
        // Export function
        function exportReport() {
            const startDate = document.querySelector('input[name="start_date"]').value;
            const endDate = document.querySelector('input[name="end_date"]').value;
            
            // Create download link for CSV
            const csvContent = "Date Range,Revenue,Total Bookings,Approved,Pending,Rejected\n" +
                `${startDate} to ${endDate},${<?= $total_revenue ?>},${<?= $total_bookings ?>},${<?= $approved_bookings ?>},${<?= $pending_bookings ?>},${<?= $rejected_bookings ?>}`;
            
            const blob = new Blob([csvContent], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `report_${startDate}_to_${endDate}.csv`;
            a.click();
            window.URL.revokeObjectURL(url);
        }
        
        // Add stagger animation to elements
        document.querySelectorAll('.animate-fade-in').forEach((el, index) => {
            el.style.animationDelay = (index * 0.1) + 's';
        });
    </script>
</body>
</html>