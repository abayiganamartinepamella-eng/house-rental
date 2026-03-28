<?php
session_start();
include("../config/db.php");

$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ? AND role = 'manager'");
    if($stmt){
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        
        if($user && password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = 'manager';
            $_SESSION['name'] = $user['name'];
            header("Location: ../manager/dashboard.php");
            exit;
        } else {
            $error = "Invalid manager credentials.";
        }
        mysqli_stmt_close($stmt);
    } else {
        $error = "Database connection error.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Login | RentalHouse</title>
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
        .admin-link {
            background: linear-gradient(135deg, rgba(30, 64, 175, 0.1) 0%, rgba(30, 58, 138, 0.1) 100%);
            border: 2px dashed rgba(30, 64, 175, 0.3);
            transition: all 0.3s ease;
        }
        .admin-link:hover { border-color: rgba(30, 64, 175, 0.5); }
        .animate-fade-in { animation: fadeIn 0.6s ease-out; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-md animate-fade-in">
        <div class="glass-card rounded-3xl overflow-hidden">
            <div class="manager-badge px-8 py-8 text-center">
                <div class="w-16 h-16 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="bi bi-person-badge text-white text-3xl"></i>
                </div>
                <h2 class="text-2xl font-extrabold text-white">Manager Login</h2>
                <p class="text-emerald-100 text-sm mt-2">Access manager dashboard</p>
            </div>
            
            <div class="p-8">
                <?php if($error): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 flex items-center gap-3">
                    <i class="bi bi-exclamation-circle-fill text-lg"></i>
                    <span class="text-sm font-medium"><?= htmlspecialchars($error) ?></span>
                </div>
                <?php endif; ?>
                
                <form method="POST" class="space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            <i class="bi bi-person me-2 text-emerald-700"></i>Username
                        </label>
                        <input type="text" name="username" class="input-field w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none bg-slate-50" placeholder="Enter manager username" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            <i class="bi bi-lock me-2 text-emerald-700"></i>Password
                        </label>
                        <input type="password" name="password" class="input-field w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none bg-slate-50" placeholder="Enter manager password" required>
                    </div>
                    
                    <button type="submit" class="btn-primary-gradient w-full text-white font-semibold py-3.5 rounded-xl shadow-lg flex items-center justify-center gap-2">
                        <i class="bi bi-box-arrow-in-right"></i> Sign In as Manager
                    </button>
                </form>
                
                <div class="mt-6 admin-link rounded-xl p-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-600 to-blue-800 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-shield-lock text-white text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <p class="font-semibold text-blue-800 text-sm">Admin Access</p>
                            <p class="text-xs text-blue-600">Admin login only</p>
                        </div>
                        <a href="login.php" class="bg-gradient-to-r from-blue-600 to-blue-800 text-white font-semibold px-4 py-2 rounded-lg text-sm flex items-center gap-2">
                            <i class="bi bi-box-arrow-in-right"></i>
                            <span>Login</span>
                        </a>
                    </div>
                </div>
                
                <div class="mt-6 text-center">
                    <p class="text-slate-600 text-sm mb-3">Don't have a manager account?</p>
                    <a href="register.php" class="text-emerald-700 font-semibold hover:text-emerald-800 transition flex items-center justify-center gap-2">
                        <i class="bi bi-person-plus"></i> Register as Manager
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