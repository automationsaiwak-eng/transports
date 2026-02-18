<?php
// api/admin/dashboard_stats.php
header("Content-Type: application/json; charset=UTF-8");
include_once '../config/database.php';
include_once '../middleware/auth.php';

apiRequireRole('admin');

$database = new Database();
$db = $database->getConnection();

$response = [];

// Total Users
$query = "SELECT COUNT(*) as count FROM users WHERE role != 'admin'";
$stmt = $db->prepare($query);
$stmt->execute();
$response['total_users'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Total Transporters
$query = "SELECT COUNT(*) as count FROM transporters";
$stmt = $db->prepare($query);
$stmt->execute();
$response['total_transporters'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Total Drivers
$query = "SELECT COUNT(*) as count FROM drivers";
$stmt = $db->prepare($query);
$stmt->execute();
$response['total_drivers'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Total Vehicles
$query = "SELECT COUNT(*) as count FROM vehicles";
$stmt = $db->prepare($query);
$stmt->execute();
$response['total_vehicles'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Total Loads
$query = "SELECT COUNT(*) as count FROM loads";
$stmt = $db->prepare($query);
$stmt->execute();
$response['total_loads'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Total Earnings (Sum of delivered load amounts)
$query = "SELECT SUM(amount) as total FROM loads WHERE status = 'delivered'";
$stmt = $db->prepare($query);
$stmt->execute();
$response['total_earnings'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Total Expenses
$query = "SELECT SUM(amount) as total FROM expenses";
$stmt = $db->prepare($query);
$stmt->execute();
$response['total_expenses'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

echo json_encode($response);
?>
