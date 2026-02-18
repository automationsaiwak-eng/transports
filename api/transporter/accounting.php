<?php
// api/transporter/accounting.php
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
    echo json_encode(["message" => "Transporter not found."]);
    exit();
}

$t_id = $transporter['id'];
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['type'])) {
            if ($_GET['type'] == 'ledger') {
                $query = "SELECT * FROM ledger WHERE transporter_id = :t_id ORDER BY created_at DESC";
                $stmt = $db->prepare($query);
                $stmt->bindParam(":t_id", $t_id);
                $stmt->execute();
                echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
            } elseif ($_GET['type'] == 'expenses') {
                $query = "SELECT e.*, l.source, l.destination 
                          FROM expenses e 
                          JOIN loads l ON e.load_id = l.id 
                          WHERE l.transporter_id = :t_id 
                          ORDER BY e.created_at DESC";
                $stmt = $db->prepare($query);
                $stmt->bindParam(":t_id", $t_id);
                $stmt->execute();
                echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
            }
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        if (!empty($data->load_id) && !empty($data->amount)) {
            // Verify load belongs to transporter
            $check = "SELECT id FROM loads WHERE id = :l_id AND transporter_id = :t_id";
            $s_c = $db->prepare($check);
            $s_c->bindParam(":l_id", $data->load_id);
            $s_c->bindParam(":t_id", $t_id);
            $s_c->execute();
            if($s_c->rowCount() > 0) {
                $query = "INSERT INTO expenses (load_id, description, amount) VALUES (:load_id, :description, :amount)";
                $stmt = $db->prepare($query);
                $stmt->bindParam(":load_id", $data->load_id);
                $stmt->bindParam(":description", $data->description);
                $stmt->bindParam(":amount", $data->amount);
                if ($stmt->execute()) {
                    echo json_encode(["message" => "Expense tracked."]);
                }
            } else {
                http_response_code(403);
                echo json_encode(["message" => "Unauthorized load access."]);
            }
        }
        break;
}
?>
