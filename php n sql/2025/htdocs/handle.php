<?php
require __DIR__ . '/vendor/autoload.php';
header('Content-Type: application/json');
$uri = "mongodb://localhost:27017";
$client = new MongoDB\Client($uri);
$db=$client->demo;
$csvFile='';

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['uploaded_file'])){
    $csvFile = $_FILES['uploaded_file']['tmp_name'];
}

// $csvFile = ".\Train_details_22122017.csv";
$handle = fopen($csvFile, "r") or die("Unable to open file!");
 $header = null;
        $timetable = [];
        $stations = [];
        $trains = [];
        $data=[];
        $header=fgetcsv($handle);
        $stationSet=[];
        
            $db->timetable->drop();
            $db->trains->drop();
            $db->stations->drop();
        
 while (($row = fgetcsv($handle)) !== false) {
            $assoc=array_combine($header,$row);
            $db->timetable->insertOne($assoc);
            $db->trains->insertOne( ['Train No' => $assoc['Train No'],
                            'Train Name' => $assoc['Train Name'],
                            'Source Station Name' => $assoc['Source Station Name'],
                            'Destination Station Name' => $assoc['Destination Station Name']
                        ]);
                        
        $stationSet[$assoc["Station Code"]] = $assoc["Station Name"];
    }
fclose($handle);
foreach ($stationSet as $code => $name) {
    $db->stations->insertOne([
        "Station Code" => $code,
        "Station Name" => $name
    ]);
}

// echo json_encode(["success"=>true]);
header("Location: newtrainstask.html");
exit;