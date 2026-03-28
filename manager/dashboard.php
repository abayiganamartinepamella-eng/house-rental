<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'manager'){
    header("Location: ../auth/login.php");
    exit;
}

$manager_name = $_SESSION['name'] ?? 'Manager';

// Get statistics
$total_houses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM houses"))['count'] ?? 0;
$available_houses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM houses WHERE status = 'available'"))['count'] ?? 0;
$rented_houses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM houses WHERE status = 'rented'"))['count'] ?? 0;
$pending_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings WHERE approval_status = 'pending'"))['count'] ?? 0;
$approved_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings WHERE approval_status = 'approved'"))['count'] ?? 0;
$total_revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) as total FROM bookings WHERE status = 'paid'"))['total'] ?? 0;

// Get recent bookings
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
    <title>Manager Dashboard | RentalHouse</title>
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
        
        .stat-card {
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }
        
        .action-card {
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .action-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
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
        
        .btn-warning-gradient {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            transition: all 0.3s ease;
        }
        
        .btn-warning-gradient:hover {
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(245, 158, 11, 0.4);
        }
        
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        
        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .pulse-ring {
            animation: pulse 2s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(37, 99, 235, 0.7);
            }
            50% {
                box-shadow: 0 0 0 15px rgba(37, 99, 235, 0);
            }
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
        
        .table-row {
            transition: all 0.2s ease;
        }
        
        .table-row:hover {
            background: rgba(37, 99, 235, 0.05);
        }
        
        .sidebar-item {
            transition: all 0.3s ease;
        }
        
        .sidebar-item:hover {
            background: rgba(37, 99, 235, 0.1);
            transform: translateX(5px);
        }
        
        .sidebar-item.active {
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.1) 0%, rgba(29, 78, 216, 0.1) 100%);
            border-left: 3px solid #2563eb;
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
            <a href="dashboard.php" class="nav-link-hover text-sm font-semibold text-amber-600">Dashboard</a>
            <a href="manage_houses.php" class="nav-link-hover text-sm font-semibold text-slate-600 hover:text-amber-600 transition">Properties</a>
            <a href="approve_bookings.php" class="nav-link-hover text-sm font-semibold text-slate-600 hover:text-amber-600 transition">Bookings</a>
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
                    <div>
                        <h2 class="text-3xl font-extrabold text-white mb-2">Dashboard Overview</h2>
                        <p class="text-slate-300">Manage your properties and bookings efficiently</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="add_house.php" class="btn-success-gradient text-white font-semibold px-5 py-3 rounded-xl shadow-lg flex items-center gap-2">
                            <i class="bi bi-plus-circle"></i>
                            <span>Add Property</span>
                        </a>
                        <a href="approve_bookings.php" class="btn-warning-gradient text-white font-semibold px-5 py-3 rounded-xl shadow-lg flex items-center gap-2">
                            <i class="bi bi-check-circle"></i>
                            <span>Review Bookings</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
                <div class="glass-card rounded-2xl p-4 stat-card">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                            <i class="bi bi-building text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-2xl font-extrabold text-slate-800"><?= $total_houses ?></p>
                            <p class="text-xs text-slate-500">Total Properties</p>
                        </div>
                    </div>
                </div>
                <div class="glass-card rounded-2xl p-4 stat-card">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                            <i class="bi bi-house-check text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-2xl font-extrabold text-slate-800"><?= $available_houses ?></p>
                            <p class="text-xs text-slate-500">Available</p>
                        </div>
                    </div>
                </div>
                <div class="glass-card rounded-2xl p-4 stat-card">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center">
                            <i class="bi bi-house-lock text-amber-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-2xl font-extrabold text-slate-800"><?= $rented_houses ?></p>
                            <p class="text-xs text-slate-500">Rented</p>
                        </div>
                    </div>
                </div>
                <div class="glass-card rounded-2xl p-4 stat-card">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                            <i class="bi bi-clock text-orange-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-2xl font-extrabold text-slate-800"><?= $pending_bookings ?></p>
                            <p class="text-xs text-slate-500">Pending</p>
                        </div>
                    </div>
                </div>
                <div class="glass-card rounded-2xl p-4 stat-card">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center">
                            <i class="bi bi-check-circle text-emerald-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-2xl font-extrabold text-slate-800"><?= $approved_bookings ?></p>
                            <p class="text-xs text-slate-500">Approved</p>
                        </div>
                    </div>
                </div>
                <div class="glass-card rounded-2xl p-4 stat-card">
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

            <!-- Quick Actions -->
            <div class="mb-8">
                <h3 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                    <i class="bi bi-lightning-charge text-amber-500"></i>
                    Quick Actions
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <a href="approve_bookings.php" class="action-card glass-card rounded-2xl p-6 block">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl flex items-center justify-center floating">
                                <i class="bi bi-check2-circle text-white text-2xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-800">Approve Bookings</h4>
                                <p class="text-sm text-slate-500">Review and approve client bookings</p>
                            </div>
                        </div>
                    </a>
                    <a href="add_house.php" class="action-card glass-card rounded-2xl p-6 block">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center floating" style="animation-delay: 0.1s;">
                                <i class="bi bi-house-add text-white text-2xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-800">Add New Property</h4>
                                <p class="text-sm text-slate-500">Add properties to the rental system</p>
                            </div>
                        </div>
                    </a>
                    <a href="manage_houses.php" class="action-card glass-card rounded-2xl p-6 block">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center floating" style="animation-delay: 0.2s;">
                                <i class="bi bi-list-check text-white text-2xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-800">Manage Properties</h4>
                                <p class="text-sm text-slate-500">View and edit existing properties</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Recent Bookings -->
            <div class="glass-card rounded-2xl overflow-hidden mb-8">
                <div class="bg-gradient-to-r from-slate-800 to-slate-900 px-6 py-4 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-white flex items-center gap-2">
                        <i class="bi bi-clock-history text-amber-500"></i>
                        Recent Bookings
                    </h3>
                    <a href="approve_bookings.php" class="text-sm font-semibold text-amber-400 hover:text-amber-300 transition flex items-center gap-1">
                        View All
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="p-6">
                    <?php if(mysqli_num_rows($recent_bookings) > 0): ?>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="text-left text-xs font-semibold text-slate-500 uppercase tracking-wider border-b border-slate-200">
                                    <th class="pb-3">Booking ID</th>
                                    <th class="pb-3">Client</th>
                                    <th class="pb-3">Property</th>
                                    <th class="pb-3">Amount</th>
                                    <th class="pb-3">Status</th>
                                    <th class="pb-3">Approval</th>
                                    <th class="pb-3">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php while($row = mysqli_fetch_assoc($recent_bookings)): ?>
                                <tr class="table-row">
                                    <td class="py-4">
                                        <span class="font-mono text-sm text-slate-600">#<?= str_pad($row['id'], 6, '0', STR_PAD_LEFT) ?></span>
                                    </td>
                                    <td class="py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center">
                                                <span class="text-white text-xs font-bold"><?= strtoupper(substr($row['client_name'], 0, 1)) ?></span>
                                            </div>
                                            <span class="font-medium text-slate-800 text-sm"><?= htmlspecialchars($row['client_name']) ?></span>
                                        </div>
                                    </td>
                                    <td class="py-4">
                                        <div>
                                            <p class="font-medium text-slate-800 text-sm"><?= htmlspecialchars($row['house_title']) ?></p>
                                            <p class="text-xs text-slate-500"><i class="bi bi-geo-alt-fill text-blue-500"></i> <?= htmlspecialchars($row['location']) ?></p>
                                        </div>
                                    </td>
                                    <td class="py-4">
                                        <span class="font-semibold text-slate-800"><?= number_format($row['amount']) ?> RWF</span>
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
                                    <td class="py-4">
                                        <a href="booking_details.php?id=<?= $row['id'] ?>" class="text-blue-600 hover:text-blue-800 font-semibold text-sm flex items-center gap-1">
                                            <i class="bi bi-eye"></i>
                                            View
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-12">
                        <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="bi bi-inbox text-3xl text-slate-400"></i>
                        </div>
                        <p class="text-slate-500">No bookings found</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Additional Resources -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="glass-card rounded-2xl p-6">
                    <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <i class="bi bi-graph-up text-blue-600"></i>
                        Quick Stats
                    </h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-slate-600">Occupancy Rate</span>
                            <span class="font-semibold text-slate-800"><?= $total_houses > 0 ? round(($rented_houses / $total_houses) * 100) : 0 ?>%</span>
                        </div>
                        <div class="w-full bg-slate-200 rounded-full h-2">
                            <div class="bg-gradient-to-r from-blue-600 to-blue-800 h-2 rounded-full" style="width: <?= $total_houses > 0 ? ($rented_houses / $total_houses) * 100 : 0 ?>%"></div>
                        </div>
                        <div class="flex items-center justify-between pt-2">
                            <span class="text-sm text-slate-600">Approval Rate</span>
                            <span class="font-semibold text-slate-800"><?= ($pending_bookings + $approved_bookings) > 0 ? round(($approved_bookings / ($pending_bookings + $approved_bookings)) * 100) : 0 ?>%</span>
                        </div>
                        <div class="w-full bg-slate-200 rounded-full h-2">
                            <div class="bg-gradient-to-r from-green-600 to-green-800 h-2 rounded-full" style="width: <?= ($pending_bookings + $approved_bookings) > 0 ? ($approved_bookings / ($pending_bookings + $approved_bookings)) * 100 : 0 ?>%"></div>
                        </div>
                    </div>
                </div>
                
                <div class="glass-card rounded-2xl p-6">
                    <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <i class="bi bi-bookmark-star text-amber-600"></i>
                        Quick Links
                    </h3>
                    <div class="space-y-2">
                        <a href="add_house.php" class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                <i class="bi bi-house-add text-green-600"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-slate-800 text-sm">Add Property</p>
                                <p class="text-xs text-slate-500">List a new rental property</p>
                            </div>
                        </a>
                        <a href="approve_bookings.php" class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition">
                            <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                                <i class="bi bi-check2-circle text-amber-600"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-slate-800 text-sm">Pending Approvals</p>
                                <p class="text-xs text-slate-500"><?= $pending_bookings ?> awaiting review</p>
                            </div>
                        </a>
                        <a href="reports.php" class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                <i class="bi bi-file-earmark-bar-graph text-blue-600"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-slate-800 text-sm">View Reports</p>
                                <p class="text-xs text-slate-500">Analytics and insights</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Add stagger animation to stat cards
        document.querySelectorAll('.stat-card').forEach((card, index) => {
            card.style.animationDelay = (index * 0.1) + 's';
        });
        
        // Add stagger animation to action cards
        document.querySelectorAll('.action-card').forEach((card, index) => {
            card.style.animationDelay = (index * 0.1) + 's';
        });
    </script>
</body>
</html>