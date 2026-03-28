<?php
session_start();
include("../config/db.php");

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'manager';
    
    if(empty($name) || empty($username) || empty($email) || empty($_POST['password'])){
        $error = "Please fill in all required fields.";
    } else {
        $check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username' OR email = '$email'");
        if(mysqli_num_rows($check) > 0){
            $error = "Username or email already exists.";
        } else {
            if(mysqli_query($conn, "INSERT INTO users (name, username, email, password, role) VALUES ('$name', '$username', '$email', '$password', '$role')")){
                $success = "Manager account created successfully! Please login.";
            } else {
                $error = "Failed to create account: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Registration | RentalHouse</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://fontsource.org/files/inter/400.css">
    <link rel="stylesheet" href="https://fontsource.org/files/inter/500.css">
    <link rel="stylesheet" href="https://fontsource.org/files/inter/600.css">
    <link rel="stylesheet" href="https://fontsource.org/files/inter/700.css">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        .input-field { transition: all 0.3s ease; }
        .input-field:focus {
            border-color: #059669;
            box-shadow: 0 0 0 4px rgba(5, 150, 105, 0.1);
        }
        .btn-primary-gradient {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            transition: all 0.3s ease;
        }
        .btn-primary-gradient:hover {
            background: linear-gradient(135deg, #047857 0%, #065f46 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(5, 150, 105, 0.4);
        }
        .manager-badge {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
        }
        .animate-fade-in { animation: fadeIn 0.6s ease-out; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-lg animate-fade-in">
        <div class="glass-card rounded-3xl overflow-hidden">
            <div class="manager-badge px-8 py-8 text-center">
                <div class="w-16 h-16 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="bi bi-person-plus-fill text-white text-3xl"></i>
                </div>
                <h2 class="text-2xl font-extrabold text-white">Manager Registration</h2>
                <p class="text-emerald-100 text-sm mt-2">Create manager account</p>
            </div>
            
            <div class="p-8">
                <?php if($error): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 flex items-center gap-3">
                    <i class="bi bi-exclamation-circle-fill text-lg"></i>
                    <span class="text-sm font-medium"><?= htmlspecialchars($error) ?></span>
                </div>
                <?php endif; ?>
                
                <?php if($success): ?>
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 flex items-center gap-3">
                    <i class="bi bi-check-circle-fill text-lg"></i>
                    <span class="text-sm font-medium"><?= htmlspecialchars($success) ?></span>
                </div>
                <?php endif; ?>
                
                <form method="POST" class="space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            <i class="bi bi-person me-2 text-emerald-700"></i>Full Name
                        </label>
                        <input type="text" name="name" class="input-field w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none bg-slate-50" placeholder="Enter full name" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            <i class="bi bi-at me-2 text-emerald-700"></i>Username
                        </label>
                        <input type="text" name="username" class="input-field w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none bg-slate-50" placeholder="Choose username" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            <i class="bi bi-envelope me-2 text-emerald-700"></i>Email
                        </label>
                        <input type="email" name="email" class="input-field w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none bg-slate-50" placeholder="Enter email" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            <i class="bi bi-lock me-2 text-emerald-700"></i>Password
                        </label>
                        <input type="password" name="password" class="input-field w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none bg-slate-50" placeholder="Create password" required>
                    </div>
                    
                    <input type="hidden" name="role" value="manager">
                    
                    <div class="bg-emerald-50 border-2 border-emerald-200 rounded-xl p-4 text-center">
                        <i class="bi bi-person-badge text-3xl text-emerald-700 mb-2"></i>
                        <div class="text-sm font-bold text-emerald-900">Manager Account</div>
                        <p class="text-xs text-emerald-700 mt-1">Property management access</p>
                    </div>
                    
                    <button type="submit" class="btn-primary-gradient w-full text-white font-semibold py-3.5 rounded-xl shadow-lg flex items-center justify-center gap-2">
                        <i class="bi bi-person-plus"></i> Create Manager Account
                    </button>
                </form>
                
                <div class="flex items-center gap-4 my-6">
                    <div class="flex-1 h-px bg-slate-200"></div>
                    <span class="text-slate-400 text-sm">OR</span>
                    <div class="flex-1 h-px bg-slate-200"></div>
                </div>
                
                <div class="text-center">
                    <a href="manager_login.php" class="text-emerald-700 font-semibold hover:text-emerald-800 transition flex items-center justify-center gap-2">
                        <i class="bi bi-box-arrow-in-right"></i> Already have an account? Login
                    </a>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-6">
            <a href="../index.php" class="text-white/70 hover:text-white transition text-sm flex items-center justify-center gap-2">
                <i class="bi bi-house"></i> Return to Homepage
            </a>
        </div>
    </div>
</body>
</html>