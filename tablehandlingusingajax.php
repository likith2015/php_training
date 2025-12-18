<?php
// Disable default MySQLi error reporting
mysqli_report(MYSQLI_REPORT_OFF);

// Connect to the MySQL database
$con = mysqli_connect("localhost", "root", "", "training");

// Check connection
if (mysqli_connect_error()) {
    echo "Database Connection Failed: " . mysqli_connect_error();
    exit;
} else {
    echo "Connected to MySQL database successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
        td {
            padding: 15px !important;
            text-align: center;
        }
    </style>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
        </head>
    <body>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add_city_modal">
                Add button
            </button>
        


           

        <!-- add modal -->
        <div class="modal fade" id="add_city_modal" >
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" >Add Student</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="./empform.php" method="post">
                    <table>
                            <tr>
                                <td><label >Enter name:</label></td>
                                <td><input type="text" id="add_name" name="name"></td>
                            </tr>
                            <tr>
                                <td><label for="add_id">id:<label></td>
                                <td><input type="text" id="add_id" name="email"></td>
                            </tr>
                            <tr>
                                <td><label for="add_num">mobile :</label></td>
                                <td><input type="number" id="add_num" name="mobile"></td>
                            </tr>
                             <tr>
                                <td><label >address :</label></td>
                                <td><input type="text"  name="address"></td>
                            </tr>
                             <tr>
                                <td><label >password :</label></td>
                                <td><input type="password"  name="password"></td>
                            </tr>
                             <tr>
                                <td><label >status :</label></td>
                                <td><input type="text"  name="status"></td>
                            </tr>
                            <tr>
                                <td><label >created_date :</label></td>
                                <td><input type="date"  name="created_date"></td>
                            </tr>
                            <tr>
                                <td><label >modifie_date :</label></td>
                                <td><input type="date"  name="modifie_date"></td>
                            </tr>                          
                            <tr>
                                <input type="radio" name="action" value="add">add operation
                                <input type="radio" name="action" value="edit">edit operation
                            </tr>
                    </table>

            </div>
            <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"  data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save City</button>
            </div>
            </form>
            </div>
        </div>
        </div>

          <?php 

            $res= mysqli_query($con,"select * from users");
            // var_dump($res);
            ?>
            <table>
                <tr><th>name</th>
                <th>email</th>
                <th>mobile</th>
                <th>address</th>
                <th>password</th>
                <th>status</th>
                <th>created_date</th>
                <th>modified_date</th>
                </tr>
                <?php while($row=mysqli_fetch_assoc($res)){ ?>
                    <tr>

                        <td><?=$row['name']?></td>
                        <td><?=$row['email']?></td>
                        <td><?=$row['mobile']?></td>
                        <td><?=$row['address']?></td>
                        <td><?=$row['password']?></td>
                        <td><?=$row['status']?></td>
                        <td><?=$row['created_date']?></td>
                        <td><?=$row['modifie_date']?></td>

                        <!-- <td><a href="?go=edit&rollno=<?=$row['rollno'] ?>" >E</a></td> -->
                        <!-- <td><input type="button" value="X" onclick="delete_record(<?=$row['rollno'] ?>)" ></td> -->
                    </tr>
            
             <?php }?>