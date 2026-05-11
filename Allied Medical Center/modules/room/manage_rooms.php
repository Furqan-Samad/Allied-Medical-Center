<?php
// modules/room/manage_rooms.php
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Handle add room
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_room'])) {
    $stmt = $db->prepare("INSERT INTO rooms (room_number, room_type, floor_number, daily_rate, is_available) VALUES (?, ?, ?, ?, 1)");
    $stmt->execute([$_POST['room_number'], $_POST['room_type'], $_POST['floor_number'], $_POST['daily_rate']]);
    $_SESSION['success'] = "Room added successfully!";
    header('Location: manage_rooms.php');
    exit();
}

// Handle delete room
if(isset($_GET['delete_room'])) {
    $stmt = $db->prepare("DELETE FROM rooms WHERE room_id = ?");
    $stmt->execute([$_GET['delete_room']]);
    $_SESSION['success'] = "Room deleted successfully!";
    header('Location: manage_rooms.php');
    exit();
}

// Handle add bed
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_bed'])) {
    $stmt = $db->prepare("INSERT INTO beds (bed_number, room_id, bed_type, is_occupied) VALUES (?, ?, ?, 0)");
    $stmt->execute([$_POST['bed_number'], $_POST['room_id'], $_POST['bed_type']]);
    $_SESSION['success'] = "Bed added successfully!";
    header('Location: manage_rooms.php');
    exit();
}

// Handle delete bed
if(isset($_GET['delete_bed'])) {
    $stmt = $db->prepare("DELETE FROM beds WHERE bed_id = ?");
    $stmt->execute([$_GET['delete_bed']]);
    $_SESSION['success'] = "Bed deleted successfully!";
    header('Location: manage_rooms.php');
    exit();
}

// Get all rooms
$rooms = $db->query("SELECT r.*, 
                     (SELECT COUNT(*) FROM beds WHERE room_id = r.room_id) as total_beds,
                     (SELECT COUNT(*) FROM beds WHERE room_id = r.room_id AND is_occupied = 1) as occupied_beds
                     FROM rooms r ORDER BY r.room_id DESC")->fetchAll();

// Get all beds
$beds = $db->query("SELECT b.*, r.room_number, r.room_type FROM beds b JOIN rooms r ON b.room_id = r.room_id ORDER BY b.bed_id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Management - HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100%;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: white;
            padding: 20px;
            overflow-y: auto;
        }
        .main-content { margin-left: 260px; padding: 20px; }
        .card { border-radius: 15px; border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .room-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            transition: transform 0.3s;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .room-card:hover { transform: translateY(-5px); box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        .room-available { border-left: 4px solid #28a745; }
        .room-occupied { border-left: 4px solid #dc3545; }
        .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 15px;
            border-radius: 10px;
            display: block;
            text-decoration: none;
            margin: 5px 0;
        }
        .nav-link:hover, .nav-link.active { background: rgba(255,255,255,0.1); color: white; }
        .nav-link i { width: 25px; margin-right: 10px; }
        .btn-primary { background: linear-gradient(135deg, #1e3c72, #2a5298); border: none; }
        .status-available { background: #d4edda; color: #155724; padding: 5px 12px; border-radius: 20px; font-size: 12px; }
        .status-occupied { background: #f8d7da; color: #721c24; padding: 5px 12px; border-radius: 20px; font-size: 12px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header text-center mb-4">
            <i class="fas fa-hospital fa-2x"></i>
            <h4 class="mt-2">HMS</h4>
            <small>Hospital Management</small>
        </div>
        <nav>
            <a href="../../dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="../patient/manage_patients.php" class="nav-link"><i class="fas fa-users"></i> Patient Management</a>
            <a href="../doctor/manage_doctors.php" class="nav-link"><i class="fas fa-user-md"></i> Doctor Management</a>
            <a href="../appointment/manage_appointments.php" class="nav-link"><i class="fas fa-calendar-alt"></i> Appointments</a>
            <a href="../billing/manage_bills.php" class="nav-link"><i class="fas fa-file-invoice-dollar"></i> Billing</a>
            <a href="../pharmacy/manage_medicines.php" class="nav-link"><i class="fas fa-capsules"></i> Pharmacy</a>
            <a href="../laboratory/manage_tests.php" class="nav-link"><i class="fas fa-flask"></i> Laboratory</a>
            <a href="manage_rooms.php" class="nav-link active"><i class="fas fa-bed"></i> Room Management</a>
            <a href="../reports/daily_report.php" class="nav-link"><i class="fas fa-chart-line"></i> Reports</a>
            <a href="../../logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-bed"></i> Room & Bed Management</h2>
            <div>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRoomModal">
                    <i class="fas fa-plus"></i> Add Room
                </button>
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addBedModal">
                    <i class="fas fa-plus"></i> Add Bed
                </button>
            </div>
        </div>

        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <!-- Rooms Section -->
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-building"></i> Rooms</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php if(empty($rooms)): ?>
                        <div class="col-12">
                            <div class="alert alert-info">No rooms found. Click "Add Room" to create one.</div>
                        </div>
                    <?php else: ?>
                        <?php foreach($rooms as $room): ?>
                        <div class="col-md-4">
                            <div class="room-card room-<?php echo $room['is_available'] ? 'available' : 'occupied'; ?>">
                                <div class="d-flex justify-content-between">
                                    <h5><i class="fas fa-door-open"></i> <?php echo $room['room_number']; ?></h5>
                                    <span class="status-<?php echo $room['is_available'] ? 'available' : 'occupied'; ?>">
                                        <?php echo $room['is_available'] ? 'Available' : 'Occupied'; ?>
                                    </span>
                                </div>
                                <p><strong>Type:</strong> <?php echo $room['room_type']; ?></p>
                                <p><strong>Floor:</strong> <?php echo $room['floor_number']; ?></p>
                                <p><strong>Daily Rate:</strong> $<?php echo number_format($room['daily_rate'], 2); ?></p>
                                <p><strong>Beds:</strong> <?php echo $room['occupied_beds']; ?>/<?php echo $room['total_beds']; ?> occupied</p>
                                <div class="progress mb-2">
                                    <div class="progress-bar bg-danger" style="width: <?php echo $room['total_beds'] > 0 ? ($room['occupied_beds'] / $room['total_beds']) * 100 : 0; ?>%"></div>
                                </div>
                                <div class="mt-2">
                                    <a href="?delete_room=<?php echo $room['room_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this room?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Beds Section -->
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-bed"></i> Beds</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Bed Number</th>
                                <th>Room</th>
                                <th>Bed Type</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($beds)): ?>
                                <tr>
                                    <td colspan="5" class="text-center">No beds found. Click "Add Bed" to create one.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($beds as $bed): ?>
                                <tr>
                                    <td><?php echo $bed['bed_number']; ?></td>
                                    <td><?php echo $bed['room_number']; ?> (<?php echo $bed['room_type']; ?>)</br>
                                    <td><?php echo $bed['bed_type']; ?></br>
                                    <td>
                                        <span class="status-<?php echo $bed['is_occupied'] ? 'occupied' : 'available'; ?>">
                                            <?php echo $bed['is_occupied'] ? 'Occupied' : 'Available'; ?>
                                        </span>
                                     </br>
                                    <td>
                                        <a href="?delete_bed=<?php echo $bed['bed_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this bed?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                     </br>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Room Modal -->
    <div class="modal fade" id="addRoomModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-plus"></i> Add New Room</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Room Number *</label>
                            <input type="text" name="room_number" class="form-control" required placeholder="e.g., R101">
                        </div>
                        <div class="mb-3">
                            <label>Room Type *</label>
                            <select name="room_type" class="form-control" required>
                                <option value="General">General Ward</option>
                                <option value="Private">Private Room</option>
                                <option value="ICU">ICU</option>
                                <option value="Emergency">Emergency</option>
                                <option value="Operation">Operation Theater</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Floor Number</label>
                            <input type="number" name="floor_number" class="form-control" placeholder="e.g., 1, 2, 3">
                        </div>
                        <div class="mb-3">
                            <label>Daily Rate ($)</label>
                            <input type="number" name="daily_rate" class="form-control" step="0.01" required placeholder="e.g., 1000">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_room" class="btn btn-primary">Add Room</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add Bed Modal -->
    <div class="modal fade" id="addBedModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fas fa-plus"></i> Add New Bed</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Bed Number *</label>
                            <input type="text" name="bed_number" class="form-control" required placeholder="e.g., B101-1">
                        </div>
                        <div class="mb-3">
                            <label>Select Room *</label>
                            <select name="room_id" class="form-control" required>
                                <option value="">Select Room</option>
                                <?php foreach($rooms as $room): ?>
                                <option value="<?php echo $room['room_id']; ?>"><?php echo $room['room_number']; ?> (<?php echo $room['room_type']; ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Bed Type *</label>
                            <select name="bed_type" class="form-control" required>
                                <option value="General">General</option>
                                <option value="ICU">ICU</option>
                                <option value="Ward">Ward</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_bed" class="btn btn-success">Add Bed</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>s