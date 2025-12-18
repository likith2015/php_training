<?php
// Get the HTTP method (GET, POST, PUT, DELETE)
$method = $_SERVER['REQUEST_METHOD'];

// Handle GET request
if ($method == 'GET') {
    // handleGetRequest();
    if(isset( $_GET["name"]) && isset($_GET["email"])){

        echo "welcome". $_GET["name"] ."to kakinada"."<br>";
        echo "we will contact u on" .$_GET["email"];
    }else{
        echo "both parameters need to be set";
    }
}
?>
