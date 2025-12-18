<?php
$con = mysqli_connect("localhost", "root", "", "training");
if (mysqli_connect_error()) {
    echo "DB Connection Error: " . mysqli_connect_error();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'add') {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $mobile = $_POST["number"];
    $address = $_POST["address"];
    $password = $_POST["password"];
    $status = $_POST["status"];
    $create_date = $_POST["create_date"];
    $modify_date = $_POST["modify_date"];

    $query = "INSERT INTO users (name, email, mobile, address, password, status, created_date, modifie_date)
              VALUES ('$name', '$email', '$mobile', '$address', '$password', '$status', '$create_date', '$modify_date')";
    mysqli_query($con, $query);

    echo 'success';
    exit;
}

// Default fetch & search
$cond = '';
$keyword = '';
if (isset($_POST['keyword']) && $_POST['keyword'] != '') {
    $keyword = mysqli_real_escape_string($con, $_POST['keyword']);
    $cond = "WHERE name LIKE '%$keyword%'";
}

$query = "SELECT * FROM users $cond";
$result = mysqli_query($con, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Employee Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
</head>
<body>

<div class="container mt-4">
    <div class="d-flex justify-content-between">
        <h2>Employee Details</h2>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
            Add Employee
        </button>
    </div>

    <div class="alert alert-success d-flex align-items-center d-none" role="alert">
        <div>Success alert</div>
    </div>
    <div class="alert alert-danger d-flex align-items-center d-none" role="alert">
        <div>Error alert</div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Employee</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" name="name" class="form-control mb-2" placeholder="User Name" required>
                    <input type="email" name="email" class="form-control mb-2" placeholder="User Email" required>
                    <input type="number" name="number" class="form-control mb-2" placeholder="User Mobile" required>
                    <input type="text" name="address" class="form-control mb-2" placeholder="User Address" required>
                    <input type="password" name="password" class="form-control mb-2" placeholder="User Password" required>
                    <input type="number" name="status" class="form-control mb-2" placeholder="User Status" required>
                    <input type="date" name="create_date" class="form-control mb-2" required>
                    <input type="date" name="modify_date" class="form-control mb-2" required>
                    <input type="hidden" name="action" value="add">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" id="save" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Search Form -->
    <div class="row mt-4">
        <div class="col-12">
            <form method="POST" class="row g-3">
                <div class="col-auto">
                    <input type="text" class="form-control" placeholder="Keyword" name="keyword" value="<?= htmlspecialchars($keyword) ?>">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary mb-3">Search</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Employee Table -->
    <table class="table table-bordered mt-4">
        <thead>
            <tr>
                <th>User ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Address</th>
                <th>Password</th>
                <th>Status</th>
                <th>Created Date</th>
                <th>Modified Date</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($emp = mysqli_fetch_assoc($result)) : ?>
                <tr>
                    <td><?= $emp['id'] ?></td>
                    <td><?= $emp['name'] ?></td>
                    <td><?= $emp['email'] ?></td>
                    <td><?= $emp['mobile'] ?></td>
                    <td><?= $emp['address'] ?></td>
                    <td><?= $emp['password'] ?></td>
                    <td><?= $emp['status'] ?></td>
                    <td><?= $emp['created_date'] ?></td>
                    <td><?= $emp['modifie_date'] ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    $("#save").on("click", function () {
        $.ajax({
            method: "POST",
            url: "ajaxexplaination.php",
            data: $("form").serialize()
        }).done(function (msg) {
            alert("Data Saved: " + msg);
            if (msg === 'success') {
                $('#exampleModal').modal('hide');
                location.reload(); // Refresh table data
            }
        });
        return false;
    });
</script>
</body>
</html>
