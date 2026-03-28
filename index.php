<?php
include("config/db.php");
include("includes/header.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Your Dream Home | RentalHouse</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Fontsource Inter -->
    <link rel="stylesheet" href="https://fontsource.org/files/inter/400.css">
    <link rel="stylesheet" href="https://fontsource.org/files/inter/500.css">
    <link rel="stylesheet" href="https://fontsource.org/files/inter/600.css">
    <link rel="stylesheet" href="https://fontsource.org/files/inter/700.css">

    <style>
        :root {
            /* Modern Professional Color Palette */
            --primary-color: #1e3a5f;
            --primary-light: #2c5282;
            --primary-dark: #1a365d;
            
            --accent-color: #059669;
            --accent-light: #10b981;
            --accent-dark: #047857;
            
            --secondary-color: #7c3aed;
            --secondary-light: #8b5cf6;
            
            --text-dark: #1a202c;
            --text-light: #f7fafc;
            --text-muted: #718096;
            
            --glass-bg: rgba(255, 255, 255, 0.98);
            --glass-nav: rgba(255, 255, 255, 0.95);
            
            --shadow-sm: 0 2px 8px rgba(0,0,0,0.08);
            --shadow-md: 0 8px 24px rgba(0,0,0,0.12);
            --shadow-lg: 0 15px 35px rgba(0,0,0,0.15);
            --shadow-xl: 0 20px 50px rgba(0,0,0,0.2);
            
            --gradient-primary: linear-gradient(135deg, #1e3a5f 0%, #2c5282 100%);
            --gradient-accent: linear-gradient(135deg, #059669 0%, #10b981 100%);
            --gradient-hero: linear-gradient(135deg, #1e3a5f 0%, #7c3aed 50%, #059669 100%);
            --gradient-ai: linear-gradient(135deg, #7c3aed 0%, #059669 100%);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: url('https://image.qwenlm.ai/public_source/b6dfccd5-f523-4bbd-9c4f-1cb33b71a1eb/18fe17dc1-a03c-4700-8b0e-7c9082d1ed63.png') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            color: var(--text-dark);
            position: relative;
        }

        /* Enhanced Dark Overlay */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(30, 58, 95, 0.85) 0%, rgba(124, 58, 237, 0.75) 50%, rgba(5, 150, 105, 0.85) 100%);
            z-index: -1;
            backdrop-filter: blur(5px);
        }

        /* Professional Navbar */
        .navbar-professional {
            background: var(--glass-nav);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
            padding: 1rem 0;
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-weight: 800;
            background: var(--gradient-hero);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
        }

        .nav-link {
            color: var(--text-dark) !important;
            font-weight: 600;
            margin: 0 0.5rem;
            position: relative;
            transition: all 0.3s ease;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 3px;
            bottom: -5px;
            left: 0;
            background: var(--gradient-accent);
            transition: width 0.3s ease;
            border-radius: 2px;
        }

        .nav-link:hover {
            color: var(--accent-color) !important;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .btn-nav-login {
            background: var(--gradient-primary);
            color: white !important;
            border-radius: 50px;
            padding: 0.6rem 1.8rem;
            font-weight: 700;
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 4px 15px rgba(30, 58, 95, 0.3);
        }

        .btn-nav-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(30, 58, 95, 0.4);
            color: white !important;
        }

        /* Main Content Container */
        .main-container {
            padding-top: 3rem;
            padding-bottom: 5rem;
        }

        .section-title {
            color: white;
            font-weight: 800;
            margin-bottom: 1rem;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
            font-size: 3rem;
        }

        .section-subtitle {
            color: rgba(255,255,255,0.9);
            margin-bottom: 3rem;
            font-weight: 400;
            font-size: 1.2rem;
        }

        /* AI Assistant Button */
        .ai-assistant-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--gradient-ai);
            color: white;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 8px 30px rgba(124, 58, 237, 0.4);
            transition: all 0.3s ease;
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: pulse 2s ease-in-out infinite;
        }

        .ai-assistant-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(124, 58, 237, 0.6);
            color: white;
        }

        .ai-assistant-btn i {
            font-size: 1.5rem;
            animation: bounce 1s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% {
                box-shadow: 0 8px 30px rgba(124, 58, 237, 0.4);
            }
            50% {
                box-shadow: 0 8px 40px rgba(124, 58, 237, 0.6);
            }
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        /* AI Assistant Badge in Navbar */
        .nav-ai-badge {
            background: var(--gradient-ai);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            margin-left: 0.5rem;
            animation: glow 2s ease-in-out infinite;
        }

        @keyframes glow {
            0%, 100% {
                box-shadow: 0 0 5px rgba(124, 58, 237, 0.5);
            }
            50% {
                box-shadow: 0 0 15px rgba(124, 58, 237, 0.8);
            }
        }

        /* Card Design */
        .property-card {
            background: var(--glass-bg);
            border: none;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            height: 100%;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow-md);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .property-card:hover {
            transform: translateY(-12px);
            box-shadow: var(--shadow-xl);
            border-color: rgba(5, 150, 105, 0.3);
        }

        .card-img-wrapper {
            position: relative;
            height: 260px;
            overflow: hidden;
        }

        .card-img-top {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .property-card:hover .card-img-top {
            transform: scale(1.1);
        }

        .badge-status {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--gradient-accent);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            backdrop-filter: blur(4px);
            box-shadow: 0 4px 15px rgba(5, 150, 105, 0.4);
        }

        .card-body {
            padding: 1.75rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .card-title {
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 0.75rem;
            font-size: 1.35rem;
            line-height: 1.4;
        }

        .card-location {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .card-location i {
            color: var(--secondary-color);
        }

        .card-price {
            font-size: 1.75rem;
            font-weight: 800;
            background: var(--gradient-accent);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1.5rem;
        }

        .card-price span {
            font-size: 0.9rem;
            color: var(--text-muted);
            font-weight: 500;
            -webkit-text-fill-color: var(--text-muted);
        }

        .btn-book {
            margin-top: auto;
            background: var(--gradient-primary);
            border: none;
            color: white;
            padding: 1rem;
            border-radius: 12px;
            font-weight: 700;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(30, 58, 95, 0.3);
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-book:hover {
            background: var(--gradient-accent);
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(5, 150, 105, 0.4);
            color: white;
        }

        /* Ripple Effect */
        .btn-book::after {
            content: "";
            position: absolute;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            width: 100px;
            height: 100px;
            transform: scale(0);
            opacity: 0;
            pointer-events: none;
            animation: ripple 0.6s linear;
        }

        .btn-book:active::after {
            transform: scale(1);
            opacity: 1;
            transition: 0s;
        }

        @keyframes ripple {
            to {
                transform: scale(2.5);
                opacity: 0;
            }
        }

        /* Footer */
        footer {
            background: rgba(30, 58, 95, 0.95);
            backdrop-filter: blur(10px);
            color: white;
            padding: 3rem 0;
            margin-top: 4rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .section-title {
                font-size: 2rem;
            }
            
            .card-img-wrapper {
                height: 200px;
            }

            .ai-assistant-btn {
                bottom: 20px;
                right: 20px;
                padding: 0.75rem 1.5rem;
                font-size: 0.9rem;
            }

            .ai-assistant-btn span {
                display: none;
            }
        }

        /* Animation */
        @keyframes fadeInUp {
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
            animation: fadeInUp 0.6s ease-out;
        }
    </style>
</head>
<body>

    <!-- Professional Navbar -->
    <nav class="navbar navbar-expand-lg navbar-professional fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fa-solid fa-house-chimney me-2"></i>RentalHouse
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="houses.php">Properties</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="client/ai/assistant.php">
                            <i class="fa-solid fa-robot me-1"></i>AI Assistant
                            <span class="nav-ai-badge">NEW</span>
                        </a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-nav-login" href="auth/login.php">
                            <i class="fa-regular fa-user me-1"></i> Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container main-container">
        <!-- AI Assistant Quick Access -->
        <div class="row justify-content-center mb-4">
            <div class="col-lg-8">
                <div class="text-center">
                    <a href="client/ai/assistant.php" class="ai-assistant-btn">
                        <i class="fa-solid fa-robot"></i>
                        <span>Ask AI Assistant</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8">
                <h2 class="section-title">Available Houses for Rent</h2>
                <p class="section-subtitle">Discover your perfect home from our exclusive collection of properties.</p>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php
            if(isset($conn)) {
                $res = mysqli_query($conn, "SELECT * FROM houses WHERE status = 'available'");
                if(mysqli_num_rows($res) > 0) {
                    while($row = mysqli_fetch_assoc($res)){
            ?>
                <div class="col">
                    <div class="card property-card">
                        <div class="card-img-wrapper">
                            <span class="badge-status">
                                <i class="fa-solid fa-check-circle me-1"></i> Available
                            </span>
                            <img src="uploads/houses/<?= htmlspecialchars($row['image']) ?>"
                                 class="card-img-top"
                                 alt="<?= htmlspecialchars($row['title']) ?>">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($row['title']) ?></h5>
                            <div class="card-location">
                                <i class="fa-solid fa-location-dot"></i>
                                <span><?= htmlspecialchars($row['location']) ?></span>
                            </div>
                            <div class="card-price">
                                <?= number_format($row['price']) ?> <span>RWF / month</span>
                            </div>
                            <a href="client/booking.php?id=<?= $row['id'] ?>" 
                               class="btn btn-book w-100">
                                Book Now <i class="fa-solid fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php 
                    }
                } else {
                    echo '<div class="col-12 text-center"><div class="glass-card p-5 rounded-3"><h4 class="text-white">No houses currently available</h4></div></div>';
                }
            } else {
                echo '<div class="col-12 text-center"><div class="glass-card p-5 rounded-3"><h4 class="text-white">Database connection required</h4></div></div>';
            }
            ?>
        </div>
    </div>

    <?php include("includes/footer.php"); ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar-professional');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(255, 255, 255, 0.98)';
                navbar.style.boxShadow = '0 8px 30px rgba(0, 0, 0, 0.15)';
            } else {
                navbar.style.background = 'rgba(255, 255, 255, 0.95)';
                navbar.style.boxShadow = '0 4px 30px rgba(0, 0, 0, 0.1)';
            }
        });
    </script>
</body>
</html>