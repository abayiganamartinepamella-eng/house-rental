
<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

$admin_name = $_SESSION['name'] ?? 'Administrator';

// Get filter parameters
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$date_filter = isset($_GET['date']) ? mysqli_real_escape_string($conn, $_GET['date']) : '';

// Build query
$query = "SELECT * FROM activities WHERE 1=1";

if(!empty($search)){
    $query .= " AND activity LIKE '%$search%'";
}

if(!empty($date_filter)){
    $query .= " AND DATE(created_at) = '$date_filter'";
}

$query .= " ORDER BY id DESC";

// Pagination
$limit = 20;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$query_with_limit = $query . " LIMIT $limit OFFSET $offset";

$activities = mysqli_query($conn, $query_with_limit);
$total_activities_result = mysqli_query($conn, $query);
$total_activities = mysqli_num_rows($total_activities_result);
$total_pages = ceil($total_activities / $limit);

// Get activity statistics
$total_activities_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM activities"))['count'] ?? 0;
$today_activities = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM activities WHERE DATE(created_at) = CURDATE()"))['count'] ?? 0;
$week_activities = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM activities WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)"))['count'] ?? 0;
$month_activities = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM activities WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)"))['count'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Log | Admin Dashboard</title>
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
        
        .btn-primary-gradient {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            transition: all 0.3s ease;
        }
        
        .btn-primary-gradient:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(239, 68, 68, 0.4);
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
        
        .timeline-item {
            position: relative;
            padding-left: 2.5rem;
            padding-bottom: 2rem;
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
        
        .timeline-item:last-child::before {
            bottom: auto;
            height: 20px;
        }
        
        .activity-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 1.25rem;
            transition: all 0.3s ease;
        }
        
        .activity-card:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(239, 68, 68, 0.3);
            transform: translateX(5px);
        }
        
        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .icon-booking {
            background: rgba(59, 130, 246, 0.2);
            color: #60a5fa;
        }
        
        .icon-property {
            background: rgba(34, 197, 94, 0.2);
            color: #4ade80;
        }
        
        .icon-user {
            background: rgba(245, 158, 11, 0.2);
            color: #fbbf24;
        }
        
        .icon-system {
            background: rgba(239, 68, 68, 0.2);
            color: #f87171;
        }
        
        .icon-payment {
            background: rgba(168, 85, 247, 0.2);
            color: #c084fc;
        }
        
        .badge-type {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }
        
        .badge-booking {
            background: rgba(59, 130, 246, 0.2);
            color: #60a5fa;
        }
        
        .badge-property {
            background: rgba(34, 197, 94, 0.2);
            color: #4ade80;
        }
        
        .badge-user {
            background: rgba(245, 158, 11, 0.2);
            color: #fbbf24;
        }
        
        .badge-system {
            background: rgba(239, 68, 68, 0.2);
            color: #f87171;
        }
        
        .badge-payment {
            background: rgba(168, 85, 247, 0.2);
            color: #c084fc;
        }
        
        .pagination-btn {
            transition: all 0.3s ease;
        }
        
        .pagination-btn:hover {
            background: rgba(239, 68, 68, 0.2);
            color: #f87171;
        }
        
        .pagination-btn.active {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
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
            <a href="reports.php" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white">
                <i class="bi bi-graph-up"></i>
                <span class="font-semibold">Reports</span>
            </a>
            <a href="activities.php" class="sidebar-item active flex items-center gap-3 px-4 py-3 rounded-xl text-white">
                <i class="bi bi-clock-history text-red-400"></i>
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
                        <h2 class="text-xl font-bold text-white">Activity Log</h2>
                        <p class="text-sm text-slate-400">Track all system activities and events</p>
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
            <!-- Statistics Cards -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8 animate-fade-in">
                <div class="stat-card rounded-2xl p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-blue-500/20 rounded-xl flex items-center justify-center">
                            <i class="bi bi-clock-history text-blue-400 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-3xl font-extrabold text-white mb-1"><?= number_format($total_activities_count) ?></p>
                    <p class="text-sm text-slate-400">Total Activities</p>
                </div>
                
                <div class="stat-card rounded-2xl p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-green-500/20 rounded-xl flex items-center justify-center">
                            <i class="bi bi-calendar-day text-green-400 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-3xl font-extrabold text-white mb-1"><?= $today_activities ?></p>
                    <p class="text-sm text-slate-400">Today</p>
                </div>
                
                <div class="stat-card rounded-2xl p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-amber-500/20 rounded-xl flex items-center justify-center">
                            <i class="bi bi-calendar-week text-amber-400 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-3xl font-extrabold text-white mb-1"><?= $week_activities ?></p>
                    <p class="text-sm text-slate-400">This Week</p>
                </div>
                
                <div class="stat-card rounded-2xl p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-purple-500/20 rounded-xl flex items-center justify-center">
                            <i class="bi bi-calendar-month text-purple-400 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-3xl font-extrabold text-white mb-1"><?= $month_activities ?></p>
                    <p class="text-sm text-slate-400">This Month</p>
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
                            placeholder="Search activities..."
                            value="<?= htmlspecialchars($search) ?>"
                        >
                    </div>
                    <div>
                        <input 
                            type="date" 
                            name="date"
                            value="<?= htmlspecialchars($date_filter) ?>"
                            class="search-input px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white"
                        >
                    </div>
                    <button type="submit" class="btn-primary-gradient text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2">
                        <i class="bi bi-funnel"></i>
                        <span class="hidden sm:inline">Filter</span>
                    </button>
                    <a href="activities.php" class="text-slate-400 hover:text-white font-semibold px-6 py-3 rounded-xl border border-white/10 hover:bg-white/5 flex items-center gap-2 transition">
                        <i class="bi bi-x-circle"></i>
                        <span class="hidden sm:inline">Clear</span>
                    </a>
                </form>
                
                <div class="flex items-center justify-between mt-4 pt-4 border-t border-white/10">
                    <p class="text-slate-400 text-sm">
                        Showing <span class="font-semibold text-white"><?= min($total_activities, $limit) ?></span> of <span class="font-semibold text-white"><?= $total_activities ?></span> activities
                    </p>
                    <button onclick="exportActivities()" class="text-slate-400 hover:text-white font-semibold px-4 py-2 rounded-xl border border-white/10 hover:bg-white/5 text-sm flex items-center gap-2 transition">
                        <i class="bi bi-download"></i>
                        <span>Export</span>
                    </button>
                </div>
            </div>

            <!-- Activity Timeline -->
            <div class="glass-card rounded-2xl overflow-hidden animate-fade-in" style="animation-delay: 0.2s;">
                <div class="p-6 border-b border-white/10">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-red-500/20 rounded-xl flex items-center justify-center">
                                <i class="bi bi-clock-history text-red-400"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-white">System Activity Log</h3>
                                <p class="text-xs text-slate-400">Complete audit trail of all system events</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-6 scrollbar-custom" style="max-height: 700px; overflow-y: auto;">
                    <?php if($total_activities > 0): ?>
                    <div class="space-y-0">
                        <?php while($activity = mysqli_fetch_assoc($activities)): ?>
                        <div class="timeline-item">
                            <div class="activity-card">
                                <div class="flex items-start gap-4">
                                    <!-- Icon -->
                                    <div class="activity-icon <?php 
                                        if(stripos($activity['activity'], 'booking') !== false) echo 'icon-booking';
                                        elseif(stripos($activity['activity'], 'house') !== false || stripos($activity['activity'], 'property') !== false) echo 'icon-property';
                                        elseif(stripos($activity['activity'], 'user') !== false || stripos($activity['activity'], 'admin') !== false || stripos($activity['activity'], 'manager') !== false) echo 'icon-user';
                                        elseif(stripos($activity['activity'], 'payment') !== false) echo 'icon-payment';
                                        else echo 'icon-system';
                                    ?>">
                                        <?php 
                                        if(stripos($activity['activity'], 'booking') !== false) echo '<i class="bi bi-calendar-check"></i>';
                                        elseif(stripos($activity['activity'], 'house') !== false || stripos($activity['activity'], 'property') !== false) echo '<i class="bi bi-building"></i>';
                                        elseif(stripos($activity['activity'], 'user') !== false || stripos($activity['activity'], 'admin') !== false || stripos($activity['activity'], 'manager') !== false) echo '<i class="bi bi-person"></i>';
                                        elseif(stripos($activity['activity'], 'payment') !== false) echo '<i class="bi bi-credit-card"></i>';
                                        else echo '<i class="bi bi-activity"></i>';
                                        ?>
                                    </div>
                                    
                                    <!-- Content -->
                                    <div class="flex-1">
                                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2 mb-2">
                                            <p class="text-slate-300 text-sm"><?= htmlspecialchars($activity['activity']) ?></p>
                                            <?php 
                                            $badge_class = 'badge-system';
                                            $badge_text = 'System';
                                            if(stripos($activity['activity'], 'booking') !== false) { $badge_class = 'badge-booking'; $badge_text = 'Booking'; }
                                            elseif(stripos($activity['activity'], 'house') !== false || stripos($activity['activity'], 'property') !== false) { $badge_class = 'badge-property'; $badge_text = 'Property'; }
                                            elseif(stripos($activity['activity'], 'user') !== false || stripos($activity['activity'], 'admin') !== false || stripos($activity['activity'], 'manager') !== false) { $badge_class = 'badge-user'; $badge_text = 'User'; }
                                            elseif(stripos($activity['activity'], 'payment') !== false) { $badge_class = 'badge-payment'; $badge_text = 'Payment'; }
                                            ?>
                                            <span class="badge-type <?= $badge_class ?> w-fit">
                                                <?= $badge_text ?>
                                            </span>
                                        </div>
                                        <div class="flex flex-wrap items-center gap-4 text-xs text-slate-500">
                                            <span class="flex items-center gap-1">
                                                <i class="bi bi-clock"></i>
                                                <?= date('M d, Y H:i:s', strtotime($activity['created_at'])) ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if($total_pages > 1): ?>
                    <div class="flex items-center justify-center gap-2 mt-6 pt-6 border-t border-white/10">
                        <?php if($page > 1): ?>
                        <a href="?page=<?= $page - 1 ?><?= !empty($search) ? '&search='.urlencode($search) : '' ?><?= !empty($date_filter) ? '&date='.$date_filter : '' ?>" class="pagination-btn w-10 h-10 rounded-xl flex items-center justify-center text-slate-400 border border-white/10">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                        <?php endif; ?>
                        
                        <?php for($i = 1; $i <= $total_pages; $i++): ?>
                            <?php if($i == 1 || $i == $total_pages || ($i >= $page - 2 && $i <= $page + 2)): ?>
                            <a href="?page=<?= $i ?><?= !empty($search) ? '&search='.urlencode($search) : '' ?><?= !empty($date_filter) ? '&date='.$date_filter : '' ?>" class="pagination-btn w-10 h-10 rounded-xl flex items-center justify-center text-sm font-semibold <?= $i == $page ? 'active' : 'text-slate-400 border border-white/10' ?>">
                                <?= $i ?>
                            </a>
                            <?php elseif($i == $page - 3 || $i == $page + 3): ?>
                            <span class="text-slate-500">...</span>
                            <?php endif; ?>
                        <?php endfor; ?>
                        
                        <?php if($page < $total_pages): ?>
                        <a href="?page=<?= $page + 1 ?><?= !empty($search) ? '&search='.urlencode($search) : '' ?><?= !empty($date_filter) ? '&date='.$date_filter : '' ?>" class="pagination-btn w-10 h-10 rounded-xl flex items-center justify-center text-slate-400 border border-white/10">
                            <i class="bi bi-chevron-right"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                    
                    <?php else: ?>
                    <!-- Empty State -->
                    <div class="text-center py-16">
                        <div class="w-20 h-20 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="bi bi-clock-history text-4xl text-slate-400"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2">No Activities Found</h3>
                        <p class="text-slate-400 mb-6">
                            <?php if(!empty($search) || !empty($date_filter)): ?>
                                No activities match your search criteria. Try adjusting your filters.
                            <?php else: ?>
                                No system activities have been recorded yet.
                            <?php endif; ?>
                        </p>
                        <?php if(!empty($search) || !empty($date_filter)): ?>
                        <a href="activities.php" class="btn-primary-gradient text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2 mx-auto">
                            <i class="bi bi-x-circle"></i> Clear Filters
                        </a>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="flex flex-wrap gap-4 mt-8 justify-center animate-fade-in" style="animation-delay: 0.3s;">
                <a href="dashboard.php" class="glass-card text-slate-400 hover:text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-white/5 transition">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="reports.php" class="glass-card text-slate-400 hover:text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-white/5 transition">
                    <i class="bi bi-graph-up"></i> View Reports
                </a>
                <a href="manage_houses.php" class="glass-card text-slate-400 hover:text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-white/5 transition">
                    <i class="bi bi-building"></i> Manage Properties
                </a>
                <a href="approve_bookings.php" class="glass-card text-slate-400 hover:text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-white/5 transition">
                    <i class="bi bi-calendar-check"></i> Approve Bookings
                </a>
            </div>
        </div>
    </main>

    <script>
        // Export activities
        function exportActivities() {
            const searchParams = new URLSearchParams(window.location.search);
            const startDate = searchParams.get('date') || 'all';
            
            // Create download link for CSV
            const csvContent = "Activity,Timestamp\n";
            
            const blob = new Blob([csvContent], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `activities_${startDate}.csv`;
            a.click();
            window.URL.revokeObjectURL(url);
        }
        
        // Add stagger animation to timeline items
        document.querySelectorAll('.timeline-item').forEach((item, index) => {
            item.style.animationDelay = (index * 0.05) + 's';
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
    </script>
</body>
</html>
