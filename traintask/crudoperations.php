<?php
header('Content-Type: application/json');
 
require 'vendor/autoload.php';
 
$uri = "mongodb://localhost:27017";
$client = new MongoDB\Client($uri);
 
$db = $client->training;
$collection = $db->users;

$jsonData = file_get_contents('php://input');
$_POST =  json_decode($jsonData, true);

//  print_r($_POST);
 
if (isset($_POST['action'])) {
    $action = $_POST['action'];
} else {
    $action = '';
}
// echo $action;
// exit;
if ($action === 'list'){
    $result = $collection->find();
    $doc=[];
    foreach($result as $res){
        $doc[]=$res;
    }
 
    echo json_encode(["users" => $doc]);
    exit;
}
if($action==='delete'){
    // echo "delete";
   $id = (int)$_POST['user_id'];
    $result = $collection->deleteOne(['id' => $id]);
        echo json_encode(["success"=>$result->getDeletedCount()]);
}
if($action==='update'){
   
    $id = (int)$_POST['id'];
   
    $updateResult = $collection->updateOne(
        ['id' => $id],  // filter by custom id
        ['$set' => [
            'name' =>$_POST['name'],
            'email' => $_POST["email"],
            'mobile' =>$_POST["mobile"],
            'address' =>$_POST["address"],
            'status'=>(int)$_POST["status"],
            // 'created_date'=>$_POST["created_date"],
            // 'modified_date'=>$_POST["modified_date"]
        ]]
    );

    // print_r($updateResult);
    // echo $updateResult->getModifiedCount();
    // exit;
   
    // Debug output
    $modifiedDoc = $updateResult->getModifiedCount();
    if ($modifiedDoc > 0) {
        echo json_encode(['success' => true, 'message' => 'User updated']);
    } else {
        echo json_encode(['success' => false, 'message' => 'No user updated']);
    }
}
if($action==='add'){
    $id=(int)$_POST['id'];
    unset($_POST['id']);
    $data=json_decode(file_get_contents("php://input"),true);
    $collection->insertOne($data);
    echo json_encode(["success"=>true]);

}
?>