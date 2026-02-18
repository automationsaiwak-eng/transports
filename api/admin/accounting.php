<?php
// api/admin/accounting.php
header("Content-Type: application/json; charset=UTF-8");
include_once '../config/database.php';
include_once '../middleware/auth.php';

apiRequireRole('admin');

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['type'])) {
            if ($_GET['type'] == 'ledger') {
                $query = "SELECT l.*, t.company_name FROM ledger l 
                          JOIN transporters t ON l.transporter_id = t.id 
                          ORDER BY l.created_at DESC";
                $stmt = $db->prepare($query);
                $stmt->execute();
                echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
            } elseif ($_GET['type'] == 'expenses') {
                $query = "SELECT e.*, l.source, l.destination, l.amount as load_amount 
                          FROM expenses e 
                          JOIN loads l ON e.load_id = l.id 
                          ORDER BY e.created_at DESC";
                $stmt = $db->prepare($query);
                $stmt->execute();
                echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
            }
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        if (!empty($data->type)) {
            if ($data->type == 'expense') {
                $query = "INSERT INTO expenses (load_id, description, amount) VALUES (:load_id, :description, :amount)";
                $stmt = $db->prepare($query);
                $stmt->bindParam(":load_id", $data->load_id);
                $stmt->bindParam(":description", $data->description);
                $stmt->bindParam(":amount", $data->amount);
                if ($stmt->execute()) {
                    echo json_encode(["message" => "Expense added successfully."]);
                }
            } elseif ($data->type == 'ledger') {
                // Get current balance
                $balQuery = "SELECT balance FROM ledger WHERE transporter_id = :transporter_id ORDER BY id DESC LIMIT 1";
                $balStmt = $db->prepare($balQuery);
                $balStmt->bindParam(":transporter_id", $data->transporter_id);
                $balStmt->execute();
                $lastBal = $balStmt->fetch(PDO::FETCH_ASSOC)['balance'] ?? 0;

                $newBal = $lastBal + ($data->credit ?? 0) - ($data->debit ?? 0);

                $query = "INSERT INTO ledger (transporter_id, description, debit, credit, balance) 
                          VALUES (:transporter_id, :description, :debit, :credit, :balance)";
                $stmt = $db->prepare($query);
                $stmt->bindParam(":transporter_id", $data->transporter_id);
                $stmt->bindParam(":description", $data->description);
                $stmt->bindParam(":debit", $data->debit);
                $stmt->bindParam(":credit", $data->credit);
                $stmt->bindParam(":balance", $newBal);
                if ($stmt->execute()) {
                    echo json_encode(["message" => "Ledger entry added successfully."]);
                }
            }
        }
        break;
}
?>
