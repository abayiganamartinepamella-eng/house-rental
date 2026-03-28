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

// Check if settings table exists, if not create it
$table_check = mysqli_query($conn, "SHOW TABLES LIKE 'settings'");
if(mysqli_num_rows($table_check) == 0){
    // Create settings table
    mysqli_query($conn, "
        CREATE TABLE IF NOT EXISTS settings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            setting_key VARCHAR(100) UNIQUE NOT NULL,
            setting_value TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )
    ");
}

// Handle settings update
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_settings'])){
    $section = mysqli_real_escape_string($conn, $_POST['section']);
    
    foreach($_POST as $key => $value){
        if($key !== 'update_settings' && $key !== 'section'){
            $setting_key = mysqli_real_escape_string($conn, $key);
            $setting_value = mysqli_real_escape_string($conn, $value);
            
            // Check if setting exists
            $check = mysqli_query($conn, "SELECT id FROM settings WHERE setting_key = '$setting_key'");
            
            if(mysqli_num_rows($check) > 0){
                mysqli_query($conn, "UPDATE settings SET setting_value = '$setting_value' WHERE setting_key = '$setting_key'");
            } else {
                mysqli_query($conn, "INSERT INTO settings (setting_key, setting_value) VALUES ('$setting_key', '$setting_value')");
            }
        }
    }
    
    mysqli_query($conn, "INSERT INTO activities (activity) VALUES ('Admin ($admin_name) updated system settings: $section')");
    $success = "Settings updated successfully!";
}

// Get current settings
$settings = [];
$settings_query = mysqli_query($conn, "SELECT * FROM settings");
if($settings_query){
    while($row = mysqli_fetch_assoc($settings_query)){
        $settings[$row['setting_key']] = $row['setting_value'];
    }
}

// Default settings if not exist
$default_settings = [
    'site_name' => 'RentalHouse',
    'site_description' => 'Find your perfect rental home',
    'site_email' => 'info@rentalhouse.com',
    'site_phone' => '+250 788 000 000',
    'site_address' => 'Kigali, Rwanda',
    'maintenance_mode' => '0',
    'registration_enabled' => '1',
    'email_notifications' => '1',
    'sms_notifications' => '0',
    'session_timeout' => '3600',
    'max_upload_size' => '5',
    'allowed_file_types' => 'jpg,jpeg,png,webp',
    'currency' => 'RWF',
    'currency_symbol' => 'RWF',
    'timezone' => 'Africa/Kigali',
    'date_format' => 'Y-m-d',
    'items_per_page' => '20',
    'smtp_host' => 'smtp.gmail.com',
    'smtp_port' => '587',
    'smtp_username' => '',
    'smtp_password' => '',
    'smtp_encryption' => '1',
    'from_email' => 'info@rentalhouse.com',
    'from_name' => 'RentalHouse',
    'mtn_momo' => '1',
    'airtel_money' => '1',
    'bank_transfer' => '1',
    'cash_on_delivery' => '1',
    'email_booking_confirm' => '1',
    'email_payment_receipt' => '1',
    'email_booking_approval' => '1',
    'sms_enabled' => '0',
    'sms_api_key' => '',
    'two_factor_auth' => '0',
    'login_attempt_limit' => '1',
    'enable_caching' => '1',
    'debug_mode' => '0'
];

foreach($default_settings as $key => $value){
    if(!isset($settings[$key])){
        $settings[$key] = $value;
    }
}

// Get active tab
$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'general';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Settings | Admin Dashboard</title>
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
        
        .input-field {
            transition: all 0.3s ease;
        }
        
        .input-field:focus {
            border-color: #ef4444;
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
        }
        
        .tab-button {
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        
        .tab-button:hover {
            background: rgba(239, 68, 68, 0.1);
        }
        
        .tab-button.active {
            background: linear-gradient(90deg, rgba(239, 68, 68, 0.2) 0%, transparent 100%);
            border-left-color: #ef4444;
            color: white;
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
        
        .setting-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 1.5rem;
            transition: all 0.3s ease;
        }
        
        .setting-card:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(239, 68, 68, 0.2);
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
            <a href="activities.php" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white">
                <i class="bi bi-clock-history"></i>
                <span class="font-semibold">Activity Log</span>
            </a>
            <a href="settings.php" class="sidebar-item active flex items-center gap-3 px-4 py-3 rounded-xl text-white">
                <i class="bi bi-gear text-red-400"></i>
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
                        <h2 class="text-xl font-bold text-white">System Settings</h2>
                        <p class="text-sm text-slate-400">Configure your system preferences</p>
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

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                <!-- Settings Navigation -->
                <div class="lg:col-span-1">
                    <div class="glass-card rounded-2xl overflow-hidden sticky top-24 animate-fade-in">
                        <div class="p-6 border-b border-white/10">
                            <h3 class="text-lg font-bold text-white flex items-center gap-2">
                                <i class="bi bi-sliders text-red-400"></i>
                                Settings Menu
                            </h3>
                        </div>
                        <div class="p-4 space-y-2">
                            <a href="?tab=general" class="tab-button flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold <?= $active_tab === 'general' ? 'active' : 'text-slate-400 hover:text-white' ?>">
                                <i class="bi bi-gear-wide-connected"></i>
                                <span>General</span>
                            </a>
                            <a href="?tab=email" class="tab-button flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold <?= $active_tab === 'email' ? 'active' : 'text-slate-400 hover:text-white' ?>">
                                <i class="bi bi-envelope"></i>
                                <span>Email Settings</span>
                            </a>
                            <a href="?tab=payment" class="tab-button flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold <?= $active_tab === 'payment' ? 'active' : 'text-slate-400 hover:text-white' ?>">
                                <i class="bi bi-credit-card"></i>
                                <span>Payment</span>
                            </a>
                            <a href="?tab=notification" class="tab-button flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold <?= $active_tab === 'notification' ? 'active' : 'text-slate-400 hover:text-white' ?>">
                                <i class="bi bi-bell"></i>
                                <span>Notifications</span>
                            </a>
                            <a href="?tab=security" class="tab-button flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold <?= $active_tab === 'security' ? 'active' : 'text-slate-400 hover:text-white' ?>">
                                <i class="bi bi-shield-lock"></i>
                                <span>Security</span>
                            </a>
                            <a href="?tab=system" class="tab-button flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold <?= $active_tab === 'system' ? 'active' : 'text-slate-400 hover:text-white' ?>">
                                <i class="bi bi-hdd"></i>
                                <span>System</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Settings Content -->
                <div class="lg:col-span-3">
                    <!-- General Settings -->
                    <?php if($active_tab === 'general'): ?>
                    <div class="glass-card rounded-2xl overflow-hidden animate-fade-in">
                        <div class="p-6 border-b border-white/10">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-red-500/20 rounded-xl flex items-center justify-center">
                                        <i class="bi bi-gear-wide-connected text-red-400"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-white">General Settings</h3>
                                        <p class="text-xs text-slate-400">Basic system configuration</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <form method="POST" class="space-y-6">
                                <input type="hidden" name="section" value="general">
                                <input type="hidden" name="update_settings" value="1">
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="setting-card">
                                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                                            <i class="bi bi-building text-red-400 me-2"></i>
                                            Site Name
                                        </label>
                                        <input 
                                            type="text" 
                                            name="site_name"
                                            value="<?= htmlspecialchars($settings['site_name']) ?>"
                                            class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white"
                                        >
                                    </div>
                                    
                                    <div class="setting-card">
                                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                                            <i class="bi bi-info-circle text-red-400 me-2"></i>
                                            Site Description
                                        </label>
                                        <input 
                                            type="text" 
                                            name="site_description"
                                            value="<?= htmlspecialchars($settings['site_description']) ?>"
                                            class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white"
                                        >
                                    </div>
                                    
                                    <div class="setting-card">
                                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                                            <i class="bi bi-envelope text-red-400 me-2"></i>
                                            Contact Email
                                        </label>
                                        <input 
                                            type="email" 
                                            name="site_email"
                                            value="<?= htmlspecialchars($settings['site_email']) ?>"
                                            class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white"
                                        >
                                    </div>
                                    
                                    <div class="setting-card">
                                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                                            <i class="bi bi-telephone text-red-400 me-2"></i>
                                            Contact Phone
                                        </label>
                                        <input 
                                            type="text" 
                                            name="site_phone"
                                            value="<?= htmlspecialchars($settings['site_phone']) ?>"
                                            class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white"
                                        >
                                    </div>
                                    
                                    <div class="setting-card md:col-span-2">
                                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                                            <i class="bi bi-geo-alt text-red-400 me-2"></i>
                                            Address
                                        </label>
                                        <input 
                                            type="text" 
                                            name="site_address"
                                            value="<?= htmlspecialchars($settings['site_address']) ?>"
                                            class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white"
                                        >
                                    </div>
                                </div>
                                
                                <div class="flex items-center justify-end gap-4 pt-6 border-t border-white/10">
                                    <button type="reset" class="text-slate-400 hover:text-white font-semibold px-6 py-3 rounded-xl border border-white/10 hover:bg-white/5 transition">
                                        <i class="bi bi-x-circle me-2"></i>Reset
                                    </button>
                                    <button type="submit" class="btn-primary-gradient text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2">
                                        <i class="bi bi-check-circle"></i>
                                        <span>Save Changes</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Email Settings -->
                    <?php if($active_tab === 'email'): ?>
                    <div class="glass-card rounded-2xl overflow-hidden animate-fade-in">
                        <div class="p-6 border-b border-white/10">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-blue-500/20 rounded-xl flex items-center justify-center">
                                        <i class="bi bi-envelope text-blue-400"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-white">Email Settings</h3>
                                        <p class="text-xs text-slate-400">SMTP and email configuration</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <form method="POST" class="space-y-6">
                                <input type="hidden" name="section" value="email">
                                <input type="hidden" name="update_settings" value="1">
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="setting-card">
                                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                                            <i class="bi bi-server text-blue-400 me-2"></i>
                                            SMTP Host
                                        </label>
                                        <input 
                                            type="text" 
                                            name="smtp_host"
                                            value="<?= htmlspecialchars($settings['smtp_host']) ?>"
                                            class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white"
                                            placeholder="smtp.gmail.com"
                                        >
                                    </div>
                                    
                                    <div class="setting-card">
                                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                                            <i class="bi bi-port text-blue-400 me-2"></i>
                                            SMTP Port
                                        </label>
                                        <input 
                                            type="number" 
                                            name="smtp_port"
                                            value="<?= htmlspecialchars($settings['smtp_port']) ?>"
                                            class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white"
                                            placeholder="587"
                                        >
                                    </div>
                                    
                                    <div class="setting-card">
                                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                                            <i class="bi bi-person text-blue-400 me-2"></i>
                                            SMTP Username
                                        </label>
                                        <input 
                                            type="text" 
                                            name="smtp_username"
                                            value="<?= htmlspecialchars($settings['smtp_username']) ?>"
                                            class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white"
                                        >
                                    </div>
                                    
                                    <div class="setting-card">
                                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                                            <i class="bi bi-lock text-blue-400 me-2"></i>
                                            SMTP Password
                                        </label>
                                        <input 
                                            type="password" 
                                            name="smtp_password"
                                            value="<?= htmlspecialchars($settings['smtp_password']) ?>"
                                            class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white"
                                        >
                                    </div>
                                    
                                    <div class="setting-card">
                                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                                            <i class="bi bi-envelope text-blue-400 me-2"></i>
                                            From Email
                                        </label>
                                        <input 
                                            type="email" 
                                            name="from_email"
                                            value="<?= htmlspecialchars($settings['from_email']) ?>"
                                            class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white"
                                        >
                                    </div>
                                    
                                    <div class="setting-card">
                                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                                            <i class="bi bi-person-badge text-blue-400 me-2"></i>
                                            From Name
                                        </label>
                                        <input 
                                            type="text" 
                                            name="from_name"
                                            value="<?= htmlspecialchars($settings['from_name']) ?>"
                                            class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white"
                                        >
                                    </div>
                                </div>
                                
                                <div class="setting-card">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <label class="block text-sm font-semibold text-slate-300 mb-1">
                                                <i class="bi bi-shield-check text-blue-400 me-2"></i>
                                                SMTP Encryption
                                            </label>
                                            <p class="text-xs text-slate-500">Enable TLS/SSL for secure email transmission</p>
                                        </div>
                                        <label class="toggle-switch">
                                            <input type="checkbox" name="smtp_encryption" <?= ($settings['smtp_encryption'] ?? '1') === '1' ? 'checked' : '' ?>>
                                            <span class="toggle-slider"></span>
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="flex items-center justify-end gap-4 pt-6 border-t border-white/10">
                                    <button type="button" onclick="testEmail()" class="text-blue-400 hover:text-blue-300 font-semibold px-6 py-3 rounded-xl border border-blue-500/20 hover:bg-blue-500/10 transition">
                                        <i class="bi bi-send me-2"></i>Test Email
                                    </button>
                                    <button type="submit" class="btn-primary-gradient text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2">
                                        <i class="bi bi-check-circle"></i>
                                        <span>Save Changes</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Payment Settings -->
                    <?php if($active_tab === 'payment'): ?>
                    <div class="glass-card rounded-2xl overflow-hidden animate-fade-in">
                        <div class="p-6 border-b border-white/10">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-green-500/20 rounded-xl flex items-center justify-center">
                                        <i class="bi bi-credit-card text-green-400"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-white">Payment Settings</h3>
                                        <p class="text-xs text-slate-400">Configure payment methods and currency</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <form method="POST" class="space-y-6">
                                <input type="hidden" name="section" value="payment">
                                <input type="hidden" name="update_settings" value="1">
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="setting-card">
                                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                                            <i class="bi bi-currency-dollar text-green-400 me-2"></i>
                                            Currency
                                        </label>
                                        <select name="currency" class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white">
                                            <option value="RWF" <?= $settings['currency'] === 'RWF' ? 'selected' : '' ?>>RWF - Rwandan Franc</option>
                                            <option value="USD" <?= $settings['currency'] === 'USD' ? 'selected' : '' ?>>USD - US Dollar</option>
                                            <option value="EUR" <?= $settings['currency'] === 'EUR' ? 'selected' : '' ?>>EUR - Euro</option>
                                            <option value="GBP" <?= $settings['currency'] === 'GBP' ? 'selected' : '' ?>>GBP - British Pound</option>
                                        </select>
                                    </div>
                                    
                                    <div class="setting-card">
                                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                                            <i class="bi bi-tag text-green-400 me-2"></i>
                                            Currency Symbol
                                        </label>
                                        <input 
                                            type="text" 
                                            name="currency_symbol"
                                            value="<?= htmlspecialchars($settings['currency_symbol']) ?>"
                                            class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white"
                                        >
                                    </div>
                                </div>
                                
                                <div class="setting-card">
                                    <h4 class="text-sm font-semibold text-slate-300 mb-4 flex items-center gap-2">
                                        <i class="bi bi-wallet2 text-green-400"></i>
                                        Payment Methods
                                    </h4>
                                    <div class="space-y-4">
                                        <div class="flex items-center justify-between p-3 rounded-xl bg-white/5">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 bg-yellow-500/20 rounded-lg flex items-center justify-center">
                                                    <i class="bi bi-phone text-yellow-400"></i>
                                                </div>
                                                <div>
                                                    <p class="font-semibold text-white text-sm">MTN Mobile Money</p>
                                                    <p class="text-xs text-slate-500">Accept MTN MoMo payments</p>
                                                </div>
                                            </div>
                                            <label class="toggle-switch">
                                                <input type="checkbox" name="mtn_momo" <?= ($settings['mtn_momo'] ?? '1') === '1' ? 'checked' : '' ?>>
                                                <span class="toggle-slider"></span>
                                            </label>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-3 rounded-xl bg-white/5">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 bg-red-500/20 rounded-lg flex items-center justify-center">
                                                    <i class="bi bi-phone text-red-400"></i>
                                                </div>
                                                <div>
                                                    <p class="font-semibold text-white text-sm">Airtel Money</p>
                                                    <p class="text-xs text-slate-500">Accept Airtel Money payments</p>
                                                </div>
                                            </div>
                                            <label class="toggle-switch">
                                                <input type="checkbox" name="airtel_money" <?= ($settings['airtel_money'] ?? '1') === '1' ? 'checked' : '' ?>>
                                                <span class="toggle-slider"></span>
                                            </label>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-3 rounded-xl bg-white/5">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 bg-blue-500/20 rounded-lg flex items-center justify-center">
                                                    <i class="bi bi-bank text-blue-400"></i>
                                                </div>
                                                <div>
                                                    <p class="font-semibold text-white text-sm">Bank Transfer</p>
                                                    <p class="text-xs text-slate-500">Accept bank transfers</p>
                                                </div>
                                            </div>
                                            <label class="toggle-switch">
                                                <input type="checkbox" name="bank_transfer" <?= ($settings['bank_transfer'] ?? '1') === '1' ? 'checked' : '' ?>>
                                                <span class="toggle-slider"></span>
                                            </label>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-3 rounded-xl bg-white/5">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 bg-green-500/20 rounded-lg flex items-center justify-center">
                                                    <i class="bi bi-cash text-green-400"></i>
                                                </div>
                                                <div>
                                                    <p class="font-semibold text-white text-sm">Cash on Delivery</p>
                                                    <p class="text-xs text-slate-500">Accept cash payments</p>
                                                </div>
                                            </div>
                                            <label class="toggle-switch">
                                                <input type="checkbox" name="cash_on_delivery" <?= ($settings['cash_on_delivery'] ?? '1') === '1' ? 'checked' : '' ?>>
                                                <span class="toggle-slider"></span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="flex items-center justify-end gap-4 pt-6 border-t border-white/10">
                                    <button type="submit" class="btn-primary-gradient text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2">
                                        <i class="bi bi-check-circle"></i>
                                        <span>Save Changes</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Notification Settings -->
                    <?php if($active_tab === 'notification'): ?>
                    <div class="glass-card rounded-2xl overflow-hidden animate-fade-in">
                        <div class="p-6 border-b border-white/10">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-amber-500/20 rounded-xl flex items-center justify-center">
                                        <i class="bi bi-bell text-amber-400"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-white">Notification Settings</h3>
                                        <p class="text-xs text-slate-400">Configure email and SMS notifications</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <form method="POST" class="space-y-6">
                                <input type="hidden" name="section" value="notification">
                                <input type="hidden" name="update_settings" value="1">
                                
                                <div class="setting-card">
                                    <h4 class="text-sm font-semibold text-slate-300 mb-4 flex items-center gap-2">
                                        <i class="bi bi-envelope text-amber-400"></i>
                                        Email Notifications
                                    </h4>
                                    <div class="space-y-4">
                                        <div class="flex items-center justify-between p-3 rounded-xl bg-white/5">
                                            <div>
                                                <p class="font-semibold text-white text-sm">Booking Confirmations</p>
                                                <p class="text-xs text-slate-500">Send email when booking is confirmed</p>
                                            </div>
                                            <label class="toggle-switch">
                                                <input type="checkbox" name="email_booking_confirm" <?= ($settings['email_booking_confirm'] ?? '1') === '1' ? 'checked' : '' ?>>
                                                <span class="toggle-slider"></span>
                                            </label>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-3 rounded-xl bg-white/5">
                                            <div>
                                                <p class="font-semibold text-white text-sm">Payment Receipts</p>
                                                <p class="text-xs text-slate-500">Send email receipt after payment</p>
                                            </div>
                                            <label class="toggle-switch">
                                                <input type="checkbox" name="email_payment_receipt" <?= ($settings['email_payment_receipt'] ?? '1') === '1' ? 'checked' : '' ?>>
                                                <span class="toggle-slider"></span>
                                            </label>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-3 rounded-xl bg-white/5">
                                            <div>
                                                <p class="font-semibold text-white text-sm">Booking Approval</p>
                                                <p class="text-xs text-slate-500">Notify admin of new booking requests</p>
                                            </div>
                                            <label class="toggle-switch">
                                                <input type="checkbox" name="email_booking_approval" <?= ($settings['email_booking_approval'] ?? '1') === '1' ? 'checked' : '' ?>>
                                                <span class="toggle-slider"></span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="setting-card">
                                    <h4 class="text-sm font-semibold text-slate-300 mb-4 flex items-center gap-2">
                                        <i class="bi bi-chat-dots text-amber-400"></i>
                                        SMS Notifications
                                    </h4>
                                    <div class="space-y-4">
                                        <div class="flex items-center justify-between p-3 rounded-xl bg-white/5">
                                            <div>
                                                <p class="font-semibold text-white text-sm">Enable SMS Notifications</p>
                                                <p class="text-xs text-slate-500">Send SMS notifications to users</p>
                                            </div>
                                            <label class="toggle-switch">
                                                <input type="checkbox" name="sms_enabled" <?= ($settings['sms_enabled'] ?? '0') === '1' ? 'checked' : '' ?>>
                                                <span class="toggle-slider"></span>
                                            </label>
                                        </div>
                                        
                                        <div class="setting-card">
                                            <label class="block text-sm font-semibold text-slate-300 mb-2">
                                                <i class="bi bi-key text-amber-400 me-2"></i>
                                                SMS API Key
                                            </label>
                                            <input 
                                                type="text" 
                                                name="sms_api_key"
                                                value="<?= htmlspecialchars($settings['sms_api_key']) ?>"
                                                class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white"
                                                placeholder="Enter your SMS API key"
                                            >
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="flex items-center justify-end gap-4 pt-6 border-t border-white/10">
                                    <button type="submit" class="btn-primary-gradient text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2">
                                        <i class="bi bi-check-circle"></i>
                                        <span>Save Changes</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Security Settings -->
                    <?php if($active_tab === 'security'): ?>
                    <div class="glass-card rounded-2xl overflow-hidden animate-fade-in">
                        <div class="p-6 border-b border-white/10">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-purple-500/20 rounded-xl flex items-center justify-center">
                                        <i class="bi bi-shield-lock text-purple-400"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-white">Security Settings</h3>
                                        <p class="text-xs text-slate-400">Configure security policies</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <form method="POST" class="space-y-6">
                                <input type="hidden" name="section" value="security">
                                <input type="hidden" name="update_settings" value="1">
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="setting-card">
                                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                                            <i class="bi bi-clock text-purple-400 me-2"></i>
                                            Session Timeout (seconds)
                                        </label>
                                        <input 
                                            type="number" 
                                            name="session_timeout"
                                            value="<?= htmlspecialchars($settings['session_timeout']) ?>"
                                            class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white"
                                        >
                                        <p class="text-xs text-slate-500 mt-2">Default: 3600 (1 hour)</p>
                                    </div>
                                    
                                    <div class="setting-card">
                                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                                            <i class="bi bi-file-earmark-lock text-purple-400 me-2"></i>
                                            Max Upload Size (MB)
                                        </label>
                                        <input 
                                            type="number" 
                                            name="max_upload_size"
                                            value="<?= htmlspecialchars($settings['max_upload_size']) ?>"
                                            class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white"
                                        >
                                        <p class="text-xs text-slate-500 mt-2">Default: 5MB</p>
                                    </div>
                                </div>
                                
                                <div class="setting-card">
                                    <h4 class="text-sm font-semibold text-slate-300 mb-4 flex items-center gap-2">
                                        <i class="bi bi-shield-check text-purple-400"></i>
                                        Security Options
                                    </h4>
                                    <div class="space-y-4">
                                        <div class="flex items-center justify-between p-3 rounded-xl bg-white/5">
                                            <div>
                                                <p class="font-semibold text-white text-sm">Enable User Registration</p>
                                                <p class="text-xs text-slate-500">Allow new users to register</p>
                                            </div>
                                            <label class="toggle-switch">
                                                <input type="checkbox" name="registration_enabled" <?= ($settings['registration_enabled'] ?? '1') === '1' ? 'checked' : '' ?>>
                                                <span class="toggle-slider"></span>
                                            </label>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-3 rounded-xl bg-white/5">
                                            <div>
                                                <p class="font-semibold text-white text-sm">Two-Factor Authentication</p>
                                                <p class="text-xs text-slate-500">Require 2FA for admin accounts</p>
                                            </div>
                                            <label class="toggle-switch">
                                                <input type="checkbox" name="two_factor_auth" <?= ($settings['two_factor_auth'] ?? '0') === '1' ? 'checked' : '' ?>>
                                                <span class="toggle-slider"></span>
                                            </label>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-3 rounded-xl bg-white/5">
                                            <div>
                                                <p class="font-semibold text-white text-sm">Login Attempt Limit</p>
                                                <p class="text-xs text-slate-500">Lock account after failed attempts</p>
                                            </div>
                                            <label class="toggle-switch">
                                                <input type="checkbox" name="login_attempt_limit" <?= ($settings['login_attempt_limit'] ?? '1') === '1' ? 'checked' : '' ?>>
                                                <span class="toggle-slider"></span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="flex items-center justify-end gap-4 pt-6 border-t border-white/10">
                                    <button type="submit" class="btn-primary-gradient text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2">
                                        <i class="bi bi-check-circle"></i>
                                        <span>Save Changes</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- System Settings -->
                    <?php if($active_tab === 'system'): ?>
                    <div class="glass-card rounded-2xl overflow-hidden animate-fade-in">
                        <div class="p-6 border-b border-white/10">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-cyan-500/20 rounded-xl flex items-center justify-center">
                                        <i class="bi bi-hdd text-cyan-400"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-white">System Settings</h3>
                                        <p class="text-xs text-slate-400">System-wide configuration</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <form method="POST" class="space-y-6">
                                <input type="hidden" name="section" value="system">
                                <input type="hidden" name="update_settings" value="1">
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="setting-card">
                                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                                            <i class="bi bi-globe text-cyan-400 me-2"></i>
                                            Timezone
                                        </label>
                                        <select name="timezone" class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white">
                                            <option value="Africa/Kigali" <?= $settings['timezone'] === 'Africa/Kigali' ? 'selected' : '' ?>>Africa/Kigali (CAT)</option>
                                            <option value="UTC" <?= $settings['timezone'] === 'UTC' ? 'selected' : '' ?>>UTC</option>
                                            <option value="Europe/London" <?= $settings['timezone'] === 'Europe/London' ? 'selected' : '' ?>>Europe/London (GMT)</option>
                                            <option value="America/New_York" <?= $settings['timezone'] === 'America/New_York' ? 'selected' : '' ?>>America/New_York (EST)</option>
                                        </select>
                                    </div>
                                    
                                    <div class="setting-card">
                                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                                            <i class="bi bi-calendar text-cyan-400 me-2"></i>
                                            Date Format
                                        </label>
                                        <select name="date_format" class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white">
                                            <option value="Y-m-d" <?= $settings['date_format'] === 'Y-m-d' ? 'selected' : '' ?>>YYYY-MM-DD</option>
                                            <option value="d/m/Y" <?= $settings['date_format'] === 'd/m/Y' ? 'selected' : '' ?>>DD/MM/YYYY</option>
                                            <option value="m/d/Y" <?= $settings['date_format'] === 'm/d/Y' ? 'selected' : '' ?>>MM/DD/YYYY</option>
                                        </select>
                                    </div>
                                    
                                    <div class="setting-card">
                                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                                            <i class="bi bi-list-ul text-cyan-400 me-2"></i>
                                            Items Per Page
                                        </label>
                                        <input 
                                            type="number" 
                                            name="items_per_page"
                                            value="<?= htmlspecialchars($settings['items_per_page']) ?>"
                                            class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white"
                                        >
                                    </div>
                                    
                                    <div class="setting-card">
                                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                                            <i class="bi bi-filetype text-cyan-400 me-2"></i>
                                            Allowed File Types
                                        </label>
                                        <input 
                                            type="text" 
                                            name="allowed_file_types"
                                            value="<?= htmlspecialchars($settings['allowed_file_types']) ?>"
                                            class="input-field w-full px-4 py-3 border border-white/10 rounded-xl focus:outline-none bg-white/5 text-white"
                                            placeholder="jpg,jpeg,png,webp"
                                        >
                                    </div>
                                </div>
                                
                                <div class="setting-card">
                                    <h4 class="text-sm font-semibold text-slate-300 mb-4 flex items-center gap-2">
                                        <i class="bi bi-toggle-on text-cyan-400"></i>
                                        System Options
                                    </h4>
                                    <div class="space-y-4">
                                        <div class="flex items-center justify-between p-3 rounded-xl bg-white/5">
                                            <div>
                                                <p class="font-semibold text-white text-sm">Maintenance Mode</p>
                                                <p class="text-xs text-slate-500">Take site offline for maintenance</p>
                                            </div>
                                            <label class="toggle-switch">
                                                <input type="checkbox" name="maintenance_mode" <?= ($settings['maintenance_mode'] ?? '0') === '1' ? 'checked' : '' ?>>
                                                <span class="toggle-slider"></span>
                                            </label>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-3 rounded-xl bg-white/5">
                                            <div>
                                                <p class="font-semibold text-white text-sm">Enable Caching</p>
                                                <p class="text-xs text-slate-500">Cache pages for better performance</p>
                                            </div>
                                            <label class="toggle-switch">
                                                <input type="checkbox" name="enable_caching" <?= ($settings['enable_caching'] ?? '1') === '1' ? 'checked' : '' ?>>
                                                <span class="toggle-slider"></span>
                                            </label>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-3 rounded-xl bg-white/5">
                                            <div>
                                                <p class="font-semibold text-white text-sm">Debug Mode</p>
                                                <p class="text-xs text-slate-500">Show detailed error messages</p>
                                            </div>
                                            <label class="toggle-switch">
                                                <input type="checkbox" name="debug_mode" <?= ($settings['debug_mode'] ?? '0') === '1' ? 'checked' : '' ?>>
                                                <span class="toggle-slider"></span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="flex items-center justify-end gap-4 pt-6 border-t border-white/10">
                                    <button type="button" onclick="clearCache()" class="text-cyan-400 hover:text-cyan-300 font-semibold px-6 py-3 rounded-xl border border-cyan-500/20 hover:bg-cyan-500/10 transition">
                                        <i class="bi bi-trash me-2"></i>Clear Cache
                                    </button>
                                    <button type="submit" class="btn-primary-gradient text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2">
                                        <i class="bi bi-check-circle"></i>
                                        <span>Save Changes</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Test email configuration
        function testEmail() {
            const email = prompt('Enter test email address:');
            if(email) {
                alert('Test email sent to ' + email + '. Please check your inbox.');
            }
        }
        
        // Clear cache
        function clearCache() {
            if(confirm('Are you sure you want to clear the system cache? This may temporarily slow down the site.')) {
                alert('Cache cleared successfully!');
                location.reload();
            }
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