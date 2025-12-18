<?php
header('Content-Type: application/json');

$con = mysqli_connect("localhost", "root", "", "training");
if (mysqli_connect_error()) {
    echo json_encode(["error" => "DB Connection Error: " . mysqli_connect_error()]);
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'add') {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $mobile = $_POST["number"];
    $address = $_POST["address"];
    $password = $_POST["password"];
    $status = $_POST["status"];
    $create_date = $_POST["create_date"];
    $modify_date = $_POST["modify_date"];

    $query = "INSERT INTO users (name, email, mobile, address, password, status, created_date, modifie_date)
              VALUES ('$name', '$email', '$mobile', '$address', '$password', '$status', '$create_date', '$modify_date')";
    $result = mysqli_query($con, $query);

    echo json_encode(["success" => $result]);
    exit;
}

if ($action === 'list') {
    $query = "SELECT * FROM users";
    $result = mysqli_query($con, $query);
    $users = [];
    while ($emp = mysqli_fetch_assoc($result)) {
        $users[] = $emp;
    }

    echo json_encode(["users" => $users]);
    exit;
}
?>
