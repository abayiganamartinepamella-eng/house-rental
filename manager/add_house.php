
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

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = trim(mysqli_real_escape_string($conn, $_POST['title']));
    $location = trim(mysqli_real_escape_string($conn, $_POST['location']));
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    
    // Validation
    if(empty($title) || empty($location) || empty($price)){
        $error = "Please fill in all required fields.";
    } elseif(!is_numeric($price) || $price <= 0){
        $error = "Please enter a valid price.";
    } else {
        // Handle image upload
        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
        $max_size = 5 * 1024 * 1024; // 5MB
        
        if(isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK){
            $image_type = $_FILES['image']['type'];
            $image_size = $_FILES['image']['size'];
            
            if(!in_array($image_type, $allowed_types)){
                $error = "Invalid file type. Please upload JPG, PNG, or WebP images.";
            } elseif($image_size > $max_size){
                $error = "File size too large. Maximum 5MB allowed.";
            } else {
                // Generate unique filename
                $image_ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $image_name = 'house_' . time() . '_' . uniqid() . '.' . $image_ext;
                $target = "../uploads/houses/" . $image_name;
                
                // Create directory if not exists
                if(!file_exists("../uploads/houses")){
                    mkdir("../uploads/houses", 0777, true);
                }
                
                if(move_uploaded_file($_FILES['image']['tmp_name'], $target)){
                    // Insert house using MySQLi
                    $insert_stmt = mysqli_prepare($conn, "INSERT INTO houses (title, location, price, image, status) VALUES (?, ?, ?, ?, 'available')");
                    mysqli_stmt_bind_param($insert_stmt, "ssis", $title, $location, $price, $image_name);
                    
                    if(mysqli_stmt_execute($insert_stmt)){
                        $house_id = mysqli_insert_id($conn);
                        mysqli_stmt_close($insert_stmt);
                        
                        // Log activity
                        $activity = "Manager ($manager_name) added house: $title (ID: $house_id)";
                        $log_stmt = mysqli_prepare($conn, "INSERT INTO activities (activity) VALUES (?)");
                        mysqli_stmt_bind_param($log_stmt, "s", $activity);
                        mysqli_stmt_execute($log_stmt);
                        mysqli_stmt_close($log_stmt);
                        
                        $success = "Property added successfully!";
                    } else {
                        $error = "Database error: " . mysqli_error($conn);
                        mysqli_stmt_close($insert_stmt);
                        // Delete uploaded file if insert failed
                        unlink($target);
                    }
                } else {
                    $error = "Failed to upload image. Check folder permissions.";
                }
            }
        } else {
            $error = "Please select an image to upload.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Property | Manager Dashboard</title>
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
        
        .input-field {
            transition: all 0.3s ease;
        }
        
        .input-field:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
        }
        
        .input-field.error {
            border-color: #ef4444;
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
        }
        
        .input-field.success {
            border-color: #22c55e;
            box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.1);
        }
        
        .btn-primary-gradient {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            transition: all 0.3s ease;
        }
        
        .btn-primary-gradient:hover {
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(245, 158, 11, 0.4);
        }
        
        .btn-outline-secondary {
            border: 2px solid #e2e8f0;
            transition: all 0.3s ease;
        }
        
        .btn-outline-secondary:hover {
            border-color: #f59e0b;
            color: #f59e0b;
            background: rgba(245, 158, 11, 0.05);
        }
        
        .upload-area {
            border: 2px dashed #e2e8f0;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .upload-area:hover,
        .upload-area.dragover {
            border-color: #f59e0b;
            background: rgba(245, 158, 11, 0.05);
        }
        
        .upload-area.has-image {
            border-style: solid;
            border-color: #22c55e;
            background: rgba(34, 197, 94, 0.05);
        }
        
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        
        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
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
        
        .error-message {
            color: #ef4444;
            font-size: 0.75rem;
            margin-top: 0.25rem;
            display: none;
        }
        
        .error-message.show {
            display: block;
        }
        
        .image-preview {
            max-width: 100%;
            max-height: 300px;
            border-radius: 12px;
            display: none;
        }
        
        .image-preview.show {
            display: block;
        }
        
        .step-indicator {
            position: relative;
        }
        
        .step-indicator::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 2px;
            background: #e2e8f0;
            z-index: 0;
        }
        
        .step-indicator .step {
            position: relative;
            z-index: 1;
        }
        
        .step-active {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
        }
        
        .step-completed {
            background: #22c55e;
            color: white;
        }
        
        .step-inactive {
            background: #e2e8f0;
            color: #94a3b8;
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
        
        .spinner {
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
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
        <div class="max-w-5xl mx-auto animate-fade-in">
            <!-- Page Header -->
            <div class="mb-8">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center shadow-lg floating">
                        <i class="bi bi-house-add text-white text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-3xl font-extrabold text-white">Add New Property</h2>
                        <p class="text-slate-300 text-sm">List a new rental property in the system</p>
                    </div>
                </div>
            </div>

            <!-- Alerts -->
            <?php if($success): ?>
            <div class="alert-success rounded-xl p-4 mb-6 flex items-center gap-3 animate-fade-in">
                <i class="bi bi-check-circle-fill text-xl"></i>
                <div>
                    <p class="font-semibold"><?= htmlspecialchars($success) ?></p>
                    <a href="manage_houses.php" class="text-sm underline">View all properties</a>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if($error): ?>
            <div class="alert-error rounded-xl p-4 mb-6 flex items-center gap-3 animate-fade-in">
                <i class="bi bi-exclamation-circle-fill text-xl"></i>
                <span class="font-semibold"><?= htmlspecialchars($error) ?></span>
            </div>
            <?php endif; ?>

            <!-- Form Card -->
            <div class="glass-card rounded-3xl overflow-hidden">
                <!-- Form Header -->
                <div class="bg-gradient-to-r from-slate-800 to-slate-900 px-8 py-6">
                    <h3 class="text-xl font-bold text-white flex items-center gap-2">
                        <i class="bi bi-file-earmark-plus text-amber-500"></i>
                        Property Information
                    </h3>
                    <p class="text-slate-400 text-sm mt-1">Fill in the details below to add a new property</p>
                </div>
                
                <!-- Form Content -->
                <div class="p-8">
                    <form method="POST" enctype="multipart/form-data" id="addHouseForm" class="space-y-6" novalidate>
                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                            <!-- Left Column - Main Info -->
                            <div class="lg:col-span-2 space-y-6">
                                <!-- Property Title -->
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                                        <i class="bi bi-card-heading text-amber-600 me-2"></i>
                                        Property Title <span class="text-red-500">*</span>
                                    </label>
                                    <input 
                                        type="text" 
                                        name="title" 
                                        id="title"
                                        class="input-field w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none bg-slate-50"
                                        placeholder="e.g., Modern 3-Bedroom Apartment in Kigali"
                                        required
                                    >
                                    <p class="error-message" id="titleError">Please enter a property title (at least 5 characters)</p>
                                </div>
                                
                                <!-- Location -->
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                                        <i class="bi bi-geo-alt text-amber-600 me-2"></i>
                                        Location <span class="text-red-500">*</span>
                                    </label>
                                    <input 
                                        type="text" 
                                        name="location" 
                                        id="location"
                                        class="input-field w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none bg-slate-50"
                                        placeholder="e.g., Kigali, Nyarugenge"
                                        required
                                    >
                                    <p class="error-message" id="locationError">Please enter a location</p>
                                </div>
                                
                                <!-- Price -->
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                                        <i class="bi bi-currency-dollar text-amber-600 me-2"></i>
                                        Monthly Rent (RWF) <span class="text-red-500">*</span>
                                    </label>
                                    <input 
                                        type="number" 
                                        name="price" 
                                        id="price"
                                        class="input-field w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none bg-slate-50"
                                        placeholder="e.g., 150000"
                                        required
                                        min="1"
                                    >
                                    <p class="error-message" id="priceError">Please enter a valid price (greater than 0)</p>
                                </div>
                            </div>
                            
                            <!-- Right Column - Image Upload -->
                            <div class="space-y-6">
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                                        <i class="bi bi-image text-amber-600 me-2"></i>
                                        Property Image <span class="text-red-500">*</span>
                                    </label>
                                    
                                    <!-- Upload Area -->
                                    <div class="upload-area rounded-2xl p-6 text-center" id="uploadArea">
                                        <input type="file" name="image" id="image" accept="image/*" class="hidden" required>
                                        
                                        <div id="uploadPlaceholder">
                                            <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                                <i class="bi bi-cloud-upload text-amber-600 text-3xl"></i>
                                            </div>
                                            <p class="font-semibold text-slate-700 mb-2">Click or Drag to Upload</p>
                                            <p class="text-xs text-slate-500">JPG, PNG, WebP (Max 5MB)</p>
                                        </div>
                                        
                                        <!-- Image Preview -->
                                        <div id="imagePreviewContainer" class="hidden">
                                            <img id="imagePreview" class="image-preview mx-auto mb-4" alt="Preview">
                                            <button type="button" id="removeImage" class="text-red-500 text-sm font-semibold hover:text-red-700 flex items-center gap-1 mx-auto">
                                                <i class="bi bi-trash"></i> Remove Image
                                            </button>
                                        </div>
                                    </div>
                                    <p class="error-message" id="imageError">Please upload a property image</p>
                                </div>
                                
                                <!-- Upload Guidelines -->
                                <div class="bg-amber-50 rounded-xl p-4 border border-amber-200">
                                    <p class="text-sm font-semibold text-amber-800 mb-2 flex items-center gap-2">
                                        <i class="bi bi-lightbulb"></i>
                                        Image Guidelines
                                    </p>
                                    <ul class="text-xs text-amber-700 space-y-1">
                                        <li>• Use high-quality, well-lit photos</li>
                                        <li>• Show the property's best features</li>
                                        <li>• Recommended size: 1200x800 pixels</li>
                                        <li>• Maximum file size: 5MB</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Form Actions -->
                        <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-slate-200">
                            <button 
                                type="submit" 
                                id="submitBtn"
                                class="btn-primary-gradient flex-1 text-white font-semibold py-4 rounded-xl shadow-lg flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                <i class="bi bi-plus-circle"></i>
                                <span>Add Property</span>
                            </button>
                            <a href="manage_houses.php" class="btn-outline-secondary flex-1 text-slate-600 font-semibold py-4 rounded-xl flex items-center justify-center gap-2">
                                <i class="bi bi-x-circle"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
                
                <!-- Footer -->
                <div class="bg-slate-50 px-8 py-4 border-t border-slate-200">
                    <div class="flex items-center justify-between text-xs text-slate-500">
                        <span>
                            <i class="bi bi-info-circle text-amber-500 me-1"></i>
                            All fields marked with <span class="text-red-500">*</span> are required
                        </span>
                        <a href="dashboard.php" class="text-amber-600 hover:text-amber-800 transition flex items-center gap-1">
                            <i class="bi bi-arrow-left"></i> Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Form validation
        const form = document.getElementById('addHouseForm');
        const titleInput = document.getElementById('title');
        const locationInput = document.getElementById('location');
        const priceInput = document.getElementById('price');
        const imageInput = document.getElementById('image');
        const submitBtn = document.getElementById('submitBtn');
        
        // Upload area elements
        const uploadArea = document.getElementById('uploadArea');
        const uploadPlaceholder = document.getElementById('uploadPlaceholder');
        const imagePreviewContainer = document.getElementById('imagePreviewContainer');
        const imagePreview = document.getElementById('imagePreview');
        const removeImageBtn = document.getElementById('removeImage');
        
        // Validation functions
        function validateTitle() {
            return titleInput.value.trim().length >= 5;
        }
        
        function validateLocation() {
            return locationInput.value.trim().length >= 3;
        }
        
        function validatePrice() {
            return priceInput.value && parseInt(priceInput.value) > 0;
        }
        
        function validateImage() {
            return imageInput.files && imageInput.files.length > 0;
        }
        
        // Show/hide error
        function showError(input, errorId, show) {
            const errorElement = document.getElementById(errorId);
            if(show) {
                input.classList.add('error');
                input.classList.remove('success');
                errorElement.classList.add('show');
            } else {
                input.classList.remove('error');
                input.classList.add('success');
                errorElement.classList.remove('show');
            }
        }
        
        // Real-time validation
        titleInput.addEventListener('blur', () => {
            showError(titleInput, 'titleError', !validateTitle());
        });
        
        locationInput.addEventListener('blur', () => {
            showError(locationInput, 'locationError', !validateLocation());
        });
        
        priceInput.addEventListener('blur', () => {
            showError(priceInput, 'priceError', !validatePrice());
        });
        
        // Clear error on input
        [titleInput, locationInput, priceInput].forEach(input => {
            input.addEventListener('input', () => {
                input.classList.remove('error', 'success');
            });
        });
        
        // Image upload handling
        uploadArea.addEventListener('click', () => {
            imageInput.click();
        });
        
        imageInput.addEventListener('change', handleImageSelect);
        
        // Drag and drop
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });
        
        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('dragover');
        });
        
        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            const files = e.dataTransfer.files;
            if(files.length > 0) {
                imageInput.files = files;
                handleImageSelect();
            }
        });
        
        function handleImageSelect() {
            const file = imageInput.files[0];
            if(file) {
                // Validate file type
                const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
                if(!allowedTypes.includes(file.type)) {
                    showError(imageInput, 'imageError', true);
                    return;
                }
                
                // Validate file size (5MB)
                if(file.size > 5 * 1024 * 1024) {
                    document.getElementById('imageError').textContent = 'File size too large. Maximum 5MB allowed.';
                    showError(imageInput, 'imageError', true);
                    return;
                }
                
                // Show preview
                const reader = new FileReader();
                reader.onload = (e) => {
                    imagePreview.src = e.target.result;
                    uploadPlaceholder.classList.add('hidden');
                    imagePreviewContainer.classList.remove('hidden');
                    uploadArea.classList.add('has-image');
                    showError(imageInput, 'imageError', false);
                };
                reader.readAsDataURL(file);
            }
        }
        
        // Remove image
        removeImageBtn.addEventListener('click', () => {
            imageInput.value = '';
            uploadPlaceholder.classList.remove('hidden');
            imagePreviewContainer.classList.add('hidden');
            uploadArea.classList.remove('has-image');
        });
        
        // Form submission
        form.addEventListener('submit', (e) => {
            let isValid = true;
            
            if(!validateTitle()) {
                showError(titleInput, 'titleError', true);
                isValid = false;
            }
            
            if(!validateLocation()) {
                showError(locationInput, 'locationError', true);
                isValid = false;
            }
            
            if(!validatePrice()) {
                showError(priceInput, 'priceError', true);
                isValid = false;
            }
            
            if(!validateImage()) {
                showError(imageInput, 'imageError', true);
                isValid = false;
            }
            
            if(!isValid) {
                e.preventDefault();
                const firstError = form.querySelector('.error');
                if(firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstError.focus();
                }
            } else {
                // Show loading state
                submitBtn.innerHTML = `
                    <i class="bi bi-hourglass-split spinner"></i>
                    <span>Adding Property...</span>
                `;
                submitBtn.disabled = true;
            }
        });
    </script>
</body>
</html>
