<?php
// api/admin/users.php
header("Content-Type: application/json; charset=UTF-8");
include_once '../config/database.php';
include_once '../middleware/auth.php';

apiRequireRole('admin');

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Get all users or single user
        if (isset($_GET['id'])) {
            $query = "SELECT id, name, email, role, status, created_at FROM users WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":id", $_GET['id']);
            $stmt->execute();
            if ($stmt->rowCount() > 0) {
                echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
            } else {
                http_response_code(404);
                echo json_encode(["message" => "User not found."]);
            }
        } else {
            $query = "SELECT id, name, email, role, status, created_at FROM users ORDER BY created_at DESC";
            $stmt = $db->prepare($query);
            $stmt->execute();
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($users);
        }
        break;

    case 'POST':
        // Create user
        $data = json_decode(file_get_contents("php://input"));
        if (!empty($data->name) && !empty($data->email) && !empty($data->password) && !empty($data->role)) {
            
            // Check if email exists
            $checkQuery = "SELECT id FROM users WHERE email = :email";
            $checkStmt = $db->prepare($checkQuery);
            $checkStmt->bindParam(":email", $data->email);
            $checkStmt->execute();
            if($checkStmt->rowCount() > 0){
                http_response_code(400);
                echo json_encode(["message" => "Email already exists."]);
                exit();
            }

            $query = "INSERT INTO users (name, email, password, role, status) VALUES (:name, :email, :password, :role, :status)";
            $stmt = $db->prepare($query);
            
            $password_hash = password_hash($data->password, PASSWORD_BCRYPT);
            $status = $data->status ?? 'active';

            $stmt->bindParam(":name", $data->name);
            $stmt->bindParam(":email", $data->email);
            $stmt->bindParam(":password", $password_hash);
            $stmt->bindParam(":role", $data->role);
            $stmt->bindParam(":status", $status);

            if ($stmt->execute()) {
                http_response_code(201);
                echo json_encode(["message" => "User created successfully."]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "Unable to create user."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Incomplete data."]);
        }
        break;

    case 'PUT':
        // Update user
        $data = json_decode(file_get_contents("php://input"));
        
        if (!empty($data->id) && !empty($data->name) && !empty($data->email) && !empty($data->role)) {
            
            $query = "UPDATE users SET name = :name, email = :email, role = :role, status = :status WHERE id = :id";
            
            // If password is provided, update it too
            if(!empty($data->password)){
                $query = "UPDATE users SET name = :name, email = :email, role = :role, status = :status, password = :password WHERE id = :id";
            }

            $stmt = $db->prepare($query);

            $stmt->bindParam(":name", $data->name);
            $stmt->bindParam(":email", $data->email);
            $stmt->bindParam(":role", $data->role);
            $stmt->bindParam(":status", $data->status);
            $stmt->bindParam(":id", $data->id);
            
            if(!empty($data->password)){
                 $password_hash = password_hash($data->password, PASSWORD_BCRYPT);
                 $stmt->bindParam(":password", $password_hash);
            }

            if ($stmt->execute()) {
                echo json_encode(["message" => "User updated successfully."]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "Unable to update user."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Incomplete data."]);
        }
        break;

    case 'DELETE':
        // Delete user
        $data = json_decode(file_get_contents("php://input"));
        if (!empty($data->id)) {
            
            // Prevent deleting self
            if($data->id == $_SESSION['user_id']){
                http_response_code(400);
                echo json_encode(["message" => "Cannot delete your own account."]);
                exit();
            }

            $query = "DELETE FROM users WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":id", $data->id);

            if ($stmt->execute()) {
                echo json_encode(["message" => "User deleted successfully."]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "Unable to delete user."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Incomplete data."]);
        }
        break;
}
?>
