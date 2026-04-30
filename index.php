<?php
require_once 'config.php';

// Fetch today's and upcoming approved bookings
$today = date('Y-m-d');
$query_bookings = "SELECT b.*, f.facility_name, f.facility_type 
                   FROM bookings b 
                   JOIN facilities f ON b.facility_id = f.facility_id 
                   WHERE b.status = 'approved' 
                   AND b.booking_date >= '$today'
                   ORDER BY b.booking_date ASC, b.start_time ASC
                   LIMIT 20";
$bookings_result = mysqli_query($conn, $query_bookings);

// Get today's bookings count
$today_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM bookings WHERE status = 'approved' AND booking_date = '$today'"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University of Ruhuna - Sport Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-gold: #D4AF37;
            --secondary-maroon: #800000;
            --dark-brown: #3E2723;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background: linear-gradient(135deg, var(--secondary-maroon) 0%, var(--dark-brown) 100%);
            padding: 1.5rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            color: var(--primary-gold) !important;
            text-decoration: none;
        }

        .navbar-brand img {
            height: 60px;
            width: 60px;
            margin-right: 15px;
            border-radius: 50%;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
        }

        .brand-title {
            color: var(--primary-gold);
            font-weight: bold;
            font-size: 1.3rem;
            line-height: 1.2;
        }

        .brand-subtitle {
            color: var(--primary-gold);
            font-size: 0.8rem;
            font-weight: normal;
        }

        .navbar-toggler {
            border-color: var(--primary-gold);
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(212, 175, 55, 1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        .navbar-nav {
            align-items: center;
        }

        .nav-link {
            color: white !important;
            margin: 0 10px;
            padding: 8px 15px !important;
            transition: all 0.3s;
            border-radius: 5px;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--primary-gold) !important;
            background: rgba(255, 255, 255, 0.1);
        }

        .nav-link i {
            margin-right: 5px;
        }

        .login-btn {
            background: var(--primary-gold);
            color: var(--dark-brown);
            border: none;
            padding: 8px 25px;
            border-radius: 25px;
            font-weight: bold;
            margin-left: 15px;
            transition: all 0.3s;
        }

        .login-btn:hover {
            background: white;
            color: var(--secondary-maroon);
            transform: translateY(-2px);
        }

        .hero-section {
            background: linear-gradient(rgba(128, 0, 0, 0.85), rgba(62, 39, 35, 0.9)), url('https://images.unsplash.com/photo-1461896836934-ffe607ba8211?w=1600');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
            padding: 120px 0;
            text-align: center;
        }

        .hero-section h1 {
            font-size: 3.5rem;
            font-weight: bold;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .hero-section p {
            font-size: 1.3rem;
            margin-bottom: 15px;
        }

        .hero-section .lead {
            font-size: 1.5rem;
            font-weight: 500;
            margin-top: 20px;
        }

        @media (max-width: 768px) {
            .hero-section {
                padding: 80px 0;
            }
            
            .hero-section h1 {
                font-size: 2.2rem;
            }
            
            .hero-section p {
                font-size: 1.1rem;
            }
            
            .brand-text {
                display: none;
            }
            
            .navbar-brand img {
                height: 50px;
                width: 50px;
            }
        }

        .role-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            margin: 20px 0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.4s;
            cursor: pointer;
            border: 3px solid transparent;
            height: 100%;
        }

        .role-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary-gold);
            box-shadow: 0 15px 40px rgba(212, 175, 55, 0.3);
        }

        .role-card i {
            font-size: 4rem;
            color: var(--secondary-maroon);
            margin-bottom: 20px;
        }

        .role-card h3 {
            color: var(--secondary-maroon);
            margin-bottom: 15px;
        }

        .btn-custom {
            background: var(--primary-gold);
            color: var(--dark-brown);
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: bold;
            transition: all 0.3s;
        }

        .btn-custom:hover {
            background: var(--secondary-maroon);
            color: white;
            transform: translateY(-2px);
        }

        .booking-display-section {
            background: #f8f9fa;
            padding: 60px 0;
        }

        .booking-alert {
            background: linear-gradient(135deg, var(--primary-gold), #FFD700);
            color: var(--dark-brown);
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(212, 175, 55, 0.3);
        }

        .booking-alert h3 {
            font-weight: bold;
            margin-bottom: 10px;
        }

        .booking-item {
            background: white;
            border-left: 5px solid var(--primary-gold);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }

        .booking-item:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .facility-badge {
            background: var(--secondary-maroon);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            margin-right: 10px;
        }

        .date-badge {
            background: var(--primary-gold);
            color: var(--dark-brown);
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.9rem;
        }

        .time-badge {
            background: #f8f9fa;
            color: var(--dark-brown);
            padding: 5px 15px;
            border-radius: 15px;
            font-size: 0.85rem;
            border: 2px solid var(--primary-gold);
        }

        .today-badge {
            background: #28a745;
            color: white;
            padding: 5px 15px;
            border-radius: 15px;
            font-size: 0.75rem;
            margin-left: 10px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        .info-card {
            text-align: center;
            padding: 30px;
            margin-bottom: 30px;
            transition: all 0.3s;
        }

        .info-card:hover {
            transform: translateY(-5px);
        }

        .info-card i {
            font-size: 3rem;
            color: var(--secondary-maroon);
            margin-bottom: 15px;
        }

        .info-card h4 {
            color: var(--secondary-maroon);
            margin: 15px 0;
        }

        footer {
            background: var(--dark-brown);
            color: white;
            padding: 30px 0;
            margin-top: 50px;
        }

        .section-title {
            color: var(--secondary-maroon);
            text-align: center;
            margin-bottom: 40px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="logo.png.jpg" alt="University of Ruhuna Logo">
                <div class="brand-text">
                    <span class="brand-title">University of Ruhuna</span>
                    <span class="brand-subtitle">Sport Management</span>
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">
                            <i class="fas fa-home"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="sports_facilities.php">
                             <i class="fas fa-dumbbell"></i> Sports&Facilities
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="staff.php">
                            <i class="fas fa-users"></i> Staff
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="gallery.php">
                            <i class="fas fa-images"></i> Gallery
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="achievements.php">
                            <i class="fas fa-trophy"></i> Achievements
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="calendar.php">
                            <i class="fas fa-calendar"></i> Calendar
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">
                            <i class="fas fa-info-circle"></i> About
                        </a>
                    </li>
                    <li class="nav-item">
                        <button class="btn login-btn" onclick="window.location.href='login.php?role=student'">
                            Login
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1>Welcome to Sport Management System</h1>
            <p>Excellence in Sports, Excellence in Life</p>
            <p class="lead">Select your role to continue</p>
        </div>
    </section>

    <!-- Current Bookings Display Section -->
    <section class="booking-display-section">
        <div class="container">
            <div class="booking-alert">
                <h3><i class="fas fa-calendar-check"></i> Live Booking Status</h3>
                <p class="mb-0">
                    <strong><?php echo $today_count; ?> facilities booked TODAY</strong> | 
                    View all upcoming bookings below
                </p>
            </div>

            <h2 class="section-title">
                <i class="fas fa-clock"></i> Current & Upcoming Bookings
            </h2>

            <?php if (mysqli_num_rows($bookings_result) > 0): ?>
                <div class="row">
                    <?php while($booking = mysqli_fetch_assoc($bookings_result)): ?>
                        <?php 
                        $booking_date = strtotime($booking['booking_date']);
                        $is_today = date('Y-m-d', $booking_date) == $today;
                        ?>
                        <div class="col-lg-6">
                            <div class="booking-item">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h5 style="color: var(--secondary-maroon); margin-bottom: 10px;">
                                            <i class="fas fa-building"></i> <?php echo htmlspecialchars($booking['facility_name']); ?>
                                            <?php if ($is_today): ?>
                                                <span class="today-badge">TODAY</span>
                                            <?php endif; ?>
                                        </h5>
                                        <span class="facility-badge">
                                            <?php echo ucfirst(htmlspecialchars($booking['facility_type'])); ?>
                                        </span>
                                    </div>
                                    <div class="text-end">
                                        <div class="date-badge">
                                            <?php echo date('M d, Y', $booking_date); ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-2">
                                    <span class="time-badge">
                                        <i class="fas fa-clock"></i>
                                        <?php echo date('h:i A', strtotime($booking['start_time'])); ?> - 
                                        <?php echo date('h:i A', strtotime($booking['end_time'])); ?>
                                    </span>
                                </div>
                                
                                <div class="mt-3 pt-3 border-top">
                                    <small class="text-muted">
                                        <i class="fas fa-user"></i> Booked by: <strong><?php echo htmlspecialchars($booking['booker_name']); ?></strong>
                                    </small>
                                    <br>
                                    <small class="text-muted">
                                        <i class="fas fa-users"></i> Participants: <?php echo htmlspecialchars($booking['number_of_people']); ?> people
                                    </small>
                                    <?php if ($booking['purpose']): ?>
                                        <br>
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle"></i> <?php echo htmlspecialchars($booking['purpose']); ?>
                                        </small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle"></i> No bookings scheduled at the moment. Be the first to book!
                </div>
            <?php endif; ?>

            <div class="text-center mt-4">
                <a href="public_booking.php" class="btn btn-custom btn-lg">
                    <i class="fas fa-calendar-plus"></i> Make a Booking Now
                </a>
            </div>
        </div>
    </section>

    <!-- Role Selection Section -->
    <div class="container my-5">
        <h2 class="section-title">Select Your Role</h2>
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="role-card text-center" onclick="window.location.href='login.php?role=admin'">
                    <i class="fas fa-user-shield"></i>
                    <h3>Admin</h3>
                    <p>Manage bookings, approve requests, and oversee system operations</p>
                    <button class="btn btn-custom">Access Admin Panel</button>
                </div>
            </div>
            <div class="col-md-4">
                <div class="role-card text-center" onclick="window.location.href='login.php?role=student'">
                    <i class="fas fa-user-graduate"></i>
                    <h3>Student</h3>
                    <p>View bookings, check schedules, and manage your sports activities</p>
                    <button class="btn btn-custom">Student Login</button>
                </div>
            </div>
            <div class="col-md-4">
                <div class="role-card text-center" onclick="window.location.href='public_booking.php'">
                    <i class="fas fa-users"></i>
                    <h3>Public</h3>
                    <p>View available facilities and request bookings without login</p>
                    <button class="btn btn-custom">View & Book Facilities</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Info Section -->
    <div class="container my-5">
        <div class="row">
            <div class="col-md-4">
                <div class="info-card">
                    <i class="fas fa-running"></i>
                    <h4>Ground Booking</h4>
                    <p>Book cricket grounds, football fields, and athletic tracks</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card">
                    <i class="fas fa-dumbbell"></i>
                    <h4>Gymnasium Access</h4>
                    <p>Reserve time slots for modern gym facilities</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card">
                    <i class="fas fa-clipboard-check"></i>
                    <h4>Easy Management</h4>
                    <p>Simple booking process with instant confirmation</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container text-center">
            <p>&copy; 2024 University of Ruhuna. All Rights Reserved.</p>
            <p>Sport Management System | Matara, Sri Lanka</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>