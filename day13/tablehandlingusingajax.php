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
                            <td><input type="text" id="add_id" name="id"></td>
                        </tr>
                        <tr>
                            <td><label for="add_num">salary :</label></td>
                            <td><input type="number" id="add_num" name="salary"></td>
                        </tr>
                        <tr>
                        <tr>
                            <td><label for="add_city">city:</label></td>
                            <td>
                                <select id="add_city" name="place">
                                    <option value="Hyderabad">Hyderabad</option>
                                    <option value="Kakinada">kakinada</option>
                                    <option value="Chennai">Chennai</option>
                                </select>
                            </td>
                        </tr>
                    </table>
            <input type="hidden" name="action" value="add">

            </div>
            <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"  data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save City</button>
            </div>
            </form>
            </div>
        </div>
        </div>

            <!-- edit Modal -->
         <!-- Modal -->
        <div class="modal fade" id="edit_city_modal" >
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" >Edit City</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="empform.php" method="post">
               <table>
                        <tr>
                            <td><label >Enter name:</label></td>
                            <td><input type="text" id="edit_name" name="name"></td>
                        </tr>
                        <tr>
                            <td><label for="edit_id">id:<label></td>
                            <td><input type="text" id="edit_id" name="id"></td>
                        </tr>
                        <tr>
                            <td><label for="edit_num">salary</label></td>
                            <td><input type="number" id="edit_num" name="salary"></td>
                        </tr>
                        <tr>
                        <tr>
                            <td><label for="edit_city">city:</label></td>
                            <td>
                                <select id="edit_city" name="place">
                                    <option value="Hyderabad">Hyderabad</option>
                                    <option value="Kakinada">kakinada</option>
                                    <option value="Chennai">Chennai</option>
                                </select>
                            </td>
                        </tr>
                    </table>
             <input type="hidden" name="action" value="edit">

            </div>
            <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"  data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save City</button>
            </div>
            </form>
            </div>
        </div>
        </div>