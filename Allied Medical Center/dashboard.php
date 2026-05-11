<?php
// dashboard.php - Allied Medical Center Admin Dashboard (FULL & FINAL)
session_start();

// Security checks
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require_once 'config/database.php';
require_once 'includes/functions.php';

$database = new Database();
$db = $database->getConnection();

// Get statistics
$total_patients = getTotalPatients($db);
$total_doctors = getTotalDoctors($db);
$today_appointments = getTodayAppointments($db);
$available_beds = getAvailableBeds($db);
$today_revenue = getTodayRevenue($db);
$monthly_revenue = getMonthlyRevenue($db);
$recent_patients = getRecentPatients($db, 5);
$today_appointments_list = getTodayAppointmentsList($db);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Allied Medical Center - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            transition: background 0.3s ease;
        }
        
        /* Dark Theme Styles */
        [data-theme="dark"] {
            --bg-primary: #1a1a2e;
            --bg-secondary: #16213e;
            --text-primary: #eeeeee;
            --text-secondary: #a8a8a8;
            --card-bg: #0f3460;
            --border-color: #e94560;
            --sidebar-bg: #0f3460;
            --table-header: #16213e;
            --stat-card-bg: #0f3460;
        }
        
        [data-theme="dark"] body {
            background: var(--bg-primary);
            color: var(--text-primary);
        }
        
        [data-theme="dark"] .sidebar {
            background: linear-gradient(135deg, #0f3460, #16213e);
        }
        
        [data-theme="dark"] .top-bar,
        [data-theme="dark"] .card,
        [data-theme="dark"] .stat-card {
            background: var(--card-bg);
            color: var(--text-primary);
            border: 1px solid var(--border-color);
        }
        
        [data-theme="dark"] .table th {
            background: var(--table-header);
            color: var(--text-primary);
        }
        
        [data-theme="dark"] .table td {
            border-bottom-color: var(--border-color);
            color: var(--text-primary);
        }
        
        [data-theme="dark"] .card-header {
            background: var(--card-bg);
            border-bottom-color: var(--border-color);
            color: var(--text-primary);
        }
        
        [data-theme="dark"] .stat-title,
        [data-theme="dark"] .stat-value,
        [data-theme="dark"] .page-title {
            color: var(--text-primary);
        }
        
        [data-theme="dark"] .text-muted {
            color: var(--text-secondary) !important;
        }
        
        [data-theme="dark"] .view-link {
            color: #60a5fa;
        }
        
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animated {
            animation: fadeIn 0.5s ease-out;
        }
        
        /* Toast Container */
        .toast-container {
            z-index: 9999;
        }
        
        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100%;
            background: linear-gradient(135deg, #1e5799 0%, #2b7abf 100%);
            color: white;
            transition: all 0.3s;
            z-index: 1000;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        
        .sidebar-header {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-header i {
            font-size: 50px;
            margin-bottom: 10px;
        }
        
        .sidebar-header h4 {
            margin: 10px 0 5px;
            font-size: 16px;
        }
        
        .sidebar-header small {
            font-size: 11px;
            opacity: 0.8;
        }
        
        .sidebar-nav {
            padding: 20px 0;
        }
        
        .sidebar-nav a {
            display: block;
            padding: 12px 25px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .sidebar-nav a:hover {
            background: rgba(255,255,255,0.1);
            color: white;
            padding-left: 30px;
        }
        
        .sidebar-nav a.active {
            background: rgba(255,255,255,0.2);
            color: white;
            border-left: 4px solid #4CAF50;
        }
        
        .sidebar-nav a i {
            width: 25px;
            margin-right: 10px;
        }
        
        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 20px;
            transition: margin-left 0.3s;
        }
        
        /* Top Bar */
        .top-bar {
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .page-title {
            font-size: 24px;
            font-weight: 600;
            color: #333;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #1e5799, #2b7abf);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }
        
        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .stat-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }
        
        .stat-title {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }
        
        .stat-value {
            font-size: 32px;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }
        
        .stat-change {
            font-size: 12px;
            color: #4CAF50;
        }
        
        /* Cards */
        .card {
            background: white;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            overflow: hidden;
            transition: background 0.3s;
        }
        
        .card-header {
            padding: 20px;
            border-bottom: 1px solid #eee;
            font-weight: 600;
            font-size: 18px;
            background: white;
        }
        
        .card-body {
            padding: 20px;
        }
        
        /* Tables */
        .table {
            width: 100%;
        }
        
        .table th {
            background: #f8f9fa;
            padding: 12px;
            font-weight: 600;
        }
        
        .table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                left: -260px;
            }
            .main-content {
                margin-left: 0;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .top-bar {
                flex-direction: column;
                text-align: center;
            }
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #1e5799, #2b7abf);
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            color: white;
            cursor: pointer;
            transition: transform 0.3s;
            text-decoration: none;
            font-size: 14px;
            display: inline-block;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #2b7abf, #1e5799);
            color: white;
        }
        
        .badge-status {
            background: #27ae60;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
        }
        
        .view-link {
            color: #3498db;
            text-decoration: none;
        }
        
        .view-link:hover {
            text-decoration: underline;
        }
        
        /* Theme Toggle Button */
        .theme-toggle-btn {
            cursor: pointer;
            transition: transform 0.3s;
        }
        
        .theme-toggle-btn:hover {
            transform: rotate(15deg);
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-hospital"></i>
            <h4>Allied Medical Center</h4>
            <small>Admin Dashboard</small>
        </div>
        <div class="sidebar-nav">
            <a href="dashboard.php" class="active">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="modules/patient/manage_patients.php">
                <i class="fas fa-users"></i> Patient Management
            </a>
            <a href="modules/doctor/manage_doctors.php">
                <i class="fas fa-user-md"></i> Doctor Management
            </a>
            <a href="modules/appointment/manage_appointments.php">
                <i class="fas fa-calendar-alt"></i> Appointments
            </a>
            <a href="modules/billing/manage_bills.php">
                <i class="fas fa-file-invoice-dollar"></i> Billing
            </a>
            <a href="modules/pharmacy/manage_medicines.php">
                <i class="fas fa-capsules"></i> Pharmacy
            </a>
            <a href="modules/laboratory/manage_tests.php">
                <i class="fas fa-flask"></i> Laboratory
            </a>
            <a href="modules/room/manage_rooms.php">
                <i class="fas fa-bed"></i> Room Management
            </a>
            <a href="modules/reports/daily_report.php">
                <i class="fas fa-chart-line"></i> Reports
            </a>
            <a href="logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
            <!-- Theme Toggle Button added here -->
            <a href="javascript:void(0)" id="themeToggleBtn" class="nav-link theme-toggle-btn" style="margin-top: 20px; border-top: 1px solid rgba(255,255,255,0.1);">
                <i id="themeIcon" class="fas fa-moon"></i> Dark/Light Mode
            </a>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <div class="page-title">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </div>
            <div class="user-info">
                <div id="realtimeClock" class="text-muted" style="font-size: 14px;"></div>
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?>
                </div>
            </div>
        </div>
        
        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card animated" style="animation-delay: 0.1s;">
                <div class="stat-icon">
                    <i class="fas fa-users" style="color: #3498db;"></i>
                </div>
                <div class="stat-title">Total Patients</div>
                <div class="stat-value"><?php echo $total_patients; ?></div>
                <div class="stat-change"><i class="fas fa-arrow-up"></i> +12% from last month</div>
            </div>
            
            <div class="stat-card animated" style="animation-delay: 0.2s;">
                <div class="stat-icon">
                    <i class="fas fa-user-md" style="color: #27ae60;"></i>
                </div>
                <div class="stat-title">Total Doctors</div>
                <div class="stat-value"><?php echo $total_doctors; ?></div>
                <div class="stat-change"><i class="fas fa-arrow-up"></i> +5 new this month</div>
            </div>
            
            <div class="stat-card animated" style="animation-delay: 0.3s;">
                <div class="stat-icon">
                    <i class="fas fa-calendar-check" style="color: #f39c12;"></i>
                </div>
                <div class="stat-title">Today's Appointments</div>
                <div class="stat-value"><?php echo $today_appointments; ?></div>
                <div class="stat-change">Scheduled for today</div>
            </div>
            
            <div class="stat-card animated" style="animation-delay: 0.4s;">
                <div class="stat-icon">
                    <i class="fas fa-bed" style="color: #e74c3c;"></i>
                </div>
                <div class="stat-title">Available Beds</div>
                <div class="stat-value"><?php echo $available_beds; ?></div>
                <div class="stat-change">Free beds available</div>
            </div>
        </div>
        
        <!-- Today's Appointments -->
        <div class="card animated" style="animation-delay: 0.5s;">
            <div class="card-header">
                <i class="fas fa-calendar-day"></i> Today's Appointments
                <a href="modules/appointment/book_appointment.php" style="float: right;" class="btn-primary">+ New Appointment</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>Patient Name</th>
                                <th>Doctor</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($today_appointments_list)): ?>
                                <tr>
                                    <td colspan="5" style="text-align: center;">No appointments for today</br>
                                </tr>
                            <?php else: ?>
                                <?php foreach($today_appointments_list as $appointment): ?>
                                <tr>
                                    <td><?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></td>
                                    <td><?php echo htmlspecialchars($appointment['patient_name']); ?></td>
                                    <td><?php echo htmlspecialchars($appointment['doctor_name']); ?></td>
                                    <td>
                                        <span class="badge-status"><?php echo $appointment['status']; ?></span>
                                     </br>
                                    <td>
                                        <a href="#" class="view-link">View</a>
                                     </br>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Recent Patients -->
        <div class="card animated" style="animation-delay: 0.6s;">
            <div class="card-header">
                <i class="fas fa-history"></i> Recently Registered Patients
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Patient ID</th>
                                <th>Name</th>
                                <th>Contact</th>
                                <th>Registered Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_patients as $patient): ?>
                            <tr>
                                <td><?php echo $patient['patient_number']; ?></td>
                                <td><?php echo htmlspecialchars($patient['full_name']); ?></td>
                                <td><?php echo $patient['emergency_contact_phone'] ?? 'N/A'; ?></td>
                                <td><?php echo date('d M Y', strtotime($patient['registered_date'])); ?></td>
                                <td>
                                    <a href="modules/patient/view_patient.php?id=<?php echo $patient['patient_id']; ?>" class="view-link">View</a>
                                </br>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Toast Container for Notifications -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="toastContainer"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // ============================================
        // REAL-TIME CLOCK
        // ============================================
        function updateClock() {
            const now = new Date();
            const options = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            };
            const clockElement = document.getElementById('realtimeClock');
            if(clockElement) {
                clockElement.innerHTML = now.toLocaleDateString('en-US', options);
            }
        }
        setInterval(updateClock, 1000);
        updateClock();
        
        // ============================================
        // THEME TOGGLE (DARK/LIGHT MODE)
        // ============================================
        function toggleTheme() {
            const body = document.body;
            const currentTheme = body.getAttribute('data-theme');
            const themeIcon = document.getElementById('themeIcon');
            
            if (currentTheme === 'dark') {
                body.removeAttribute('data-theme');
                localStorage.setItem('theme', 'light');
                if(themeIcon) themeIcon.className = 'fas fa-moon';
                showToast('Light mode activated', 'info');
            } else {
                body.setAttribute('data-theme', 'dark');
                localStorage.setItem('theme', 'dark');
                if(themeIcon) themeIcon.className = 'fas fa-sun';
                showToast('Dark mode activated', 'info');
            }
        }
        
        // Load saved theme
        const savedTheme = localStorage.getItem('theme');
        if (savedTheme === 'dark') {
            document.body.setAttribute('data-theme', 'dark');
            const themeIcon = document.getElementById('themeIcon');
            if(themeIcon) themeIcon.className = 'fas fa-sun';
        }
        
        // Add event listener to theme toggle button
        const themeBtn = document.getElementById('themeToggleBtn');
        if(themeBtn) {
            themeBtn.addEventListener('click', toggleTheme);
        }
        
        // ============================================
        // TOAST NOTIFICATIONS
        // ============================================
        function showToast(message, type = 'success') {
            const toastContainer = document.getElementById('toastContainer');
            if(!toastContainer) return;
            
            const toastId = 'toast-' + Date.now();
            const bgColor = type === 'success' ? 'bg-success' : (type === 'error' ? 'bg-danger' : 'bg-info');
            const icon = type === 'success' ? 'fa-check-circle' : (type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle');
            
            const toastHTML = `
                <div id="${toastId}" class="toast" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="true" data-bs-delay="5000">
                    <div class="toast-header ${bgColor} text-white">
                        <i class="fas ${icon} me-2"></i>
                        <strong class="me-auto">Allied Medical Center</strong>
                        <small>Just now</small>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                    </div>
                    <div class="toast-body">
                        ${message}
                    </div>
                </div>
            `;
            
            toastContainer.insertAdjacentHTML('beforeend', toastHTML);
            const toastElement = document.getElementById(toastId);
            const toast = new bootstrap.Toast(toastElement);
            toast.show();
            
            toastElement.addEventListener('hidden.bs.toast', function() {
                this.remove();
            });
        }
        
        // ============================================
        // ANIMATION ON PAGE LOAD
        // ============================================
        document.addEventListener('DOMContentLoaded', function() {
            // Show welcome toast
            setTimeout(function() {
                showToast('Welcome back, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!', 'success');
            }, 500);
            
            // Add hover animation to stat cards
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach(card => {
                card.addEventListener('click', function() {
                    // You can add navigation here if needed
                    console.log('Card clicked');
                });
            });
        });
        
        // ============================================
        // REFRESH DASHBOARD DATA (Optional)
        // ============================================
        function refreshDashboard() {
            location.reload();
        }
        
        // Auto refresh every 5 minutes (optional)
        // setInterval(refreshDashboard, 300000);
    </script>
</body>
</html>