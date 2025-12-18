<?php
include("db.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST["email"]);
    $password = $_POST["password"];

    $result = mysqli_query($con, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["username"] = $user["name"];
        echo "Login successful! <a href='dashboard.php'>Go to Dashboard</a>";
    } else {
        echo "Invalid email or password!";
    }
}
?>

<form method="post">
  <label>Email</label>
  <input type="email" name="email" class="form-control" required><br>

  <label>Password</label>
  <input type="password" name="password" class="form-control" required><br>

  <input type="submit" value="Login" class="btn btn-success">
</form>
