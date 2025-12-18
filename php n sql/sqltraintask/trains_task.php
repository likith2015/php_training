<?php
$conn = mysqli_connect("localhost", "root", "", "demo");
$action = $_GET['action'] ?? '';

if ($action === 'from_station') {
    $input = $_GET['input'] ?? '';

    if (trim($input) === '') {
        echo json_encode(["users" => []]);
        exit;
    }

    // Updated column names
    $query = "
        SELECT DISTINCT station_code, station_name 
        FROM stations 
        WHERE station_name LIKE '%$input%' OR station_code LIKE '%$input%'
    ";

    $result = mysqli_query($conn, $query);

    $stations = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $stations[] = $row;
    }

    echo json_encode(["users" => $stations]);
    exit;
}

if ($action === 'trains') {
    $fromStationCode = $_GET['input1'];
    $toStationCode = $_GET['input2'];

    if ($fromStationCode === '' || $toStationCode === '') {
        echo json_encode(["trains" => []]);
        exit;
    }

    // Updated query with new column names and proper join
    $query = "
        SELECT 
            tr.train_no,
            tr.train_name,
            t.source_station,
            t.destination_station,
            t.arrival_time,
            t.departure_time,
            t.distance
        FROM timetable t
        INNER JOIN trains tr ON t.train_id = tr.id
        WHERE t.source_station = '$fromStationCode'
        AND t.destination_station = '$toStationCode'
    ";
    // SELECT 
    //         t1.train_id AS 'train_no',
    //         tr.train_name AS 'train_name',
    //         t1.departure_time AS 'departure_time',
    //         t2.arrival_time AS 'arrival_time',
    //         (t2.Distance - t1.Distance) AS 'distance',
    //         tr.source_station_name AS 'source_station',
    //         tr.destination_station_name AS 'destination_station'
    //     FROM timetable t1
    //     JOIN timetable t2 ON t1.train_id = t2.train_id AND t2.SEQ > t1.SEQ
    //     JOIN trains tr ON t1.train_id = tr.id
    //     JOIN stations s1 ON t1.sid = s1.id
    //     JOIN stations s2 ON t2.sid = s2.id
    //     WHERE s1.station_code = ? AND s2.station_code = ?
    $result = mysqli_query($conn, $query);

    $trains = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $trains[] = $row;
    }

    echo json_encode(["trains" => $trains]);
    exit;
}
?>
<?php
// header('Content-Type: application/json');
// $conn = mysqli_connect("localhost", "root", "", "demo");
// $action = $_GET['action'] ?? '';

// if ($action === 'from_station') {
//     $input = $_GET['input'] ?? '';

//     if (trim($input) === '') {
//         echo json_encode(["users" => []]);
//         exit;
//     }

    // Use prepared statements for security and proper binding
    // $query="SELECT distinct `Station Code` AS station_code, `Station Name` AS station_name 
    //                         FROM stations 
    //                         WHERE `Station Name` LIKE '%$input%' OR `Station Code` LIKE '%$input%'";
    // $stmt->bind_param("s", $input);
    // $stmt->execute();
//    $result= mysqli_query($conn,$query);
    //  = $stmt->get_result();

    // $stations = [];
    // while ($row =mysqli_fetch_assoc($result)) {
    //     $stations[] = $row;
    // }
//    print_r($stations);

//     echo json_encode(["users" => $stations]);
//     exit;
// }

// if($action==='trains'){
//     $fromStationCode =$_GET['input1'];
//     $toStationCode=$_GET['input2'];
//     if ($fromStationCode === '' || $toStationCode === '') {
//         echo json_encode(["trains" => []]);
//         exit;
//     }
//     $query= select `Train No` as train_no , `Train Name`, t.`Source Station`, t.`Destination Station`, 
//        t.`Arrival time`, t.`Departure Time`, t.`Distance`
//         FROM timetable t
//         JOIN trains tr ON t.`Train No` = tr.`Train No`
//         WHERE t.`Source Station` = 'SRC'
//         AND t.`Destination Station` = 'DST';
// }
?>