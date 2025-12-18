<?php
// Disable default MySQLi error reporting
mysqli_report(MYSQLI_REPORT_OFF);

// Connect to the MySQL database
$con = mysqli_connect("localhost", "root", "", "test");

// Check connection
if (mysqli_connect_error()) {
    echo "Database Connection Failed: " . mysqli_connect_error();
    exit;
} else {
    echo "Connected to MySQL database successfully!";
}
?>


<!-- add record -->
<form method="post">
    <!-- <div>Rollno: <input type="number" name="rollno"></div> -->
    <div>Name: <input type="text" name="name"></div>
    <div>Gender: 
        <input type="radio" name="gender" value="male">male  <input type="radio" name="gender" value="female">female
    </div>
    <div>Department: <input type="text" name="department"></div>
    <div><input type="submit" name="btn" value="Add Record"></div>
    <input type="hidden" name="action" value="insert">
</form>

<!-- php insert logic -->
 <?php
//  print_r($_POST);
 if(isset($_POST["action"]) && $_POST["action"]=="insert"){
    // if(empty($_POST["rollno"]))
    // {
    //     echo "rollno is mandatory";
    //     exit;
    // }   
    if(empty($_POST["name"])){
        echo "name is mandatory";
        exit;
    }
    if(empty($_POST["gender"])){
        echo "gender is mandatory";
        exit;
    }
    if(empty($_POST["department"])){
        echo "department is mandatory";
        exit;
    }
    $query = "INSERT INTO student SET
        name = '" . mysqli_escape_string($con, $_POST['name']) . "',
        gender = '" . mysqli_escape_string($con, $_POST['gender']) . "',
        department= '" . mysqli_escape_string($con, $_POST['department']) . "'";

    $res=mysqli_query($con,$query);
    if(mysqli_error($con)){
         echo $query . "<BR>";
            echo "Query Error: " . mysqli_error($con);exit;
    }
 }
?>



<?php
if(isset($_GET["go"]) && $_GET["go"]=="edit"){

        if( !isset($_GET['rollno']) ){
            echo "Id missng";exit;
        }
        if( !is_numeric($_GET['rollno']) ){
            echo "Id Incorrect";exit;
        }

        $query="select * from student where rollno=".$_GET['rollno'];
        $res=mysqli_query($con,$query);
        if(mysqli_error($con)){
            echo "query error". mysqli_error($con);
            exit;
        }
        $row=mysqli_fetch_assoc($res);
        if(!$row){
            echo "There is no record exists with id = '" . $_GET['rollno'] . "'";
            exit;
        }
        ?>
        <div>You are editing record: <?=$_GET['rollno'] ?></div>
        <form method="post" >
            <div>Name: <input type="text" name="name" value="<?=$row['name'] ?>" ></div>
          <div>Department: <input type="text" name="department" value="<?=$row['department'] ?>" > </div>
        <div> <input type="submit" name="btn" value="Update" ></div>
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" value="<?=$_GET['rollno'] ?>">
        </form>



<?php
}
    ?>
    
    <!-- displaying the data -->
    <?php

$res= mysqli_query($con,"select * from student");
?>
<table>
    <tr><th>rollno</th>
    <th>name</th>
    <th>gender</th>
    <th>department</th>
    </tr>
    <?php while($row=mysqli_fetch_assoc($res)){ ?>
        <tr>

            <td><?=$row['rollno']?></td>
            <td><?=$row['name']?></td>
            <td><?=$row['gender']?></td>
            <td><?=$row['department']?></td>
            <td><a href="?go=edit&rollno=<?=$row['rollno'] ?>" >E</a></td>
            <td><input type="button" value="X" onclick="delete_record(<?=$row['rollno'] ?>)" ></td>
        </tr>
        
    <?php }?>
    <script>
        function delete_record( id ){
            if( confirm("Are you sure to delete city?") ){
                document.location = "?action=delete_record&id="+id;
            }
        }
    </script>
    </table>







