<?php
header('Content-Type: application/json');

$con = mysqli_connect("localhost", "root", "", "training");
if (mysqli_connect_errno()) {
    echo json_encode(["success" => false, "message" => "DB connection failed: " . mysqli_connect_error()]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['uploaded_file'])) {
    $file = $_FILES['uploaded_file']['tmp_name'];

    // Check MIME type (optional)
    // $finfo = finfo_open(FILEINFO_MIME_TYPE);
    // $mime = finfo_file($finfo, $file);
    // if (!in_array($mime, ['text/plain', 'text/csv', 'application/vnd.ms-excel'])) {
    //     echo json_encode(["success" => false, "message" => "Invalid file type. Only CSV allowed."]);
    //     exit;
    // }

    $handle = fopen($file, 'r');
    if (!$handle) {
        echo json_encode(["success" => false, "message" => "Failed to open file."]);
        exit;
    }

    // Step 1: Validate headers exactly
    // $header = fgetcsv($handle);

    // $expectedHeaders = ['name', 'email', 'mobile', 'address', 'password', 'status', 'created_date', 'modifie_date'];
    // $headersMatch = true;

    // if (count($header) !== count($expectedHeaders)) {
    //     $headersMatch = false;
    // } else {
    //     for ($i = 0; $i < count($expectedHeaders); $i++) {
    //         if (strtolower(trim($header[$i])) !== $expectedHeaders[$i]) {
    //             $headersMatch = false;
    //             break;
    //         }
    //     }
    // }

    // if (!$headersMatch) {
    //     echo json_encode(["success" => false, "message" => "CSV headers must exactly match: " . implode(", ", $expectedHeaders)]);
    //     fclose($handle);
    //     exit;
    // }

    // Step 2: Read and insert rows
    $inserted = 0;
    $errors = [];

    while (($row = fgetcsv($handle)) !== false) {
        if (count($row) !== 8) {
            $errors[] = "Invalid row format (must have 8 fields).";
            continue;
        }

        // Assign fields
        $name = mysqli_real_escape_string($con, $row[0]);
        $email = mysqli_real_escape_string($con, $row[1]);
        $mobile = mysqli_real_escape_string($con, $row[2]);
        $address = mysqli_real_escape_string($con, $row[3]);
        $password = $row[4];
        $status = mysqli_real_escape_string($con, $row[5]);
        $created_date = mysqli_real_escape_string($con, $row[6]);
        $modifie_date = mysqli_real_escape_string($con, $row[7]);

        // Insert
        $query = "INSERT INTO users (name, email, mobile, address, password, status, created_date, modifie_date)
                  VALUES ('$name', '$email', '$mobile', '$address', '$password', '$status', '$created_date', '$modifie_date')";

        if (mysqli_query($con, $query)) {
            $inserted++;
        } else {
            $errors[] = "Insert failed for email: $email";
        }
    }

    fclose($handle);

    echo json_encode([
        "success" => true,
        "inserted" => $inserted,
        "errors" => $errors
    ]);
} else {
    echo json_encode(["success" => false, "message" => "No file uploaded."]);
}
?>
