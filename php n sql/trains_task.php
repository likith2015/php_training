<?php
require 'vendor/autoload.php';
use MongoDB\Client;

header('Content-Type: application/json');

$client = new Client("mongodb://localhost:27017");
$db = $client->demo;
$action = $_GET['action'] ?? '';

if($action==='train_info'){
    $input=$_GET['train_input'] ?? '';
    if (trim($input) === '') {
        echo json_encode(["trains_info" => []]);
        exit;
    }
    $cursor = $db->timetable->find([
        'Train No' => $input,
        ]
    );
    $train_info=[];
    foreach ($cursor as $info){
        $train_info[]=[
                'Train No' => $info['Train No'],
                'Train Name' => $info['Train Name'],
                'Departure Time' => $info['Departure Time'],
                'Arrival Time' => $info['Arrival time'],
                'Distance' => $info['Distance'],
                'Source Station' => $info['Station Code'] ,
                'Source Station Name' => $info['Station Name'] ,
                'Destination Station' => $info['Destination Station Name'],
        ];
    }
    echo json_encode(["train_info" => array_values($train_info)]);
    exit;
}

if ($action === 'from_station') {
    $input = $_GET['input'] ?? '';
    if (trim($input) === '') {
        echo json_encode(["users" => []]);
        exit;
    }

    $cursor = $db->stations->find(
        ['Station Name' => ['$regex' => $input, '$options' => 'i']],
        ['projection' => ['Station Code' => 1, 'Station Name' => 1, '_id' => 0]]
    );

    $unique = [];
    foreach ($cursor as $station) {
        $unique[$station['Station Code']] = $station;
    }

    echo json_encode(["users" => array_values($unique)]);
    exit;
}

if ($action === 'trains') {
    $fromStation = trim($_GET['input1']);
    $toStation = trim($_GET['input2']);
    if ($fromStation === '' || $toStation === '') {
        echo json_encode(["trains" => []]);
        exit;
    }

    $fromDocs = $db->timetable->find([
        'Station Name' => $fromStation
    ])->toArray();

    $results = [];
    foreach ($fromDocs as $from) {
        $toDoc = $db->timetable->findOne([
            'Train No' => $from['Train No'],
            'Station Name' => $toStation,
            '$expr' => [
                '$gt' => [
                    ['$toInt' => '$SEQ'],
                    (int)$from['SEQ']
                ]
            ]
        ]);

        if ($toDoc) {
            $train = $db->timetable->findOne(['Train No' => $from['Train No']]);

            $results[] = [
                'Train No' => $from['Train No'],
                'Train Name' => $train['Train Name'] ?? '',
                'Departure Time' => $from['Departure Time'],
                'Arrival Time' => $toDoc['Arrival time'],
                'Distance' => (float)$toDoc['Distance'] - (float)$from['Distance'],
                'Source Station' => $train['Source Station Name'] ?? '',
                'Destination Station' => $train['Destination Station Name'] ?? ''
            ];
        }
    }
// SELECT 
//     t1.`Train No`,
//     tr.`Train Name`,
//     t1.`Departure Time` AS `Departure Time`,
//     t2.`Arrival Time` AS `Arrival Time`,
//     (t2.`Distance` - t1.`Distance`) AS `Distance`,
//     tr.`Source Station Name` AS `Source Station`,
//     tr.`Destination Station Name` AS `Destination Station`
// FROM 
//     timetable t1
// JOIN 
//     timetable t2 ON t1.`Train No` = t2.`Train No` 
//     AND t2.`SEQ` > t1.`SEQ`
// JOIN 
//     trains tr ON t1.`Train No` = tr.`Train No`
// WHERE 
//     t1.`Station Code` = 'BZA'  -- replace with source station code
//     AND t2.`Station Code` = 'VSKP';  -- replace with destination station code

    

    echo json_encode(["trains" => $results]);
    exit;

}

echo json_encode(["message" => "No valid action"]);

