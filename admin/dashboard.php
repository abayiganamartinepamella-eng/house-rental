
<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

$admin_name = $_SESSION['name'] ?? 'Administrator';

// Get comprehensive statistics
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users"))['count'] ?? 0;
$total_houses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM houses"))['count'] ?? 0;
$available_houses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM houses WHERE status = 'available'"))['count'] ?? 0;
$rented_houses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM houses WHERE status = 'rented'"))['count'] ?? 0;
$total_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings"))['count'] ?? 0;
$pending_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings WHERE approval_status = 'pending'"))['count'] ?? 0;
$approved_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings WHERE approval_status = 'approved'"))['count'] ?? 0;
$total_revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) as total FROM bookings WHERE status = 'paid'"))['total'] ?? 0;
$recent_activities = mysqli_query($conn, "SELECT * FROM activities ORDER BY id DESC LIMIT 10");
$recent_bookings = mysqli_query($conn, "
    SELECT b.*, h.title as house_title, h.location 
    FROM bookings b 
    JOIN houses h ON b.house_id = h.id 
    ORDER BY b.id DESC 
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | RentalHouse</title>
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
        
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        
        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #ef4444 0%, #f87171 50%, #fca5a5 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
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
        
        .table-row {
            transition: all 0.2s ease;
        }
        
        .table-row:hover {
            background: rgba(239, 68, 68, 0.1);
        }
        
        .progress-bar {
            background: linear-gradient(90deg, #ef4444 0%, #f87171 100%);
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
        
        .chart-bar {
            transition: width 1s ease-out;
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
            <a href="dashboard.php" class="sidebar-item active flex items-center gap-3 px-4 py-3 rounded-xl text-white">
                <i class="bi bi-speedometer2 text-red-400"></i>
                <span class="font-semibold">Dashboard</span>
            </a>
            <a href="manage_users.php" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white">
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
                        <h2 class="text-xl font-bold text-white">Dashboard Overview</h2>
                        <p class="text-sm text-slate-400">Welcome back, <?= htmlspecialchars($admin_name) ?></p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4">
                    <!-- System Status -->
                    <div class="hidden md:flex system-status">
                        <div class="w-2 h-2 bg-green-500 rounded-full pulse-dot"></div>
                        <span class="text-sm text-green-400 font-medium">System Online</span>
                    </div>
                    
                    <!-- Notifications -->
                    <button class="relative w-10 h-10 bg-white/5 rounded-xl flex items-center justify-center text-slate-400 hover:text-white hover:bg-white/10 transition">
                        <i class="bi bi-bell text-lg"></i>
                        <?php if($pending_bookings > 0): ?>
                        <span class="notification-dot"></span>
                        <?php endif; ?>
                    </button>
                    
                    <!-- Profile -->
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
            <!-- Statistics Grid -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8 animate-fade-in">
                <div class="stat-card rounded-2xl p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-blue-500/20 rounded-xl flex items-center justify-center">
                            <i class="bi bi-people text-blue-400 text-xl"></i>
                        </div>
                        <span class="text-xs text-slate-400">Total users</span>
                    </div>
                    <p class="text-3xl font-extrabold text-white mb-1"><?= $total_users ?></p>
                    <p class="text-sm text-slate-400">Registered Users</p>
                </div>
                
                <div class="stat-card rounded-2xl p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-green-500/20 rounded-xl flex items-center justify-center">
                            <i class="bi bi-building text-green-400 text-xl"></i>
                        </div>
                        <span class="text-xs text-slate-400"><?= $available_houses ?> available</span>
                    </div>
                    <p class="text-3xl font-extrabold text-white mb-1"><?= $total_houses ?></p>
                    <p class="text-sm text-slate-400">Total Properties</p>
                </div>
                
                <div class="stat-card rounded-2xl p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-amber-500/20 rounded-xl flex items-center justify-center">
                            <i class="bi bi-calendar-check text-amber-400 text-xl"></i>
                        </div>
                        <span class="text-xs text-slate-400"><?= $pending_bookings ?> pending</span>
                    </div>
                    <p class="text-3xl font-extrabold text-white mb-1"><?= $total_bookings ?></p>
                    <p class="text-sm text-slate-400">Total Bookings</p>
                </div>
                
                <div class="stat-card rounded-2xl p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-purple-500/20 rounded-xl flex items-center justify-center">
                            <i class="bi bi-currency-dollar text-purple-400 text-xl"></i>
                        </div>
                        <span class="text-xs text-slate-400">Total revenue</span>
                    </div>
                    <p class="text-2xl font-extrabold text-white mb-1"><?= number_format($total_revenue) ?></p>
                    <p class="text-sm text-slate-400">Revenue (RWF)</p>
                </div>
            </div>

            <!-- Main Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <!-- Recent Bookings Table -->
                <div class="lg:col-span-2 glass-card rounded-2xl overflow-hidden animate-fade-in" style="animation-delay: 0.1s;">
                    <div class="p-6 border-b border-white/10">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-red-500/20 rounded-xl flex items-center justify-center">
                                    <i class="bi bi-calendar-check text-red-400"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-white">Recent Bookings</h3>
                                    <p class="text-xs text-slate-400">Latest booking requests</p>
                                </div>
                            </div>
                            <a href="approve_bookings.php" class="text-sm text-red-400 hover:text-red-300 transition flex items-center gap-1">
                                View All
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    <div class="p-6">
                        <?php if(mysqli_num_rows($recent_bookings) > 0): ?>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">
                                        <th class="pb-4">Client</th>
                                        <th class="pb-4">Property</th>
                                        <th class="pb-4">Amount</th>
                                        <th class="pb-4">Status</th>
                                        <th class="pb-4">Approval</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-white/5">
                                    <?php while($row = mysqli_fetch_assoc($recent_bookings)): ?>
                                    <tr class="table-row">
                                        <td class="py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="avatar text-sm">
                                                    <?= strtoupper(substr($row['client_name'], 0, 1)) ?>
                                                </div>
                                                <div>
                                                    <p class="font-semibold text-white text-sm"><?= htmlspecialchars($row['client_name']) ?></p>
                                                    <p class="text-xs text-slate-400"><?= htmlspecialchars($row['client_phone']) ?></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4">
                                            <p class="font-medium text-white text-sm"><?= htmlspecialchars($row['house_title']) ?></p>
                                            <p class="text-xs text-slate-400"><?= htmlspecialchars($row['location']) ?></p>
                                        </td>
                                        <td class="py-4">
                                            <span class="font-semibold text-white"><?= number_format($row['amount']) ?> RWF</span>
                                        </td>
                                        <td class="py-4">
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
                                        </td>
                                        <td class="py-4">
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
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <div class="text-center py-8">
                            <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="bi bi-inbox text-3xl text-slate-400"></i>
                            </div>
                            <p class="text-slate-400">No bookings found</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Activity Timeline -->
                <div class="glass-card rounded-2xl overflow-hidden animate-fade-in" style="animation-delay: 0.2s;">
                    <div class="p-6 border-b border-white/10">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-purple-500/20 rounded-xl flex items-center justify-center">
                                    <i class="bi bi-clock-history text-purple-400"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-white">Activity Log</h3>
                                    <p class="text-xs text-slate-400">Recent system activities</p>
                                </div>
                            </div>
                            <a href="activities.php" class="text-sm text-purple-400 hover:text-purple-300 transition flex items-center gap-1">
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

            <!-- Property Status Overview -->
            <div class="glass-card rounded-2xl overflow-hidden mb-8 animate-fade-in" style="animation-delay: 0.3s;">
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
                        <a href="manage_houses.php" class="text-sm text-green-400 hover:text-green-300 transition flex items-center gap-1">
                            Manage Properties
                            <i class="bi bi-arrow-right"></i>
                        </a>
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
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 animate-fade-in" style="animation-delay: 0.4s;">
                <a href="manage_users.php" class="glass-card rounded-2xl p-5 flex flex-col items-center justify-center gap-3 hover:bg-white/10 transition group">
                    <div class="w-14 h-14 bg-blue-500/20 rounded-2xl flex items-center justify-center group-hover:scale-110 transition">
                        <i class="bi bi-person-plus text-blue-400 text-2xl"></i>
                    </div>
                    <span class="text-sm font-semibold text-white">Add User</span>
                </a>
                <a href="add_house.php" class="glass-card rounded-2xl p-5 flex flex-col items-center justify-center gap-3 hover:bg-white/10 transition group">
                    <div class="w-14 h-14 bg-green-500/20 rounded-2xl flex items-center justify-center group-hover:scale-110 transition">
                        <i class="bi bi-house-add text-green-400 text-2xl"></i>
                    </div>
                    <span class="text-sm font-semibold text-white">Add Property</span>
                </a>
                <a href="approve_bookings.php" class="glass-card rounded-2xl p-5 flex flex-col items-center justify-center gap-3 hover:bg-white/10 transition group">
                    <div class="w-14 h-14 bg-amber-500/20 rounded-2xl flex items-center justify-center group-hover:scale-110 transition">
                        <i class="bi bi-check2-circle text-amber-400 text-2xl"></i>
                    </div>
                    <span class="text-sm font-semibold text-white">Approve Bookings</span>
                    <?php if($pending_bookings > 0): ?>
                    <span class="bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full"><?= $pending_bookings ?></span>
                    <?php endif; ?>
                </a>
                <a href="reports.php" class="glass-card rounded-2xl p-5 flex flex-col items-center justify-center gap-3 hover:bg-white/10 transition group">
                    <div class="w-14 h-14 bg-purple-500/20 rounded-2xl flex items-center justify-center group-hover:scale-110 transition">
                        <i class="bi bi-file-earmark-bar-graph text-purple-400 text-2xl"></i>
                    </div>
                    <span class="text-sm font-semibold text-white">View Reports</span>
                </a>
            </div>
        </div>
    </main>

    <script>
        // Add stagger animation to elements
        document.querySelectorAll('.animate-fade-in').forEach((el, index) => {
            el.style.animationDelay = (index * 0.1) + 's';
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
        
        // Sidebar toggle for mobile
        const mobileMenuBtn = document.querySelector('button.lg\\:hidden');
        const sidebar = document.querySelector('.sidebar');
        
        if(mobileMenuBtn && sidebar) {
            mobileMenuBtn.addEventListener('click', () => {
                sidebar.classList.toggle('hidden');
                sidebar.classList.toggle('fixed');
                sidebar.classList.toggle('inset-0');
            });
        }
    </script>
</body>
</html>
