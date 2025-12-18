<?php
ini_set('max_execution_time', 0); // Unlimited time
// header('Content-Type: application/json');
$conn = mysqli_connect("localhost", "root", "", "demo");
$csvFile = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['uploaded_file'])) {
    $csvFile = $_FILES['uploaded_file']['tmp_name'];
}

mysqli_query($conn, "DELETE FROM timetable");
mysqli_query($conn, "DELETE FROM trains");
mysqli_query($conn, "DELETE FROM stations");

$handle = fopen($csvFile, "r") or die("Unable to open file!");
$header = fgetcsv($handle);

while (($row = fgetcsv($handle)) !== false) {
    $assoc = array_combine($header, $row);

    // Escape all values to avoid SQL errors
    $trainNo = mysqli_real_escape_string($conn, $assoc['Train No']);
    $trainName = mysqli_real_escape_string($conn, $assoc['Train Name']);
    $sourceStationName = mysqli_real_escape_string($conn, $assoc['Source Station Name']);
    $destStationName = mysqli_real_escape_string($conn, $assoc['Destination Station Name']);

    $stationCode = mysqli_real_escape_string($conn, $assoc["Station Code"]);
    $stationName = mysqli_real_escape_string($conn, $assoc["Station Name"]);

    $seq = mysqli_real_escape_string($conn, $assoc['SEQ']);
    $arrivalTime = mysqli_real_escape_string($conn, $assoc['Arrival time']);
    $departureTime = mysqli_real_escape_string($conn, $assoc['Departure Time']);
    $distance = mysqli_real_escape_string($conn, $assoc['Distance']);
    $sourceStation = mysqli_real_escape_string($conn, $assoc['Source Station']);
    $sourceStationNameFull = mysqli_real_escape_string($conn, $assoc['Source Station Name']);
    $destinationStation = mysqli_real_escape_string($conn, $assoc['Destination Station']);
    $destinationStationNameFull = mysqli_real_escape_string($conn, $assoc['Destination Station Name']);

    // Insert into trains
    mysqli_query($conn, "INSERT IGNORE INTO trains (`Train No`, `Train Name`, `Source Station Name`, `Destination Station Name`)
        VALUES ('$trainNo', '$trainName', '$sourceStationName', '$destStationName')");
    $train_id = mysqli_insert_id($conn);

    // Insert into stations
    mysqli_query($conn, "INSERT IGNORE INTO stations (`Station Code`, `Station Name`)
        VALUES ('$stationCode', '$stationName')");
    $sid = mysqli_insert_id($conn);

    // Insert into timetable
    $sql = "INSERT IGNORE INTO timetable 
        (`train_id`,`sid`,`SEQ`,`Arrival time`,`Departure Time`,`Distance`,`Source Station`,`Source Station Name`,`Destination Station`,`Destination Station Name`)
        VALUES (
            '$train_id',
            '$sid',
            '$seq',
            '$arrivalTime',
            '$departureTime',
            '$distance',
            '$sourceStation',
            '$sourceStationNameFull',
            '$destinationStation',
            '$destinationStationNameFull'
        )";

    mysqli_query($conn, $sql);
}
echo "CSV import completed: trains, stations, and mappings inserted successfully.";
fclose($handle);
// header("Location: .html");
exit;
?>
