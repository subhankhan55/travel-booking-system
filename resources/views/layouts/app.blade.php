<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Travel Booking System')</title>
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        line-height: 1.6;
        color: #333;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        padding-top: 65px; /* Reduced padding for compact header */
    }
    
    /* COMPACT HEADER - Reduced Height */
    .header {
        background: white;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        position: fixed;
        width: 100%;
        top: 0;
        z-index: 1000;
        padding: 8px 0; /* Reduced padding */
        height: 65px; /* Compact height */
        border-bottom: 2px solid #667eea;
    }
    
    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }
    
    .nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        height: 49px; /* Reduced nav height */
    }
    
    .logo {
        font-size: 1.4rem; /* Slightly smaller */
        font-weight: bold;
        text-decoration: none;
        color: #667eea;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .logo i {
        font-size: 1.3rem;
    }
    
    .nav-links {
        display: flex;
        list-style: none;
        gap: 15px; /* Reduced gap */
        align-items: center;
    }
    
    .nav-links a {
        color: #555;
        text-decoration: none;
        padding: 6px 12px; /* Smaller padding */
        border-radius: 20px;
        transition: all 0.3s ease;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.9rem; /* Smaller font */
    }
    
    .nav-links a:hover {
        background: #667eea;
        color: white;
        transform: translateY(-1px);
    }
    
    .user-info {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        background: #f8f9fa;
        border-radius: 20px;
        font-size: 0.85rem;
    }
    
    /* Main Content */
    .main {
        padding-top: 20px;
        min-height: calc(100vh - 65px - 150px); /* Adjusted for compact header/footer */
    }
    
    /* Card Styles */
    .card {
        background: white;
        border-radius: 15px;
        padding: 25px;
        margin: 20px 0;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }
    
    /* Button Styles */
    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 20px;
        cursor: pointer;
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all 0.3s ease;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }
    
    .btn-success {
        background: linear-gradient(135deg, #42e695 0%, #3bb2b8 100%);
        color: white;
    }
    
    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(66, 230, 149, 0.4);
    }
    
    .btn-danger {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
        color: white;
    }
    
    .btn-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4);
    }
    
    /* Alert Messages */
    .alert {
        padding: 12px 20px;
        border-radius: 10px;
        margin: 15px 0;
        border-left: 4px solid;
    }
    
    .alert-success {
        background: #d4edda;
        color: #155724;
        border-left-color: #28a745;
    }
    
    .alert-danger {
        background: #f8d7da;
        color: #721c24;
        border-left-color: #dc3545;
    }
    
    /* Table Styles */
    .table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.1);
    }
    
    .table th {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 12px 15px;
        font-weight: 600;
        text-align: left;
    }
    
    .table td {
        padding: 12px 15px;
        border-bottom: 1px solid #eee;
    }
    
    .table tr:hover {
        background: #f8f9fa;
    }
    
    /* Form Styles */
    form {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }
    
    .form-group {
        margin-bottom: 15px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: 600;
        color: #555;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .form-control {
        width: 100%;
        padding: 10px 15px;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    
    /* Package Cards */
    .package-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 25px;
        margin-top: 25px;
    }
    
    .package-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }
    
    .package-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }
    
    .package-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }
    
    .package-info {
        padding: 20px;
    }
    
    .package-price {
        font-size: 1.5rem;
        font-weight: bold;
        color: #e74c3c;
        margin: 10px 0;
    }
    
    /* Dashboard Stats */
    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin: 25px 0;
    }
    
    .stat-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 25px;
        border-radius: 15px;
        text-align: center;
        transition: all 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-3px);
    }
    
    .stat-card:nth-child(2) {
        background: linear-gradient(135deg, #42e695 0%, #3bb2b8 100%);
    }
    
    .stat-card:nth-child(3) {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
    }
    
    .stat-card:nth-child(4) {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }
    
    .stat-number {
        font-size: 2rem;
        font-weight: bold;
        margin: 10px 0;
    }
    
    /* COMPACT FOOTER - Reduced Height */
    .footer {
        background: white;
        padding: 20px 0; /* Reduced padding */
        margin-top: 30px;
        border-top: 2px solid #667eea;
    }
    
    .footer-content {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
    }
    
    .footer-section h4 {
        color: #667eea;
        margin-bottom: 15px;
        font-size: 1.1rem;
    }
    
    .social-icons {
        display: flex;
        gap: 12px;
        margin-top: 15px;
    }
    
    .social-icons a {
        color: #667eea;
        font-size: 1.1rem;
        transition: all 0.3s ease;
    }
    
    .social-icons a:hover {
        color: #764ba2;
        transform: translateY(-3px);
    }
    
    /* Status Badges */
    .status-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
    }
    
    .status-pending {
        background: #ffd166;
        color: #333;
    }
    
    .status-confirmed {
        background: #42e695;
        color: white;
    }
    
    .status-cancelled {
        background: #ff6b6b;
        color: white;
    }
    
    /* Mobile Menu */
    .mobile-menu-btn {
        display: none;
        background: none;
        border: none;
        font-size: 1.2rem;
        color: #667eea;
        cursor: pointer;
        padding: 5px;
    }
    
    .mobile-menu {
        display: none;
        position: fixed;
        top: 65px; /* Adjusted for compact header */
        left: 0;
        right: 0;
        background: white;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        padding: 15px;
        z-index: 999;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        body {
            padding-top: 60px; /* Slightly less on mobile */
        }
        
        .header {
            height: 60px;
            padding: 5px 0;
        }
        
        .nav {
            height: 50px;
        }
        
        .nav-links {
            display: none;
        }
        
        .mobile-menu-btn {
            display: block;
        }
        
        .mobile-menu {
            top: 60px;
        }
        
        .mobile-menu.active {
            display: block;
        }
        
        .package-grid {
            grid-template-columns: 1fr;
        }
        
        .dashboard-stats {
            grid-template-columns: 1fr;
        }
        
        .footer {
            padding: 15px 0;
        }
    }
</style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <nav class="nav">
                <a href="/" class="logo">
                    <i class="fas fa-plane"></i>
                    TravelBooking
                </a>
                
                <ul class="nav-links">
                    <li><a href="/"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="/packages"><i class="fas fa-suitcase-rolling"></i> Packages</a></li>
                    
                    @auth
                        <li><a href="/bookings"><i class="fas fa-calendar-check"></i> My Bookings</a></li>
                        
                        <!-- Admin Menu -->
                        @if(Auth::user()->email == 'admin@admin.com')
                            <li><a href="/admin/dashboard"><i class="fas fa-tachometer-alt"></i> Admin Dashboard</a></li>
                            <li><a href="/admin/packages"><i class="fas fa-suitcase"></i> Manage Packages</a></li>
                            <li><a href="/admin/bookings"><i class="fas fa-list"></i> All Bookings</a></li>
                        @endif
                        
                        <!-- User Info -->
                        <li class="user-info">
                            <i class="fas fa-user-circle"></i>
                            <span>{{ Auth::user()->name }}</span>
                        </li>
                        
                        <!-- Logout -->
                        <li>
                            <form method="POST" action="/logout" style="display: inline;">
                                @csrf
                                <button type="submit" style="background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%); border: none; color: white; padding: 8px 15px; border-radius: 25px; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        </li>
                    @else
                        <li><a href="/login"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                        <li><a href="/register"><i class="fas fa-user-plus"></i> Register</a></li>
                    @endauth
                </ul>
                
                <!-- Mobile Menu Button -->
                <button class="mobile-menu-btn" onclick="toggleMenu()">
                    <i class="fas fa-bars"></i>
                </button>
            </nav>
        </div>
        
        <!-- Mobile Menu -->
        <div class="mobile-menu" id="mobileMenu">
            <a href="/" class="btn"><i class="fas fa-home"></i> Home</a>
            <a href="/packages" class="btn"><i class="fas fa-suitcase-rolling"></i> Packages</a>
            
            @auth
                <a href="/bookings" class="btn"><i class="fas fa-calendar-check"></i> My Bookings</a>
                
                @if(Auth::user()->email == 'admin@admin.com')
                    <a href="/admin/dashboard" class="btn"><i class="fas fa-tachometer-alt"></i> Admin</a>
                @endif
                
                <form method="POST" action="/logout" style="margin-top: 10px;">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            @else
                <a href="/login" class="btn"><i class="fas fa-sign-in-alt"></i> Login</a>
                <a href="/register" class="btn"><i class="fas fa-user-plus"></i> Register</a>
            @endauth
        </div>
    </header>

    <!-- Main Content -->
    <main class="main">
        <div class="container">
            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                </div>
            @endif
            
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4><i class="fas fa-plane"></i> TravelBooking</h4>
                    <p>Your trusted partner for amazing travel experiences. Book your dream vacation with us.</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h4><i class="fas fa-link"></i> Quick Links</h4>
                    <p><a href="/" style="color: #667eea; text-decoration: none;">Home</a></p>
                    <p><a href="/packages" style="color: #667eea; text-decoration: none;">Tour Packages</a></p>
                    <p><a href="/login" style="color: #667eea; text-decoration: none;">Login</a></p>
                    <p><a href="/register" style="color: #667eea; text-decoration: none;">Register</a></p>
                </div>
                
                <div class="footer-section">
                    <h4><i class="fas fa-address-card"></i> Contact Us</h4>
                    <p><i class="fas fa-envelope"></i> info@travelbooking.com</p>
                    <p><i class="fas fa-phone"></i> +92 300 1234567</p>
                    <p><i class="fas fa-map-marker-alt"></i> Karachi, Pakistan</p>
                </div>
            </div>
            
            <hr style="margin: 30px 0; border-color: rgba(255,255,255,0.1);">
            
            <p style="text-align: center; color: #666;">
                <i class="fas fa-code"></i> Developed by: 
                <strong style="color: #667eea;">Khadija Rafique (FA23-BSE-044)</strong> & 
                <strong style="color: #42e695;">Sara Tariq (FA23-BSE-012)</strong>
            </p>
            <p style="text-align: center; color: #666; margin-top: 10px;">
                &copy; {{ date('Y') }} Travel Booking System. All rights reserved.
            </p>
        </div>
    </footer>

    <script>
        function toggleMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('active');
        }
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const menu = document.getElementById('mobileMenu');
            const menuBtn = document.querySelector('.mobile-menu-btn');
            
            if (!menu.contains(event.target) && !menuBtn.contains(event.target)) {
                menu.classList.remove('active');
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>