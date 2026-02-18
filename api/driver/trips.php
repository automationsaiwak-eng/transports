<?php
// api/driver/trips.php
header("Content-Type: application/json; charset=UTF-8");
include_once '../config/database.php';
include_once '../middleware/auth.php';

apiRequireRole('driver');

$database = new Database();
$db = $database->getConnection();

$user_id = $_SESSION['user_id'];

// Get Driver ID
$q_d = "SELECT id FROM drivers WHERE user_id = :user_id";
$s_d = $db->prepare($q_d);
$s_d.bindParam(":user_id", $user_id);
$s_d->execute();
$driver = $s_d->fetch(PDO::FETCH_ASSOC);

if (!$driver) {
    http_response_code(404);
    echo json_encode(["message" => "Driver record not found."]);
    exit();
}

$d_id = $driver['id'];
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['type']) && $_GET['type'] == 'stats') {
            $response = [];
            // Total Earnings
            $q_e = "SELECT SUM(amount) as total FROM loads WHERE driver_id = :d_id AND status = 'delivered'";
            $s_e = $db->prepare($q_e);
            $s_e->bindParam(":d_id", $d_id);
            $s_e->execute();
            $response['total_earnings'] = $s_e->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

            // Current Trip
            $q_c = "SELECT * FROM loads WHERE driver_id = :d_id AND status IN ('assigned', 'in_transit') LIMIT 1";
            $s_c = $db->prepare($q_c);
            $s_c->bindParam(":d_id", $d_id);
            $s_c->execute();
            $response['current_trip'] = $s_c->fetch(PDO::FETCH_ASSOC);

            echo json_encode($response);
        } else {
            // History
            $query = "SELECT * FROM loads WHERE driver_id = :d_id ORDER BY created_at DESC";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":d_id", $d_id);
            $stmt->execute();
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        if (!empty($data->load_id) && !empty($data->status)) {
            // Update trip status
            $query = "UPDATE loads SET status = :status WHERE id = :load_id AND driver_id = :d_id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":status", $data->status);
            $stmt->bindParam(":load_id", $data->load_id);
            $stmt->bindParam(":d_id", $d_id);
            
            if ($stmt->execute()) {
                // If marks as in_transit, update vehicle status too?
                // For simplicity, we just update the load status here.
                echo json_encode(["message" => "Status updated to " . $data->status]);
            }
        }
        break;
}
?>
