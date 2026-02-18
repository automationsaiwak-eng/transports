<?php
// api/login.php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->email) || !isset($data->password)) {
    http_response_code(400);
    echo json_encode(["message" => "Incomplete data."]);
    exit();
}

$email = htmlspecialchars(strip_tags($data->email));
$password = $data->password;

$query = "SELECT id, name, password, role, status FROM users WHERE email = :email LIMIT 1";
$stmt = $db->prepare($query);
$stmt->bindParam(":email", $email);
$stmt->execute();

if ($stmt->rowCount() > 0) {
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (password_verify($password, $row['password'])) {
        
        if($row['status'] !== 'active'){
             http_response_code(401);
             echo json_encode(["message" => "Account is inactive. Contact admin."]);
             exit();
        }

        session_start();
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user_name'] = $row['name'];
        $_SESSION['role'] = $row['role'];

        $redirect_url = "/";
        if ($row['role'] == 'admin') {
            $redirect_url = "/admin/dashboard.php";
        } elseif ($row['role'] == 'transporter') {
            $redirect_url = "/transporter/dashboard.php";
        } elseif ($row['role'] == 'driver') {
            $redirect_url = "/driver/dashboard.php";
        }

        http_response_code(200);
        echo json_encode([
            "message" => "Login successful.",
            "role" => $row['role'],
            "redirect" => $redirect_url
        ]);
    } else {
        http_response_code(401);
        echo json_encode(["message" => "Invalid email or password."]);
    }
} else {
    http_response_code(401);
    echo json_encode(["message" => "Invalid email or password."]);
}
?>
