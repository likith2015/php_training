<?php
require 'vendor\autoload.php';

header('Content-Type: application/json');

try {
    $client = new MongoDB\Client("mongodb://localhost:27017");

    // Collections
    $stationsCollection   = $client->trainsdemo->grouped_stations; // Station list
    $timetableCollection  = $client->trainsdemo->trains;           // Timetable data (Train No, Station Name, SEQ, etc.)
    $trainDetailsCollection = $client->trainsdemo->train;          // Train master data

    $action = $_GET['action'] ?? '';

    // ==========================
    // 1. Station search
    // ==========================
    if ($action === 'from_station') {
        $regex_inp = $_GET['input'] ?? '';

        if (trim($regex_inp) === '') {
            echo json_encode(["users" => []]);
            exit;
        }

        $result = $stationsCollection->find(
            [
                'Station Name' => [
                    '$regex' => $regex_inp,
                    '$options' => 'i'
                ]
            ],
            [
                'projection' => [
                    'Station Code' => 1,
                    'Station Name' => 1,
                    '_id' => 0
                ]
            ]
        );

        echo json_encode(["users" => array_values(iterator_to_array($result))]);
        exit;
    }

    // ==========================
    // 2. Train search
    // ==========================
    if ($action === 'trains') {
        $fromStation = trim($_GET['input1']);
        $toStation   = trim($_GET['input2']);

        if ($fromStation === '' || $toStation === '') {
            echo json_encode(["trains" => []]);
            exit;
        }

        $pipeline = [
            // Match FROM station
            ['$match' => [
                'Station Name' => [
                    '$regex' => '^' . preg_quote($fromStation) . '$',
                    '$options' => 'i'
                ]
            ]],

            // Lookup TO station in same train
            ['$lookup' => [
                'from' => 'trains', // timetable collection name
                'let' => [
                    'fromTrainNo' => '$Train No',
                    'fromSeq'     => '$SEQ',
                    'fromDist'    => '$Distance'
                ],
                'pipeline' => [
                    ['$match' => [
                        'Station Name' => [
                            '$regex' => '^' . preg_quote($toStation) . '$',
                            '$options' => 'i'
                        ]
                    ]],
                    ['$match' => [
                        '$expr' => ['$eq' => ['$Train No', '$$fromTrainNo']]
                    ]],
                    ['$match' => [
                        '$expr' => ['$gt' => ['$SEQ', '$$fromSeq']]
                    ]],
                    ['$project' => [
                        'Train No' => 1,
                        'Arrival time' => 1,
                        'Distance' => [
                            '$subtract' => ['$Distance', '$$fromDist']
                        ]
                    ]]
                ],
                'as' => 'toStationDetails'
            ]],

            ['$unwind' => '$toStationDetails'],

            // Lookup train details
            ['$lookup' => [
                'from' => 'train',
                'localField' => 'Train No',
                'foreignField' => 'id',
                'as' => 'trainDetails'
            ]],

            ['$unwind' => '$trainDetails'],

            // Final projection
            ['$project' => [
                '_id'         => 0,
                'Train No'    => '$Train No',
                'Train Name'  => '$trainDetails.train_name',
                'Departure Time' => '$Departure Time',
                'Arrival Time'   => '$toStationDetails.Arrival time',
                'Distance'       => '$toStationDetails.Distance',
                'Source Station' => '$trainDetails.source_station_name',
                'Destination Station' => '$trainDetails.dest_station_name'
            ]],

            ['$sort' => ['Departure Time' => 1]],
            ['$limit' => 10]
        ];

        $trains = $timetableCollection->aggregate($pipeline)->toArray();
        echo json_encode(["trains" => $trains]);
        exit;
    }

    echo json_encode(["users" => []]);

} catch (Exception $e) {
    echo json_encode(["users" => [], "error" => $e->getMessage()]);
}
