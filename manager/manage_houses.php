
<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'manager'){
    header("Location: ../auth/login.php");
    exit;
}

$manager_name = $_SESSION['name'] ?? 'Manager';
$error = '';
$success = '';

// Handle delete action
if(isset($_GET['delete']) && is_numeric($_GET['delete'])){
    $delete_id = (int)$_GET['delete'];
    
    // Get image filename before deleting
    $img_result = mysqli_query($conn, "SELECT image FROM houses WHERE id = $delete_id");
    $img_row = mysqli_fetch_assoc($img_result);
    
    if(mysqli_query($conn, "DELETE FROM houses WHERE id = $delete_id")){
        // Delete image file
        if($img_row && file_exists("../uploads/houses/" . $img_row['image'])){
            unlink("../uploads/houses/" . $img_row['image']);
        }
        
        // Log activity
        $activity = "Manager ($manager_name) deleted property ID: $delete_id";
        mysqli_query($conn, "INSERT INTO activities (activity) VALUES ('$activity')");
        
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
        $activity = "Manager ($manager_name) changed property $toggle_id status to $new_status";
        mysqli_query($conn, "INSERT INTO activities (activity) VALUES ('$activity')");
        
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Properties | Manager Dashboard</title>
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
        
        .property-card {
            transition: all 0.3s ease;
        }
        
        .property-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }
        
        .property-image {
            transition: transform 0.5s ease;
        }
        
        .property-card:hover .property-image {
            transform: scale(1.05);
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
        
        .btn-danger-gradient {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            transition: all 0.3s ease;
        }
        
        .btn-danger-gradient:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(239, 68, 68, 0.4);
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
        
        .status-available {
            background: #dcfce7;
            color: #166534;
        }
        
        .status-rented {
            background: #fee2e2;
            color: #991b1b;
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
        
        .modal-overlay {
            background: rgba(0, 0, 0, 0.75);
            backdrop-filter: blur(4px);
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
            background-color: #e2e8f0;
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
            <a href="manage_houses.php" class="nav-link-hover text-sm font-semibold text-amber-600">Properties</a>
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
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg floating">
                            <i class="bi bi-building text-white text-2xl"></i>
                        </div>
                        <div>
                            <h2 class="text-3xl font-extrabold text-white">Manage Properties</h2>
                            <p class="text-slate-300 text-sm">View, edit, and manage all rental properties</p>
                        </div>
                    </div>
                    <a href="add_house.php" class="btn-success-gradient text-white font-semibold px-5 py-3 rounded-xl shadow-lg flex items-center gap-2 w-fit">
                        <i class="bi bi-plus-circle"></i>
                        <span>Add New Property</span>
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
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                <div class="glass-card rounded-2xl p-4">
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
                <div class="glass-card rounded-2xl p-4">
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
                <div class="glass-card rounded-2xl p-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                            <i class="bi bi-house-lock text-red-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-2xl font-extrabold text-slate-800"><?= $rented_houses ?></p>
                            <p class="text-xs text-slate-500">Rented</p>
                        </div>
                    </div>
                </div>
                <div class="glass-card rounded-2xl p-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center">
                            <i class="bi bi-graph-up text-amber-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-2xl font-extrabold text-slate-800"><?= $total_houses > 0 ? round(($rented_houses / $total_houses) * 100) : 0 ?>%</p>
                            <p class="text-xs text-slate-500">Occupancy Rate</p>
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
                            placeholder="Search by property name or location..."
                            value="<?= htmlspecialchars($search) ?>"
                        >
                    </div>
                    <select name="status" class="search-input px-4 py-3 border border-slate-200 rounded-xl focus:outline-none bg-white">
                        <option value="">All Status</option>
                        <option value="available" <?= $status_filter === 'available' ? 'selected' : '' ?>>Available</option>
                        <option value="rented" <?= $status_filter === 'rented' ? 'selected' : '' ?>>Rented</option>
                    </select>
                    <select name="sort" class="search-input px-4 py-3 border border-slate-200 rounded-xl focus:outline-none bg-white">
                        <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest First</option>
                        <option value="oldest" <?= $sort === 'oldest' ? 'selected' : '' ?>>Oldest First</option>
                        <option value="price_low" <?= $sort === 'price_low' ? 'selected' : '' ?>>Price: Low to High</option>
                        <option value="price_high" <?= $sort === 'price_high' ? 'selected' : '' ?>>Price: High to Low</option>
                    </select>
                    <button type="submit" class="btn-primary-gradient text-white font-semibold px-6 py-3 rounded-xl flex items-center gap-2">
                        <i class="bi bi-funnel"></i>
                        <span class="hidden sm:inline">Filter</span>
                    </button>
                    <a href="manage_houses.php" class="btn-outline-secondary text-slate-600 font-semibold px-6 py-3 rounded-xl flex items-center gap-2">
                        <i class="bi bi-x-circle"></i>
                        <span class="hidden sm:inline">Clear</span>
                    </a>
                </form>
                
                <!-- Results Count -->
                <div class="flex items-center justify-between mt-4 pt-4 border-t border-slate-200">
                    <p class="text-slate-600 text-sm">
                        Showing <span class="font-semibold text-slate-800"><?= $total_properties ?></span> property/properties
                    </p>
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
                        <h3 class="font-bold text-lg text-slate-800 mb-2 truncate"><?= htmlspecialchars($house['title']) ?></h3>
                        <p class="text-slate-500 text-sm mb-4 flex items-center gap-2">
                            <i class="bi bi-geo-alt-fill text-blue-500"></i>
                            <span><?= htmlspecialchars($house['location']) ?></span>
                        </p>
                        
                        <!-- Property ID -->
                        <p class="text-xs text-slate-400 mb-4">
                            <i class="bi bi-hash"></i>
                            Property ID: #<?= str_pad($house['id'], 6, '0', STR_PAD_LEFT) ?>
                        </p>
                        
                        <!-- Status Toggle -->
                        <div class="flex items-center justify-between mb-4 pb-4 border-b border-slate-200">
                            <span class="text-sm font-semibold text-slate-700">Status</span>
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
            <div class="glass-card rounded-3xl overflow-hidden text-center py-16">
                <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6 floating">
                    <i class="bi bi-building text-5xl text-slate-300"></i>
                </div>
                <h3 class="text-2xl font-extrabold text-slate-800 mb-2">No Properties Found</h3>
                <p class="text-slate-500 mb-6 max-w-md mx-auto">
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
                    <a href="manage_houses.php" class="btn-outline-secondary text-slate-600 font-semibold px-6 py-3 rounded-xl flex items-center gap-2">
                        <i class="bi bi-x-circle"></i> Clear Filters
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Quick Actions -->
            <div class="flex flex-wrap gap-4 mt-8 justify-center">
                <a href="dashboard.php" class="glass-card text-slate-600 font-semibold px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-white/50 transition">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="add_house.php" class="glass-card text-slate-600 font-semibold px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-white/50 transition">
                    <i class="bi bi-house-add"></i> Add Property
                </a>
                <a href="approve_bookings.php" class="glass-card text-slate-600 font-semibold px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-white/50 transition">
                    <i class="bi bi-check2-circle"></i> Approve Bookings
                </a>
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
                <h3 class="text-xl font-extrabold text-white">Delete Property</h3>
                <p class="text-red-100 text-sm mt-2">This action cannot be undone</p>
            </div>
            
            <div class="p-6">
                <p class="text-slate-600 mb-6">
                    Are you sure you want to delete <strong id="deletePropertyName" class="text-slate-800"></strong>? This will permanently remove the property and all associated data.
                </p>
                
                <div class="flex gap-3">
                    <a id="confirmDeleteBtn" href="#" class="btn-danger-gradient flex-1 text-white font-semibold py-3 rounded-xl flex items-center justify-center gap-2">
                        <i class="bi bi-trash"></i>
                        Delete
                    </a>
                    <button onclick="closeDeleteModal()" class="btn-outline-secondary flex-1 text-slate-600 font-semibold py-3 rounded-xl flex items-center justify-center gap-2">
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
    </script>
</body>
</html>
