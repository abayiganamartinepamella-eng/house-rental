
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
    
    // Prevent deleting yourself
    if($delete_id == $_SESSION['user_id']){
        $error = "You cannot delete your own account.";
    } else {
        $user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name, role FROM users WHERE id = $delete_id"));
        
        if(mysqli_query($conn, "DELETE FROM users WHERE id = $delete_id")){
            mysqli_query($conn, "INSERT INTO activities (activity) VALUES ('Admin ($admin_name) deleted user: {$user['name']} ({$user['role']})')");
            $success = "User deleted successfully!";
        } else {
            $error = "Failed to delete user: " . mysqli_error($conn);
        }
    }
}

// Handle add user
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])){
    $name = trim(mysqli_real_escape_string($conn, $_POST['name']));
    $username = trim(mysqli_real_escape_string($conn, $_POST['username']));
    $email = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    
    if(empty($name) || empty($username) || empty($email) || empty($_POST['password'])){
        $error = "Please fill in all required fields.";
    } else {
        $check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");
        if(mysqli_num_rows($check) > 0){
            $error = "Username already exists.";
        } else {
            if(mysqli_query($conn, "INSERT INTO users (name, username, email, password, role) VALUES ('$name', '$username', '$email', '$password', '$role')")){
                $new_id = mysqli_insert_id($conn);
                mysqli_query($conn, "INSERT INTO activities (activity) VALUES ('Admin ($admin_name) added new user: $username (ID: $new_id)')");
                $success = "User added successfully!";
            } else {
                $error = "Failed to add user: " . mysqli_error($conn);
            }
        }
    }
}

// Get filter parameters
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$role_filter = isset($_GET['role']) ? mysqli_real_escape_string($conn, $_GET['role']) : '';

// Build query
$query = "SELECT * FROM users WHERE 1=1";

if(!empty($search)){
    $query .= " AND (name LIKE '%$search%' OR username LIKE '%$search%' OR email LIKE '%$search%')";
}

if(!empty($role_filter)){
    $query .= " AND role = '$role_filter'";
}

$query .= " ORDER BY id DESC";

$users = mysqli_query($conn, $query);
$total_users = mysqli_num_rows($users);

// Get statistics
$total_users_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users"))['count'] ?? 0;
$admin_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role = 'admin'"))['count'] ?? 0;
$manager_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role = 'manager'"))['count'] ?? 0;
$client_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role = 'client'"))['count'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users | Admin Dashboard</title>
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
        
        .status-admin {
            background: rgba(239, 68, 68, 0.2);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }
        
        .status-manager {
            background: rgba(59, 130, 246, 0.2);
            color: #60a5fa;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }
        
        .status-client {
            background: rgba(34, 197, 94, 0.2);
            color: #4ade80;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }
        
        .modal-overlay {
            background: rgba(0, 0, 0, 0.75);
            backdrop-filter: blur(4px);
        }
        
        .input-field {
            transition: all 0.3s ease;
        }
        
        .input-field:focus {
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
            <a href="users.php" class="sidebar-item active flex items-center gap-3 px-4 py-3 rounded-xl text-white">
                <i class="bi bi-people text-red-400"></i>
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
                        <h2 class="text-xl font-bold text-white">User Management</h2>
                        <p class="text-sm text-slate-400">Manage system users and permissions</p>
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

            <!-- Statistics Grid -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8 animate-fade-in">
                <div class="stat-card rounded-2xl p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-blue-500/20 rounded-xl flex items-center justify-center">
                            <i class="bi bi-people text-blue-400 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-3xl font-extrabold text-white mb-1"><?= $total_users_count ?></p>
                    <p class="text-sm text-slate-400">Total Users</p>
                </div>
                
                <div class="stat-card rounded-2xl p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-red-500/20 rounded-xl flex items-center justify-center">
                            <i class="bi bi-shield-lock text-red-400 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-3xl font-extrabold text-white mb-1"><?= $admin_count ?></p>
                    <p class="text-sm text-slate-400">Administrators</p>
                </div>
                
                <div class="stat-card rounded-2xl p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-amber-500/20 rounded-xl flex items-center justify-center">
                            <i class="bi bi-person-badge text-amber-400 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-3xl font-extrabold text-white mb-1"><?= $manager_count ?></p>
                    <p class="text-sm text-slate-400">Managers</p>
                </div>
                
                <div class="stat-card rounded-2xl p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-green-500/20 rounded-xl flex items-center justify-center">
                            <i class="bi bi-person-check text-green-400 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-3xl font-extrabold text-white mb-1"><?= $client_count ?></p>
                    <p class="text-sm text-slate-400">Clients</p>
                </div>
            </div>

            <!-- Action Bar -->
            <div class="glass-card rounded-2xl p-6 mb-8 animate-fade-in" style="animation-delay: 0.1s;">
                <div class="flex flex-col md:flex-row gap-4 items-center justify-between">
                    <div class="flex flex-col md:flex-row gap-4 flex-1 w-full">
                        <div class="flex-1 relative">
                            <i class="bi bi-search text-slate-400 absolute left-4 top-1/2 -translate-y-1/2 text-lg"></i>
                            <input 
                                type="text" 
                                id="searchInput"
                                class="search-input w-full pl-12 pr-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white placeholder-slate-400"
                                placeholder="Search by name, username, or email..."
                            >
                        </div>
                        <select id="roleFilter" class="search-input px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white">
                            <option value="">All Roles</option>
                            <option value="admin">Admin</option>
                            <option value="manager">Manager</option>
                            <option value="client">Client</option>
                        </select>
                    </div>
                    <button onclick="openAddModal()" class="btn-success-gradient text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2 whitespace-nowrap">
                        <i class="bi bi-person-plus"></i>
                        <span>Add User</span>
                    </button>
                </div>
                
                <div class="flex items-center justify-between mt-4 pt-4 border-t border-white/10">
                    <p class="text-slate-400 text-sm">
                        Showing <span class="font-semibold text-white"><?= $total_users ?></span> user/users
                    </p>
                </div>
            </div>

            <!-- Users Table -->
            <div class="glass-card rounded-2xl overflow-hidden animate-fade-in" style="animation-delay: 0.2s;">
                <div class="p-6 border-b border-white/10">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-red-500/20 rounded-xl flex items-center justify-center">
                                <i class="bi bi-people text-red-400"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-white">All Users</h3>
                                <p class="text-xs text-slate-400">Complete user list with management options</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <?php if($total_users > 0): ?>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">
                                    <th class="pb-4">User</th>
                                    <th class="pb-4">Username</th>
                                    <th class="pb-4">Email</th>
                                    <th class="pb-4">Role</th>
                                    <th class="pb-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                <?php while($user = mysqli_fetch_assoc($users)): ?>
                                <tr class="table-row">
                                    <td class="py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="avatar">
                                                <?= strtoupper(substr($user['name'], 0, 1)) ?>
                                            </div>
                                            <div>
                                                <p class="font-semibold text-white text-sm"><?= htmlspecialchars($user['name']) ?></p>
                                                <p class="text-xs text-slate-400">ID: #<?= str_pad($user['id'], 4, '0', STR_PAD_LEFT) ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4">
                                        <span class="text-slate-300 text-sm">@<?= htmlspecialchars($user['username']) ?></span>
                                    </td>
                                    <td class="py-4">
                                        <span class="text-slate-300 text-sm"><?= htmlspecialchars($user['email']) ?></span>
                                    </td>
                                    <td class="py-4">
                                        <?php if($user['role'] === 'admin'): ?>
                                            <span class="status-badge status-admin">
                                                <i class="bi bi-shield-lock"></i>
                                                <?= $user['role'] ?>
                                            </span>
                                        <?php elseif($user['role'] === 'manager'): ?>
                                            <span class="status-badge status-manager">
                                                <i class="bi bi-person-badge"></i>
                                                <?= $user['role'] ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="status-badge status-client">
                                                <i class="bi bi-person"></i>
                                                <?= $user['role'] ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-4">
                                        <div class="flex items-center justify-end gap-2">
                                            <button class="w-9 h-9 bg-blue-500/20 hover:bg-blue-500/30 rounded-lg flex items-center justify-center text-blue-400 transition">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <?php if($user['id'] != $_SESSION['user_id']): ?>
                                            <button onclick="confirmDelete(<?= $user['id'] ?>, '<?= htmlspecialchars($user['name']) ?>')" class="w-9 h-9 bg-red-500/20 hover:bg-red-500/30 rounded-lg flex items-center justify-center text-red-400 transition">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-12">
                        <div class="w-20 h-20 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="bi bi-people text-4xl text-slate-400"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2">No Users Found</h3>
                        <p class="text-slate-400 mb-6">Get started by adding your first user.</p>
                        <button onclick="openAddModal()" class="btn-success-gradient text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2 mx-auto">
                            <i class="bi bi-person-plus"></i>
                            Add First User
                        </button>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <!-- Add User Modal -->
    <div id="addUserModal" class="modal-overlay fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div class="glass-card rounded-3xl overflow-hidden max-w-lg w-full animate-fade-in">
            <div class="bg-gradient-to-r from-green-600 to-green-800 px-8 py-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-white/20 backdrop-blur rounded-xl flex items-center justify-center">
                            <i class="bi bi-person-plus text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white">Add New User</h3>
                            <p class="text-green-100 text-sm">Create a new system user</p>
                        </div>
                    </div>
                    <button onclick="closeAddModal()" class="text-white/70 hover:text-white transition">
                        <i class="bi bi-x-lg text-xl"></i>
                    </button>
                </div>
            </div>
            
            <div class="p-6">
                <form method="POST" class="space-y-4">
                    <input type="hidden" name="add_user" value="1">
                    
                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                            <i class="bi bi-person text-red-400 me-2"></i>
                            Full Name <span class="text-red-400">*</span>
                        </label>
                        <input 
                            type="text" 
                            name="name" 
                            required
                            class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white placeholder-slate-400"
                            placeholder="Enter full name"
                        >
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                            <i class="bi bi-at text-red-400 me-2"></i>
                            Username <span class="text-red-400">*</span>
                        </label>
                        <input 
                            type="text" 
                            name="username" 
                            required
                            class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white placeholder-slate-400"
                            placeholder="Enter username"
                        >
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                            <i class="bi bi-envelope text-red-400 me-2"></i>
                            Email <span class="text-red-400">*</span>
                        </label>
                        <input 
                            type="email" 
                            name="email" 
                            required
                            class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white placeholder-slate-400"
                            placeholder="Enter email address"
                        >
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                            <i class="bi bi-lock text-red-400 me-2"></i>
                            Password <span class="text-red-400">*</span>
                        </label>
                        <input 
                            type="password" 
                            name="password" 
                            id="password"
                            required
                            class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white placeholder-slate-400"
                            placeholder="Enter password"
                        >
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                            <i class="bi bi-person-badge text-red-400 me-2"></i>
                            Role <span class="text-red-400">*</span>
                        </label>
                        <select name="role" required class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white">
                            <option value="client">Client</option>
                            <option value="manager">Manager</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    
                    <div class="flex gap-3 pt-4">
                        <button type="submit" class="btn-success-gradient flex-1 text-white font-semibold py-3 rounded-xl flex items-center justify-center gap-2">
                            <i class="bi bi-check-circle"></i>
                            Create User
                        </button>
                        <button type="button" onclick="closeAddModal()" class="text-slate-300 font-semibold py-3 rounded-xl border border-white/10 hover:bg-white/5 flex-1 flex items-center justify-center gap-2 transition">
                            <i class="bi bi-x-circle"></i>
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal-overlay fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div class="glass-card rounded-3xl overflow-hidden max-w-md w-full animate-fade-in">
            <div class="bg-gradient-to-r from-red-600 to-red-800 px-8 py-6 text-center">
                <div class="w-16 h-16 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="bi bi-exclamation-triangle text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-extrabold text-white">Delete User</h3>
                <p class="text-red-100 text-sm mt-2">This action cannot be undone</p>
            </div>
            
            <div class="p-6">
                <p class="text-slate-300 mb-6">
                    Are you sure you want to delete <strong id="deleteUserName" class="text-white"></strong>? This will permanently remove the user and all associated data.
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
        // Add User Modal
        function openAddModal() {
            document.getElementById('addUserModal').classList.remove('hidden');
            document.getElementById('addUserModal').classList.add('flex');
        }
        
        function closeAddModal() {
            document.getElementById('addUserModal').classList.add('hidden');
            document.getElementById('addUserModal').classList.remove('flex');
        }
        
        // Delete Modal
        function confirmDelete(id, name) {
            document.getElementById('deleteUserName').textContent = name;
            document.getElementById('confirmDeleteBtn').href = '?delete=' + id;
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('deleteModal').classList.add('flex');
        }
        
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            document.getElementById('deleteModal').classList.remove('flex');
        }
        
        // Close modals on overlay click
        document.getElementById('addUserModal').addEventListener('click', function(e) {
            if(e.target === this) closeAddModal();
        });
        
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if(e.target === this) closeDeleteModal();
        });
        
        // Close modals on Escape key
        document.addEventListener('keydown', function(e) {
            if(e.key === 'Escape') {
                closeAddModal();
                closeDeleteModal();
            }
        });
        
        // Search functionality
        const searchInput = document.getElementById('searchInput');
        const roleFilter = document.getElementById('roleFilter');
        
        if(searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                document.querySelectorAll('.table-row').forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(searchTerm) ? '' : 'none';
                });
            });
        }
        
        if(roleFilter) {
            roleFilter.addEventListener('change', function() {
                const role = this.value.toLowerCase();
                document.querySelectorAll('.table-row').forEach(row => {
                    const rowRole = row.textContent.toLowerCase();
                    if(role === '' || rowRole.includes(role)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        }
        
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
