<?php
// api/admin/drivers.php
header("Content-Type: application/json; charset=UTF-8");
include_once '../config/database.php';
include_once '../middleware/auth.php';

apiRequireRole('admin');

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            $query = "SELECT d.id, d.license_no, d.phone, d.address, u.name, u.email, u.status 
                      FROM drivers d 
                      JOIN users u ON d.user_id = u.id 
                      WHERE d.id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":id", $_GET['id']);
            $stmt->execute();
            if ($stmt->rowCount() > 0) {
                echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
            } else {
                http_response_code(404);
                echo json_encode(["message" => "Driver not found."]);
            }
        } else {
            $query = "SELECT d.id, d.license_no, d.phone, d.address, u.name, u.email, u.status 
                      FROM drivers d 
                      JOIN users u ON d.user_id = u.id 
                      ORDER BY d.id DESC";
            $stmt = $db->prepare($query);
            $stmt->execute();
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        
        if (!empty($data->name) && !empty($data->email) && !empty($data->password) && !empty($data->license_no) && !empty($data->phone)) {
            
            try {
                $db->beginTransaction();

                $query = "INSERT INTO users (name, email, password, role, status) VALUES (:name, :email, :password, 'driver', 'active')";
                $stmt = $db->prepare($query);
                
                $password_hash = password_hash($data->password, PASSWORD_BCRYPT);
                $stmt->bindParam(":name", $data->name);
                $stmt->bindParam(":email", $data->email);
                $stmt->bindParam(":password", $password_hash);
                
                if (!$stmt->execute()) {
                    throw new Exception("Error creating user account.");
                }
                
                $user_id = $db->lastInsertId();

                $query = "INSERT INTO drivers (user_id, license_no, phone, address) VALUES (:user_id, :license_no, :phone, :address)";
                $stmt = $db->prepare($query);
                
                $address = $data->address ?? '';
                $stmt->bindParam(":user_id", $user_id);
                $stmt->bindParam(":license_no", $data->license_no);
                $stmt->bindParam(":phone", $data->phone);
                $stmt->bindParam(":address", $address);
                
                if (!$stmt->execute()) {
                    throw new Exception("Error creating driver profile.");
                }

                $db->commit();
                http_response_code(201);
                echo json_encode(["message" => "Driver created successfully."]);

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
        $data = json_decode(file_get_contents("php://input"));

        if (!empty($data->id) && !empty($data->name) && !empty($data->email) && !empty($data->license_no)) {
            
            try {
                $db->beginTransaction();

                $checkQuery = "SELECT user_id FROM drivers WHERE id = :id";
                $checkStmt = $db->prepare($checkQuery);
                $checkStmt->bindParam(":id", $data->id);
                $checkStmt->execute();
                $driver = $checkStmt->fetch(PDO::FETCH_ASSOC);

                if(!$driver) {
                    throw new Exception("Driver not found.");
                }

                $user_id = $driver['user_id'];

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

                $query = "UPDATE drivers SET license_no = :license_no, phone = :phone, address = :address WHERE id = :id";
                $stmt = $db->prepare($query);
                $stmt->bindParam(":license_no", $data->license_no);
                $stmt->bindParam(":phone", $data->phone);
                $stmt->bindParam(":address", $data->address);
                $stmt->bindParam(":id", $data->id);
                $stmt->execute();

                $db->commit();
                echo json_encode(["message" => "Driver updated successfully."]);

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
        $data = json_decode(file_get_contents("php://input"));
        if (!empty($data->id)) {
            try {
                 $db->beginTransaction();

                 $checkQuery = "SELECT user_id FROM drivers WHERE id = :id";
                 $stmt = $db->prepare($checkQuery);
                 $stmt->bindParam(":id", $data->id);
                 $stmt->execute();
                 $row = $stmt->fetch(PDO::FETCH_ASSOC);

                 if ($row) {
                     $delQuery = "DELETE FROM users WHERE id = :user_id";
                     $delStmt = $db->prepare($delQuery);
                     $delStmt->bindParam(":user_id", $row['user_id']);
                     $delStmt->execute();
                 }

                 $db->commit();
                 echo json_encode(["message" => "Driver deleted successfully."]);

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
