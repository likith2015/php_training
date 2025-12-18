<?php
header('Content-Type: application/json');

$con=mysqli_connect("localhost","root","","training");
if(mysqli_connect_error()){
    echo json_encode(["error" => "DB Connection Error: " . mysqli_connect_error()]);   
    echo "error";
    exit;
}

$jsonData = file_get_contents('php://input');
$_POST =  json_decode($jsonData, true);


if(isset($_GET['action']) && $_GET['action']=='liststates'){
    $query="select * from states";
    $res=mysqli_query($con,$query);
    $states=[];
    while($row=mysqli_fetch_assoc($res)){
        $states[]=$row;
    }
    echo json_encode(["states" => $states]);
    exit;
} else if(isset($_GET['action']) && $_GET['action']=='listcities'){
    $state_id=$_GET['state_id'];
    $query="select * from cities where state_id=$state_id";
    $res=mysqli_query($con,$query);
    if (!$res) {
    echo "Query Error: " . mysqli_error($con);
    }
    $cities=[];
    while($row=mysqli_fetch_assoc($res)){
        $cities[]=$row;
    }
    echo json_encode(["cities"=>$cities]);
    exit;

} else if(isset($_POST['action']) && $_POST['action']=='deletestate'){

    $state_id=$_POST['state_id'];
    $query="delete from states where id= $state_id";
    $res=mysqli_query($con,$query);
    if(!$res) {
        echo "Query Error: " . mysqli_error($con);
    }
    echo json_encode(["success" => true]);
    exit;

} else if(isset($_POST['action']) && $_POST['action']=='deletecity'){
    $city_id=$_POST['city_id'];
    $query="delete from cities where id= $city_id";
    $res=mysqli_query($con,$query);
    if(!$res) {
        echo "Query Error: " . mysqli_error($con);
    }
    echo json_encode(["success" => true]);
    exit;

} else if(isset($_POST['action']) && $_POST['action']=='deletearea'){
    
    $area_id=$_POST['area_id'];
    $query="delete from areas where id= $area_id";
    $res=mysqli_query($con,$query);
    if(!$res) {
        echo "Query Error: " . mysqli_error($con);
    }
    echo json_encode(["success" => true]);
    exit;
}
else {
    $city_id=$_GET['city_id'];
    $state_id=$_GET['state_id'];
    $query="select * from areas where state_id=$state_id and city_id=$city_id";
    $res=mysqli_query($con,$query);
    if(!$res) {
    echo "Query Error: " . mysqli_error($con);
    }
    $areas=[];
        while($row=mysqli_fetch_assoc($res)){
        $areas[]=$row;
    }
    echo json_encode(["areas"=>$areas]);
    exit;
}

?>