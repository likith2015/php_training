<?php
header('Content-Type: application/json');
$conn = mysqli_connect("localhost", "root", "", "demo");
$action = $_GET['action'];

if ($action === 'from_station') {
    $input = $_GET['input'] ?? '';

    if (trim($input) === '') {
        echo json_encode(["users" => []]);
        exit;
    }

    // Use prepared statements for security and proper binding
    $stmt = $conn->prepare("SELECT station_code, station_name FROM stations WHERE station_name LIKE CONCAT('%', ?, '%')");
    $stmt->bind_param("s", $input);
    $stmt->execute();

    $result = $stmt->get_result();

    $stations = [];
    while ($row = $result->fetch_assoc()) {
        $stations[] = $row;
    }

    echo json_encode(["users" => $stations]);
    exit;
}
