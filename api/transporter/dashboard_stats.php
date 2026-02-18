<?php
// api/transporter/dashboard_stats.php
header("Content-Type: application/json; charset=UTF-8");
include_once '../config/database.php';
include_once '../middleware/auth.php';

apiRequireRole('transporter');

$database = new Database();
$db = $database->getConnection();

$user_id = $_SESSION['user_id'];

// Get Transporter ID
$q_t = "SELECT id FROM transporters WHERE user_id = :user_id";
$s_t = $db->prepare($q_t);
$s_t->bindParam(":user_id", $user_id);
$s_t->execute();
$transporter = $s_t->fetch(PDO::FETCH_ASSOC);

if (!$transporter) {
    http_response_code(404);
    echo json_encode(["message" => "Transporter record not found."]);
    exit();
}

$t_id = $transporter['id'];
$response = [];

// Vehicles Count
$query = "SELECT COUNT(*) as count FROM vehicles WHERE transporter_id = :t_id";
$stmt = $db->prepare($query);
$stmt->bindParam(":t_id", $t_id);
$stmt->execute();
$response['total_vehicles'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Active Loads (in_transit)
$query = "SELECT COUNT(*) as count FROM loads WHERE transporter_id = :t_id AND status = 'in_transit'";
$stmt = $db->prepare($query);
$stmt->bindParam(":t_id", $t_id);
$stmt->execute();
$response['active_loads'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Completed Trips
$query = "SELECT COUNT(*) as count FROM loads WHERE transporter_id = :t_id AND status = 'delivered'";
$stmt = $db->prepare($query);
$stmt->bindParam(":t_id", $t_id);
$stmt->execute();
$response['completed_trips'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Monthly Earnings (Sum of delivered load amounts for the current month)
$query = "SELECT SUM(amount) as total FROM loads 
          WHERE transporter_id = :t_id AND status = 'delivered' 
          AND MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())";
$stmt = $db->prepare($query);
$stmt->bindParam(":t_id", $t_id);
$stmt->execute();
$response['monthly_earnings'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Pending Payments (Balance from ledger)
$query = "SELECT balance FROM ledger WHERE transporter_id = :t_id ORDER BY id DESC LIMIT 1";
$stmt = $db->prepare($query);
$stmt->bindParam(":t_id", $t_id);
$stmt->execute();
$response['pending_balance'] = $stmt->fetch(PDO::FETCH_ASSOC)['balance'] ?? 0;

echo json_encode($response);
?>
