<?php
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = trim($_POST["name"]);
    $email    = trim($_POST["email"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    // Check if email already exists
    $check = mysqli_query($con, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        echo "Email already registered!";
    } else {
        $insert = mysqli_query($con, "INSERT INTO users(name, email, password) VALUES('$name', '$email', '$password')");
        if ($insert) {
            echo "Registered successfully! <a href='login.php'>Login Now</a>";
        } else {
            echo "Error: " . mysqli_error($con);
        }
    }
}
?>

<form method="post">
  <label>Name</label>
  <input type="text" name="name" class="form-control" required><br>

  <label>Email</label>
  <input type="email" name="email" class="form-control" required><br>

  <label>Password</label>
  <input type="password" name="password" class="form-control" required><br>

  <input type="submit" value="Register" class="btn btn-primary">
</form>
