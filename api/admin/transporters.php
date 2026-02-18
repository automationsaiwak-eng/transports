<?php
// api/admin/transporters.php
header("Content-Type: application/json; charset=UTF-8");
include_once '../config/database.php';
include_once '../middleware/auth.php';

apiRequireRole('admin');

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Get all transporters or single
        if (isset($_GET['id'])) {
            $query = "SELECT t.id, t.company_name, t.contact, t.address, u.name, u.email, u.status 
                      FROM transporters t 
                      JOIN users u ON t.user_id = u.id 
                      WHERE t.id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":id", $_GET['id']);
            $stmt->execute();
            if ($stmt->rowCount() > 0) {
                echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
            } else {
                http_response_code(404);
                echo json_encode(["message" => "Transporter not found."]);
            }
        } else {
            $query = "SELECT t.id, t.company_name, t.contact, t.address, u.name, u.email, u.status 
                      FROM transporters t 
                      JOIN users u ON t.user_id = u.id 
                      ORDER BY t.id DESC";
            $stmt = $db->prepare($query);
            $stmt->execute();
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        }
        break;

    case 'POST':
        // Create Transporter (and User)
        $data = json_decode(file_get_contents("php://input"));
        
        if (!empty($data->name) && !empty($data->email) && !empty($data->password) && !empty($data->company_name) && !empty($data->contact)) {
            
            try {
                $db->beginTransaction();

                // 1. Create User
                $query = "INSERT INTO users (name, email, password, role, status) VALUES (:name, :email, :password, 'transporter', 'active')";
                $stmt = $db->prepare($query);
                
                $password_hash = password_hash($data->password, PASSWORD_BCRYPT);
                $stmt->bindParam(":name", $data->name);
                $stmt->bindParam(":email", $data->email);
                $stmt->bindParam(":password", $password_hash);
                
                if (!$stmt->execute()) {
                    throw new Exception("Error creating user account.");
                }
                
                $user_id = $db->lastInsertId();

                // 2. Create Transporter Profile
                $query = "INSERT INTO transporters (user_id, company_name, contact, address) VALUES (:user_id, :company_name, :contact, :address)";
                $stmt = $db->prepare($query);
                
                $address = $data->address ?? '';
                $stmt->bindParam(":user_id", $user_id);
                $stmt->bindParam(":company_name", $data->company_name);
                $stmt->bindParam(":contact", $data->contact);
                $stmt->bindParam(":address", $address);
                
                if (!$stmt->execute()) {
                    throw new Exception("Error creating transporter profile.");
                }

                $db->commit();
                http_response_code(201);
                echo json_encode(["message" => "Transporter created successfully."]);

            } catch (Exception $e) {
                $db->rollBack();
                http_response_code(500);
                echo json_encode(["message" => $e->getMessage()]);
            }

        } else {
            http_response_code(400);
            echo json_encode(["message" => "Incomplete data."]);
        }
        break;

    case 'PUT':
        // Update Transporter (and User info)
        $data = json_decode(file_get_contents("php://input"));

        if (!empty($data->id) && !empty($data->name) && !empty($data->email) && !empty($data->company_name)) {
            
            try {
                $db->beginTransaction();

                // Get user_id first
                $checkQuery = "SELECT user_id FROM transporters WHERE id = :id";
                $checkStmt = $db->prepare($checkQuery);
                $checkStmt->bindParam(":id", $data->id);
                $checkStmt->execute();
                $transporter = $checkStmt->fetch(PDO::FETCH_ASSOC);

                if(!$transporter) {
                    throw new Exception("Transporter not found.");
                }

                $user_id = $transporter['user_id'];

                // 1. Update User
                $query = "UPDATE users SET name = :name, email = :email, status = :status WHERE id = :user_id";
                $stmt = $db->prepare($query);
                $stmt->bindParam(":name", $data->name);
                $stmt->bindParam(":email", $data->email);
                $stmt->bindParam(":status", $data->status);
                $stmt->bindParam(":user_id", $user_id);
                $stmt->execute();

                if(!empty($data->password)){
                     $query = "UPDATE users SET password = :password WHERE id = :user_id";
                     $stmt = $db->prepare($query);
                     $hash = password_hash($data->password, PASSWORD_BCRYPT);
                     $stmt->bindParam(":password", $hash);
                     $stmt->bindParam(":user_id", $user_id);
                     $stmt->execute();
                }

                // 2. Update Transporter Profile
                $query = "UPDATE transporters SET company_name = :company_name, contact = :contact, address = :address WHERE id = :id";
                $stmt = $db->prepare($query);
                $stmt->bindParam(":company_name", $data->company_name);
                $stmt->bindParam(":contact", $data->contact);
                $stmt->bindParam(":address", $data->address);
                $stmt->bindParam(":id", $data->id);
                $stmt->execute();

                $db->commit();
                echo json_encode(["message" => "Transporter updated successfully."]);

            } catch (Exception $e) {
                $db->rollBack();
                http_response_code(500);
                echo json_encode(["message" => $e->getMessage()]);
            }

        } else {
            http_response_code(400);
            echo json_encode(["message" => "Incomplete data."]);
        }
        break;

    case 'DELETE':
        // Delete Transporter (Cascades to User? No, usually we delete user and it cascades to transporter. But here we target transporter ID)
        // Schema says: transporters.user_id references users.id ON DELETE CASCADE.
        // So if I delete User, Transporter is deleted.
        // If I delete Transporter, User remains? Usually yes. But business logic might want to delete both.
        // For strictness, let's delete the User.
        
        $data = json_decode(file_get_contents("php://input"));
        if (!empty($data->id)) {
            try {
                 $db->beginTransaction();

                 // Get user_id
                 $checkQuery = "SELECT user_id FROM transporters WHERE id = :id";
                 $stmt = $db->prepare($checkQuery);
                 $stmt->bindParam(":id", $data->id);
                 $stmt->execute();
                 $row = $stmt->fetch(PDO::FETCH_ASSOC);

                 if ($row) {
                     // Delete User (Cascades to transporter table)
                     $delQuery = "DELETE FROM users WHERE id = :user_id";
                     $delStmt = $db->prepare($delQuery);
                     $delStmt->bindParam(":user_id", $row['user_id']);
                     $delStmt->execute();
                 }

                 $db->commit();
                 echo json_encode(["message" => "Transporter deleted successfully."]);

            } catch (Exception $e) {
                $db->rollBack();
                 http_response_code(500);
                 echo json_encode(["message" => $e->getMessage()]);
            }
        } else {
             http_response_code(400);
             echo json_encode(["message" => "Incomplete data."]);
        }
        break;
}
?>
